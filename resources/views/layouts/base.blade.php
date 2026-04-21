<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Attestation Management System' }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gradient-to-br from-green-50 via-white to-green-50 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="sticky top-0 z-50 border-b border-green-200 dark:border-green-900 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/kaduna-electric-logo.png') }}" alt="Kaduna Electric logo" class="h-9 w-auto">
                        <div class="font-bold text-xl text-green-700 dark:text-green-400">
                            Kaduna Electric
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-slate-600 dark:text-slate-400">
                            {{ auth()->user()->name ?? 'Guest' }}
                        </span>
                        @auth
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                                    Logout
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex-1 flex">
            @auth
                <!-- Sidebar for Admin -->
                <aside class="w-64 border-r border-green-200 dark:border-green-900 bg-white dark:bg-slate-800 p-6 hidden md:block">
                    <div class="space-y-6">
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white mb-4">Admin Menu</h3>
                            <ul class="space-y-2">
                                <li>
                                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900' }}">
                                        Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.attestations') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('admin.attestations') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900' }}">
                                        Attestations
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </aside>
            @endauth

            <!-- Main Content Area -->
            <main class="flex-1 px-4 md:px-8 py-8">
                {{ $slot }}
            </main>
        </div>

        <!-- Footer -->
        <footer class="border-t border-green-200 dark:border-green-900 bg-white dark:bg-slate-800 py-6 px-4 text-center text-slate-600 dark:text-slate-400 text-sm">
            &copy; {{ date('Y') }} Kaduna Electric. All rights reserved.
        </footer>
    </body>
</html>

