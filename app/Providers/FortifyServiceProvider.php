<?php

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Models\User;
use App\Services\WebmailAuthService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureActions();
        $this->configureViews();
        $this->configureAuthentication();
        $this->configureRateLimiting();
    }

    /**
     * Configure custom authentication logic.
     *
     * cPanel/Webmail authentication for @kadunaelectric.com emails.
     * Local application users must already exist in the database.
     */
    private function configureAuthentication(): void
    {
        Fortify::authenticateUsing(function (Request $request) {
            $username = $request->input(Fortify::username());
            $password = $request->input('password');

            if (empty($username) || empty($password)) {
                return null;
            }

            // Normalize email address
            $email = Str::lower($username);
            if (! str_contains($email, '@')) {
                $email = $email.'@kadunaelectric.com';
            }

            // Fast-fail if user is not provisioned in the app.
            // This avoids expensive external auth calls for unknown accounts.
            $user = User::where('email', $email)->first();
            if (! $user) {
                \Log::warning("Authentication: Blocked login for unprovisioned user {$email}.");

                return null;
            }

            // Primary method: Webmail/cPanel authentication for company emails
            if (Str::endsWith($email, '@kadunaelectric.com')) {
                $webmail = new WebmailAuthService;
                $authenticated = $webmail->authenticate($email, $password);

                if ($authenticated) {
                    // Ensure designated account always has superadmin role.
                    if ($this->isDesignatedSuperAdmin($email) && $user->role !== 'superadmin') {
                        $user->role = 'superadmin';
                    }

                    // Mark email as verified for webmail-authenticated users.
                    if (empty($user->email_verified_at)) {
                        $user->email_verified_at = now();
                    }

                    if ($user->isDirty()) {
                        $user->save();
                    }

                    \Log::info("Authentication: User {$email} logged in via cPanel webmail.");

                    return $user;
                }
            }

            // Fallback: local password authentication for all provisioned users.
            // Allows login when webmail service is unreachable.
            if (Hash::check($password, $user->password)) {
                \Log::info("Authentication: User {$email} logged in via local password.");

                return $user;
            }

            \Log::warning("Authentication: Failed login attempt for {$email}");

            return null;
        });
    }

    /**
     * Check if this email should always be superadmin.
     */
    private function isDesignatedSuperAdmin(string $email): bool
    {
        $superAdminEmails = [
            'abdulrahman.kangiwa@kadunaelectric.com',
        ];

        return in_array(Str::lower($email), $superAdminEmails, true);
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(fn () => view('pages::auth.login'));
        Fortify::verifyEmailView(fn () => view('pages::auth.verify-email'));
        Fortify::twoFactorChallengeView(fn () => view('pages::auth.two-factor-challenge'));
        Fortify::confirmPasswordView(fn () => view('pages::auth.confirm-password'));
        Fortify::registerView(fn () => view('pages::auth.register'));
        Fortify::resetPasswordView(fn () => view('pages::auth.reset-password'));
        Fortify::requestPasswordResetLinkView(fn () => view('pages::auth.forgot-password'));
    }

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });
    }
}
