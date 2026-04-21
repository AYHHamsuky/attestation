<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <title>Executive Login</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="executive-body executive-login-body">
        <main class="executive-login-shell">
            <section class="executive-login-panel">
                <div class="executive-login-brand">
                    <p>Executive BI Platform</p>
                    <h1>Kaduna Electric</h1>
                </div>

                <h2>Executive Login</h2>
                <p class="executive-login-copy">Secure access for board and leadership insights.</p>

                @auth
                    <a href="{{ route('executive.dashboard') }}" class="executive-login-action">Continue to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="executive-login-action">Sign in with Enterprise Account</a>
                @endauth

                <ul class="executive-login-points">
                    <li>Revenue and consumption intelligence</li>
                    <li>Forecast confidence and risk indicators</li>
                    <li>Governance and production trust signals</li>
                </ul>
            </section>
        </main>
    </body>
</html>
