<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Attestation Management System' }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gradient-to-br from-green-50 via-white to-green-50 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="sticky top-0 z-50 border-b border-green-200 dark:border-green-900 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 hover:opacity-80 transition">
                            <img src="{{ asset('images/kaduna-electric-logo.png') }}" alt="Kaduna Electric logo" class="h-9 w-auto">
                            <div class="font-bold text-xl text-green-700 dark:text-green-400">
                                Kaduna Electric
                            </div>
                        </a>
                    </div>
                    <div class="flex items-center gap-4">
                        @auth
                            <div class="hidden sm:flex items-center gap-2">
                                <span class="text-sm text-slate-600 dark:text-slate-400">
                                    {{ auth()->user()->name }}
                                </span>
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    @if(auth()->user()->role === 'superadmin') bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300
                                    @elseif(auth()->user()->role === 'admin') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300
                                    @elseif(auth()->user()->role === 'qhse') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300
                                    @elseif(auth()->user()->role === 'hod') bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300
                                    @else bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300
                                    @endif
                                ">
                                    {{ auth()->user()->role_name }}
                                </span>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
                                Login
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex-1 flex">
            @auth
                <!-- Sidebar -->
                <aside class="w-64 border-r border-green-200 dark:border-green-900 bg-white dark:bg-slate-800 p-6 hidden md:block">
                    <div class="space-y-6">
                        <!-- Dashboard Link (All Authenticated Users) -->
                        <div>
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900/30' }}">
                                Dashboard
                            </a>
                        </div>

                        @if(auth()->user()->hasAnyRole(['superadmin', 'admin', 'qhse']))
                            <!-- Admin Menu -->
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white mb-4">
                                    Administration
                                </h3>
                                <ul class="space-y-2">
                                    <li>
                                        <a href="{{ route('admin.attestations') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('admin.attestations*') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900/30' }}">
                                            Attestations
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.attestation-templates.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('admin.attestation-templates*') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900/30' }}">
                                            Templates
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('admin.reports*') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900/30' }}">
                                            Reports
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endif

                        @if(auth()->user()->isSuperAdmin())
                            <!-- Super Admin Menu -->
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white mb-4">
                                    System
                                </h3>
                                <ul class="space-y-2">
                                    <li>
                                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('admin.users*') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900/30' }}">
                                            User Management
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endif

                        @if(auth()->user()->isHod())
                            <!-- HOD Menu -->
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white mb-4">
                                    Approvals
                                </h3>
                                <ul class="space-y-2">
                                    <li>
                                        <a href="{{ route('hod.approvals.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('hod.approvals*') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900/30' }}">
                                            Review Submissions
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endif

                        @if(auth()->user()->isEmployee())
                            <!-- Employee Menu -->
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white mb-4">
                                    My Actions
                                </h3>
                                <ul class="space-y-2">
                                    <li>
                                        <a href="{{ route('attestations.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('attestations*') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900/30' }}">
                                            Submit Attestation
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endif

                        <!-- Settings (All Users) -->
                        <div class="pt-4 border-t border-green-200 dark:border-green-900">
                            <ul class="space-y-2">
                                <li>
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('profile*') ? 'bg-green-600 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-green-50 dark:hover:bg-green-900/30' }}">
                                        Profile Settings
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

