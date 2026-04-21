<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Webklex\PHPIMAP\ClientManager;

class WebmailAuthService
{
    /**
     * Cache key prefix for successful server/method combinations.
     */
    private const CACHE_PREFIX = 'webmail_auth_method:';

    /**
     * Connection timeout in seconds.
     */
    private const CONNECT_TIMEOUT = 2;

    /**
     * Read timeout in seconds.
     */
    private const READ_TIMEOUT = 3;

    /**
     * Authenticate against cPanel webmail using HTTP requests.
     * Works without requiring PHP IMAP extension.
     *
     * @param  string  $email  Full email address (e.g., user@kadunaelectric.com)
     * @param  string  $password  Email password
     * @return bool True if authentication successful
     */
    public function authenticate(string $email, string $password): bool
    {
        Log::debug("WebmailAuthService: Starting authentication for {$email}");

        // Keep username normalization behavior aligned with legacy portal auth.
        $email = $this->normalizeEmail($email);

        // Try cached successful method first for speed
        $cachedMethod = $this->getCachedMethod($email);
        if ($cachedMethod) {
            $result = $this->tryMethod($cachedMethod['server'], $cachedMethod['method'], $email, $password);
            if ($result) {
                Log::info("WebmailAuthService: Fast auth via cached method for {$email}");

                return true;
            }
            // Cache was stale, clear it
            $this->clearCachedMethod($email);
        }

        // Primary server from config
        $primaryServer = config('mail.mailers.smtp.host') ?: env('MAIL_HOST') ?: 'ds1253.tmddedicated.com';
        $servers = $this->buildServerList($primaryServer);

        // Primary: Webklex IMAP (works on PHP 8.4 without ext-imap).
        $webklexResult = $this->authenticateViaWebklexImapServers($servers, $email, $password);
        if ($webklexResult['authenticated']) {
            $this->cacheMethod($email, $webklexResult['server'], 'webklex');
            Log::info("WebmailAuthService: Authentication successful via Webklex IMAP for {$email} on {$webklexResult['server']}");

            return true;
        }

        // Secondary: Native IMAP if extension happens to be available.
        if (function_exists('imap_open')) {
            $imapResult = $this->authenticateViaImapServers($servers, $email, $password);
            if ($imapResult['authenticated']) {
                $this->cacheMethod($email, $imapResult['server'], 'imap');
                Log::info("WebmailAuthService: Authentication successful via native IMAP for {$email} on {$imapResult['server']}");

                return true;
            }
        } else {
            Log::info("WebmailAuthService: IMAP extension unavailable, using non-IMAP auth methods for {$email}");
        }

        // PHP 8.4-safe path: try SMTP, cPanel API, and HTTP webmail across all configured servers.
        foreach ($servers as $server) {
            if ($this->authenticateViaSMTP($server, $email, $password)) {
                $this->cacheMethod($email, $server, 'smtp');
                Log::info("WebmailAuthService: Authentication successful via SMTP for {$email} on {$server}");

                return true;
            }

            if ($this->authenticateViaCpanelAPI($server, $email, $password)) {
                $this->cacheMethod($email, $server, 'cpanel');
                Log::info("WebmailAuthService: Authentication successful via cPanel API for {$email} on {$server}");

                return true;
            }

            if ($this->authenticateViaHttp($server, $email, $password)) {
                $this->cacheMethod($email, $server, 'http');
                Log::info("WebmailAuthService: Authentication successful via HTTP webmail for {$email} on {$server}");

                return true;
            }
        }

        Log::warning("WebmailAuthService: Authentication failed for {$email}");

        return false;
    }

    /**
     * Try a specific authentication method.
     */
    private function tryMethod(string $server, string $method, string $email, string $password): bool
    {
        return match ($method) {
            'webklex' => $this->authenticateViaWebklexIMAP($server, $email, $password),
            'imap' => $this->authenticateViaIMAP($server, $email, $password),
            'smtp' => $this->authenticateViaSMTP($server, $email, $password),
            'cpanel' => $this->authenticateViaCpanelAPI($server, $email, $password),
            'http' => $this->authenticateViaHttp($server, $email, $password),
            default => false,
        };
    }

