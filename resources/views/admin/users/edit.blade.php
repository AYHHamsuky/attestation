<x-layouts.base title="Edit User Role">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.users.index') }}" class="text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-300 font-medium mb-4 inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Users
            </a>
            <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                Edit User Role
            </h1>
            <p class="text-slate-600 dark:text-slate-400">
                Update role and department assignment for {{ $user->name }}
            </p>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 p-4 rounded-r-lg mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800 dark:text-red-300">Please fix the following errors:</h3>
                        <ul class="mt-2 text-sm text-red-700 dark:text-red-400 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- User Info Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 shadow-lg p-6 mb-8">
            <div class="flex items-center gap-4 pb-6 border-b border-green-200 dark:border-green-900">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-green-400 to-emerald-600 flex items-center justify-center text-white text-2xl font-bold">
                    {{ $user->initials() }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $user->name }}</h2>
                    <p class="text-slate-600 dark:text-slate-400 font-mono text-sm">{{ $user->email }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4">
                <div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 font-medium mb-1">Current Role</p>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold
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
                </div>
                <div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 font-medium mb-1">Member Since</p>
                    <p class="text-slate-900 dark:text-white">{{ $user->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 shadow-lg p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Role Selection -->
            <div>
                <label for="role" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">
                    <i class="fas fa-shield-alt text-green-600 dark:text-green-400 mr-2"></i>
                    Assign Role
                </label>
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($roles as $roleOption)
                        <label class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all
                            @if ($user->role === $roleOption)
                                border-green-500 bg-green-50 dark:bg-green-900/20
                            @else
                                border-green-200 dark:border-green-900 hover:border-green-300 dark:hover:border-green-700
                            @endif
                        ">
                            <input type="radio" name="role" value="{{ $roleOption }}"
                                   @if ($user->role === $roleOption) checked @endif
                                   class="w-4 h-4 text-green-600 dark:text-green-400">
                            <span class="ml-3 font-medium text-slate-900 dark:text-white">
                                {{ ucfirst($roleOption) }}
                            </span>
                            @if ($user->role === $roleOption)
                                <i class="fas fa-check text-green-600 dark:text-green-400 ml-auto"></i>
                            @endif
                        </label>
                    @endforeach
                </div>
                @error('role')
                    <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Department Selection -->
            <div>
                <label for="department_id" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">
                    <i class="fas fa-building text-green-600 dark:text-green-400 mr-2"></i>
                    Department (Optional)
                </label>
                <select name="department_id" id="department_id"
                        class="w-full px-4 py-3 border-2 border-green-200 dark:border-green-900 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                    <option value="">-- Select Department --</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}"
                                @if ($user->department_id === $dept->id) selected @endif>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                    Required for HOD and Employee roles
                </p>
                @error('department_id')
                    <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4 pt-6 border-t border-green-200 dark:border-green-900">
                <button type="submit"
                        class="flex-1 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold py-3 px-6 rounded-lg transition-all shadow-lg hover:shadow-xl">
                    <i class="fas fa-save mr-2"></i>
                    Save Changes
                </button>
                <a href="{{ route('admin.users.index') }}"
                   class="flex-1 bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-600 font-semibold py-3 px-6 rounded-lg transition-all text-center">
                    Cancel
                </a>
            </div>
        </form>

        <!-- Role Descriptions -->
        <div class="bg-green-50 dark:bg-green-900/20 border-2 border-green-200 dark:border-green-900 rounded-2xl p-6 mt-8">
            <h3 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">
                <i class="fas fa-info-circle mr-2"></i>
                Role Descriptions
            </h3>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="font-semibold text-green-900 dark:text-green-300">Super Admin</p>
                    <p class="text-green-800 dark:text-green-400">Full system access. Can manage all users and roles.</p>
                </div>
                <div>
                    <p class="font-semibold text-green-900 dark:text-green-300">Admin</p>
                    <p class="text-green-800 dark:text-green-400">Upload attestations, manage templates, view all submissions.</p>
                </div>
                <div>
                    <p class="font-semibold text-green-900 dark:text-green-300">HOD</p>
                    <p class="text-green-800 dark:text-green-400">Review and approve employee attestations in their department.</p>
                </div>
                <div>
                    <p class="font-semibold text-green-900 dark:text-green-300">QHSE</p>
                    <p class="text-green-800 dark:text-green-400">Monitor compliance and generate safety reports.</p>
                </div>
                <div>
                    <p class="font-semibold text-green-900 dark:text-green-300">Employee</p>
                    <p class="text-green-800 dark:text-green-400">Submit and manage their own attestation forms.</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.base>
