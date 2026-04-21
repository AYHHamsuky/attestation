<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Attestation Management System</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gradient-to-br from-green-50 via-white to-green-50 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900">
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
                    @auth
                        <div class="flex items-center gap-4">
                            <span class="text-sm text-slate-600 dark:text-slate-400">
                                {{ auth()->user()->name }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-20">
            <div class="max-w-6xl w-full">
                <!-- Header -->
                <div class="text-center mb-16">
                    <h1 class="text-5xl md:text-6xl font-bold text-green-900 dark:text-green-300 mb-4">
                        Attestation Management System
                    </h1>
                    <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                        Streamline your attestation process with our secure, easy-to-use platform
                    </p>
                </div>

                <!-- Portal Card -->
                <div class="max-w-lg mx-auto mb-12">
                    <div class="group relative overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="absolute inset-0 bg-gradient-to-br from-green-500 to-emerald-600 opacity-0 group-hover:opacity-5 transition-opacity"></div>
                        <div class="bg-white dark:bg-slate-800 border-2 border-green-200 dark:border-green-900 rounded-2xl p-8 relative z-10 flex flex-col">
                            <h2 class="text-3xl font-bold text-green-900 dark:text-green-300 mb-3">
                                Get Started
                            </h2>
                            <p class="text-slate-600 dark:text-slate-400 mb-6 text-lg">
                                Sign in to submit attestations, review submissions, or manage the system based on your role
                            </p>
                            <ul class="space-y-2 mb-8 text-sm text-slate-600 dark:text-slate-400">
                                <li class="flex items-center gap-2">
                                    Submit &amp; track attestation forms
                                </li>
                                <li class="flex items-center gap-2">
                                    Approve or review submissions
                                </li>
                                <li class="flex items-center gap-2">
                                    Generate reports &amp; manage users
                                </li>
                            </ul>
                            @auth
                                <a href="{{ route('dashboard') }}" class="mt-auto inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-xl transition-all duration-200 transform group-hover:scale-105">
                                    Go to Dashboard
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="mt-auto inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-xl transition-all duration-200 transform group-hover:scale-105">
                                    Sign In
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-green-200 dark:border-green-900 p-8 md:p-12">
                    <h3 class="text-2xl font-bold text-green-900 dark:text-green-300 mb-8 text-center">
                        Why Choose Our System
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="text-center">
                            <h4 class="font-bold text-slate-900 dark:text-white mb-2">Secure</h4>
                            <p class="text-slate-600 dark:text-slate-400">
                                Enterprise-grade security with encrypted data transmission
                            </p>
                        </div>
                        <div class="text-center">
                            <h4 class="font-bold text-slate-900 dark:text-white mb-2">Fast</h4>
                            <p class="text-slate-600 dark:text-slate-400">
                                Quick submission and processing with instant confirmation
                            </p>
                        </div>
                        <div class="text-center">
                            <h4 class="font-bold text-slate-900 dark:text-white mb-2">Transparent</h4>
                            <p class="text-slate-600 dark:text-slate-400">
                                Complete visibility and real-time status tracking
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="border-t border-green-200 dark:border-green-900 bg-white dark:bg-slate-800 py-8 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    <div>
                        <h4 class="font-bold text-slate-900 dark:text-white mb-2">About</h4>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Streamlined attestation management for Kaduna Electric
                        </p>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 dark:text-white mb-2">Quick Links</h4>
                        <ul class="text-sm text-slate-600 dark:text-slate-400 space-y-1">
                            <li><a href="{{ route('login') }}" class="hover:text-green-600">Sign In</a></li>
                            <li><a href="{{ route('dashboard') }}" class="hover:text-green-600">Dashboard</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 dark:text-white mb-2">Support</h4>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Email: support@kadunaelectric.ng
                        </p>
                    </div>
                </div>
                <div class="border-t border-green-200 dark:border-green-900 pt-6 text-center text-slate-600 dark:text-slate-400 text-sm">
                    &copy; {{ date('Y') }} Kaduna Electric. All rights reserved.
                </div>
            </div>
        </footer>
    </body>
</html>