    /**
     * Get cached successful authentication method for user.
     */
    private function getCachedMethod(string $email): ?array
    {
        return Cache::get(self::CACHE_PREFIX.md5($email));
    }

    /**
     * Cache successful authentication method for user.
     */
    private function cacheMethod(string $email, string $server, string $method): void
    {
        Cache::put(self::CACHE_PREFIX.md5($email), [
            'server' => $server,
            'method' => $method,
        ], now()->addDays(7));
    }

    /**
     * Clear cached authentication method for user.
     */
    private function clearCachedMethod(string $email): void
    {
        Cache::forget(self::CACHE_PREFIX.md5($email));
    }

    /**
     * Ensure username contains company domain when not provided.
     */
    private function normalizeEmail(string $email): string
    {
        $email = strtolower(trim($email));

        if (! str_contains($email, '@')) {
            return $email.'@kadunaelectric.com';
        }

        return $email;
    }

    /**
     * Build ordered server list with primary host first and duplicates removed.
     *
     * @return array<int, string>
     */
    private function buildServerList(string $primaryServer): array
    {
        return array_values(array_unique(array_filter([
            $primaryServer,
            'ds1253.tmddedicated.com',
            'mail.kadunaelectric.com',
            'webmail.kadunaelectric.com',
        ])));
    }

    /**
     * Try IMAP authentication across all configured mail servers.
     *
     * @return array{authenticated: bool, server: string|null, last_error: string|null}
     */
    private function authenticateViaImapServers(array $servers, string $email, string $password): array
    {
        $lastError = null;

        foreach ($servers as $server) {
            Log::debug("WebmailAuthService::IMAP: Attempting {$server} for {$email}");

            $result = $this->authenticateViaIMAPWithError($server, $email, $password);
            if ($result['authenticated']) {
                return [
                    'authenticated' => true,
                    'server' => $server,
                    'last_error' => null,
                ];
            }

            $lastError = $result['error'] ?? $lastError;
        }

        if ($lastError) {
            Log::debug("WebmailAuthService::IMAP: Last failure for {$email}: {$lastError}");
        }

        return [
            'authenticated' => false,
            'server' => null,
            'last_error' => $lastError,
        ];
    }

    /**
     * Try Webklex IMAP authentication across all configured mail servers.
     *
     * @return array{authenticated: bool, server: string|null, last_error: string|null}
     */
    private function authenticateViaWebklexImapServers(array $servers, string $email, string $password): array
    {
        $lastError = null;

        foreach ($servers as $server) {
            Log::debug("WebmailAuthService::Webklex IMAP: Attempting {$server} for {$email}");

            $result = $this->authenticateViaWebklexIMAPWithError($server, $email, $password);
            if ($result['authenticated']) {
                return [
                    'authenticated' => true,
                    'server' => $server,
                    'last_error' => null,
                ];
            }

            $lastError = $result['error'] ?? $lastError;
        }

        if ($lastError) {
            Log::debug("WebmailAuthService::Webklex IMAP: Last failure for {$email}: {$lastError}");
        }

        return [
            'authenticated' => false,
            'server' => null,
            'last_error' => $lastError,
        ];
    }

    /**
     * Webklex IMAP wrapper used by method cache fallback.
     */
    private function authenticateViaWebklexIMAP(string $server, string $email, string $password): bool
    {
        $result = $this->authenticateViaWebklexIMAPWithError($server, $email, $password);

        return $result['authenticated'];
    }

