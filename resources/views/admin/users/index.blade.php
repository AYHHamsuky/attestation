<x-layouts.base title="User Management">
    <div class="space-y-8">
        <!-- Header -->
        <div>
            <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                User Management
            </h1>
            <p class="text-slate-600 dark:text-slate-400">
                Manage user roles and permissions across the system
            </p>
            <div class="mt-4">
                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-user-plus mr-2"></i>
                    Create User
                </a>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-50 dark:bg-green-900/20 border-l-4 border-green-500 p-4 rounded-r-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800 dark:text-green-300">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Users Table -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 shadow-lg overflow-hidden">
            <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-b border-green-200 dark:border-green-900">
                <h2 class="text-2xl font-bold text-green-900 dark:text-green-300 flex items-center">
                    <i class="fas fa-users mr-3"></i>
                    All Users ({{ $users->total() }})
                </h2>
            </div>

            @if ($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b-2 border-green-200 dark:border-green-900 bg-green-50 dark:bg-green-900/20">
                                <th class="px-6 py-4 text-left font-semibold text-green-900 dark:text-green-300">Name</th>
                                <th class="px-6 py-4 text-left font-semibold text-green-900 dark:text-green-300">Email</th>
                                <th class="px-6 py-4 text-left font-semibold text-green-900 dark:text-green-300">Role</th>
                                <th class="px-6 py-4 text-left font-semibold text-green-900 dark:text-green-300">Department</th>
                                <th class="px-6 py-4 text-left font-semibold text-green-900 dark:text-green-300">Status</th>
                                <th class="px-6 py-4 text-left font-semibold text-green-900 dark:text-green-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @foreach ($users as $user)
                                <tr class="hover:bg-green-50 dark:hover:bg-green-900/10 transition-colors">
                                    <td class="px-6 py-4 text-slate-900 dark:text-white font-medium">
                                        {{ $user->name }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 dark:text-slate-400 font-mono text-xs">
                                        {{ $user->email }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            @if ($user->role === 'superadmin')
                                                bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300
                                            @elseif ($user->role === 'admin')
                                                bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300
                                            @elseif ($user->role === 'hod')
                                                bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300
                                            @elseif ($user->role === 'qhse')
                                                bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300
                                            @else
                                                bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300
                                            @endif
                                        ">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $user->department?->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            @if ($user->email_verified_at)
                                                bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300
                                            @else
                                                bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300
                                            @endif
                                        ">
                                            @if ($user->email_verified_at)
                                                ✓ Verified
                                            @else
                                                ⏳ Pending
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium transition-colors">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 font-medium transition-colors"
                                                    onclick="return confirm('Are you sure you want to delete this user?');">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 bg-green-50 dark:bg-green-900/10 border-t border-green-200 dark:border-green-900">
                    {{ $users->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-users text-slate-300 dark:text-slate-600 text-4xl mb-4 block"></i>
                    <p class="text-slate-600 dark:text-slate-400">No users found</p>
                </div>
            @endif
        </div>
    </div>
</x-layouts.base>