    /**
     * Authenticate via Webklex IMAP (PHP-level IMAP client).
     * Tries SSL 993 first, then plain 143.
     *
     * @return array{authenticated: bool, error: string|null}
     */
    private function authenticateViaWebklexIMAPWithError(string $server, string $email, string $password): array
    {
        if (! class_exists(ClientManager::class)) {
            return [
                'authenticated' => false,
                'error' => 'Webklex ClientManager class is not available.',
            ];
        }

        $profiles = [
            ['port' => 993, 'encryption' => 'ssl'],
            ['port' => 143, 'encryption' => false],
        ];

        foreach ($profiles as $profile) {
            try {
                $clientManager = new ClientManager([
                    'default' => 'dynamic',
                    'accounts' => [
                        'dynamic' => [
                            'host' => $server,
                            'port' => $profile['port'],
                            'protocol' => 'imap',
                            'encryption' => $profile['encryption'],
                            'validate_cert' => false,
                            'username' => $email,
                            'password' => $password,
                            'authentication' => null,
                            'timeout' => self::READ_TIMEOUT,
                            'extensions' => [],
                        ],
                    ],
                    'options' => [
                        'debug' => false,
                        'open' => [],
                    ],
                ]);

                $client = $clientManager->account('dynamic');
                $client->connect();
                $client->disconnect();

                return ['authenticated' => true, 'error' => null];
            } catch (\Throwable $e) {
                Log::debug("WebmailAuthService::Webklex IMAP error on {$server}:{$profile['port']} - {$e->getMessage()}");
            }
        }

        return [
            'authenticated' => false,
            'error' => 'Webklex IMAP authentication failed on all ports.',
        ];
    }

    /**
     * IMAP authentication wrapper used by method cache fallback.
     */
    private function authenticateViaIMAP(string $server, string $email, string $password): bool
    {
        $result = $this->authenticateViaIMAPWithError($server, $email, $password);

        return $result['authenticated'];
    }

    /**
     * Authenticate via IMAP using legacy project approach:
     * SSL on 993, then fallback to plain IMAP on 143.
     *
     * @return array{authenticated: bool, error: string|null}
     */
    private function authenticateViaIMAPWithError(string $server, string $email, string $password): array
    {
        if (! function_exists('imap_open')) {
            return [
                'authenticated' => false,
                'error' => 'IMAP extension not installed.',
            ];
        }

        try {
            $mailboxSsl = "{".$server.":993/imap/ssl/novalidate-cert}";
            $imapResource = @imap_open($mailboxSsl, $email, $password);

            if ($imapResource) {
                @imap_close($imapResource);

                return ['authenticated' => true, 'error' => null];
            }

            $mailboxPlain = "{".$server.":143/imap/novalidate-cert}";
            $imapResource = @imap_open($mailboxPlain, $email, $password);

            if ($imapResource) {
                @imap_close($imapResource);

                return ['authenticated' => true, 'error' => null];
            }

            $error = function_exists('imap_last_error') ? imap_last_error() : null;

            return [
                'authenticated' => false,
                'error' => $error ?: 'Unknown IMAP authentication failure.',
            ];
        } catch (\Throwable $e) {
            return [
                'authenticated' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Authenticate via cPanel API.
     */
    private function authenticateViaCpanelAPI(string $server, string $email, string $password): bool
    {
        try {
            Log::debug("WebmailAuthService::cPanel API: Attempting {$server}:2083");

            $url = "https://{$server}:2083/execute/Email/get_main";

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_USERPWD, "{$email}:{$password}");
            curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
            curl_setopt($curl, CURLOPT_TIMEOUT, self::READ_TIMEOUT);
            curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, self::CONNECT_TIMEOUT);

            $response = curl_exec($curl);
            $curlError = curl_error($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if ($curlError) {
                Log::debug("WebmailAuthService::cPanel API error: {$curlError}");

                return false;
            }

            Log::debug("WebmailAuthService::cPanel API: HTTP {$httpCode}");

            if ($httpCode === 200 || $httpCode === 401) {
                return $httpCode === 200;
            }
        } catch (\Exception $e) {
            Log::debug('WebmailAuthService::cPanel API exception: '.$e->getMessage());
        }

        return false;
    }

    /**
     * Authenticate via SMTP (Standard Mail Protocol).
     * Works without IMAP extension.
     */
    private function authenticateViaSMTP(string $server, string $email, string $password): bool
    {
        // Only try the most common ports for speed
        $ports = [
            587 => ['tls' => true, 'name' => 'TLS'],
            465 => ['tls' => true, 'name' => 'SSL'],
        ];

        foreach ($ports as $port => $config) {
            Log::debug("WebmailAuthService::SMTP: Attempting {$server}:{$port} ({$config['name']})");

            if ($this->testSMTPConnection($server, $email, $password, $port, $config['tls'])) {
                Log::debug("WebmailAuthService::SMTP: Success on port {$port}");

                return true;
            }
        }

        return false;
    }

    /**
     * Test SMTP connection.
     */
    private function testSMTPConnection(string $server, string $email, string $password, int $port, bool $useCrypto): bool
    {
        try {
            $socket = @fsockopen(
                $useCrypto ? "ssl://{$server}" : $server,
                $port,
                $errno,
                $errstr,
                self::CONNECT_TIMEOUT
            );

            if (! $socket) {
                Log::debug("WebmailAuthService::SMTP: Connection failed - Error {$errno}: {$errstr}");

                return false;
            }

            stream_set_timeout($socket, self::READ_TIMEOUT);

            // Read initial response
            $response = fgets($socket);
            if (strpos($response, '220') === false) {
                fclose($socket);

                return false;
            }

            // Send EHLO
            fwrite($socket, "EHLO attestation-app\r\n");
            $this->readMultilineResponse($socket);

            // Try AUTH LOGIN
            fwrite($socket, "AUTH LOGIN\r\n");
            $response = fgets($socket);

            if (strpos($response, '334') === false) {
                fclose($socket);

                return false;
            }

            // Send base64 encoded email
            fwrite($socket, base64_encode($email)."\r\n");
            $response = fgets($socket);

            if (strpos($response, '334') === false) {
                fclose($socket);

                return false;
            }

            // Send base64 encoded password
            fwrite($socket, base64_encode($password)."\r\n");
            $response = fgets($socket);

            // Check for successful authentication
            $success = strpos($response, '235') !== false || strpos($response, '2.7.0') !== false;

            fwrite($socket, "QUIT\r\n");
            fclose($socket);

            return $success;
        } catch (\Exception $e) {
            Log::debug('WebmailAuthService::SMTP: Exception - '.$e->getMessage());

            return false;
        }
    }

    /**
     * Read multiline SMTP response.
     */
    private function readMultilineResponse($socket): string
    {
        $response = '';
        while ($line = fgets($socket)) {
            $response .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }

        return $response;
    }

    /**
     * Authenticate via HTTP Webmail interface.
     */
    private function authenticateViaHttp(string $server, string $email, string $password): bool
    {
        try {
            $urls = [
                "https://{$server}/roundcube/",
                "https://{$server}/webmail/",
            ];

            foreach ($urls as $baseUrl) {
                Log::debug("WebmailAuthService::HTTP: Attempting {$baseUrl}");

                if ($this->testWebmailLogin($baseUrl, $email, $password)) {
                    return true;
                }
            }
        } catch (\Exception $e) {
            Log::debug('WebmailAuthService::HTTP: Exception - '.$e->getMessage());
        }

        return false;
    }

    /**
     * Test webmail login via HTTP.
     */
    private function testWebmailLogin(string $baseUrl, string $email, string $password): bool
    {
        try {
            $curl = curl_init($baseUrl.'index.php');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query([
                'username' => $email,
                'password' => $password,
                '_action' => 'login',
            ]));
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
            curl_setopt($curl, CURLOPT_TIMEOUT, self::READ_TIMEOUT);
            curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, self::CONNECT_TIMEOUT);
            curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);

            $response = curl_exec($curl);
            $curlError = curl_error($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if ($curlError) {
                return false;
            }

            return ($httpCode >= 200 && $httpCode < 300) &&
                   (strpos($response, 'login') === false || strpos($response, 'inbox') !== false);
        } catch (\Exception $e) {
            return false;
        }
    }
}
