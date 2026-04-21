<x-layouts.base title="Admin Attestations">
    <div class="space-y-8">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                    Manage Attestations 📋
                </h1>
                <p class="text-slate-600 dark:text-slate-400">
                    View, edit, and manage all attestations
                </p>
            </div>
            <a href="{{ route('admin.attestations.create') }}" class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105">
                + Create New
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 dark:bg-green-900/20 border-l-4 border-green-500 p-4 rounded">
                <p class="text-green-700 dark:text-green-400 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Attestations Table -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 shadow-lg overflow-hidden">
            @if($attestations->count())
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-green-50 dark:bg-slate-700 border-b border-green-200 dark:border-green-900">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-green-900 dark:text-green-300">ID</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-green-900 dark:text-green-300">Department</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-green-900 dark:text-green-300">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-green-900 dark:text-green-300">Created</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-green-900 dark:text-green-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-green-100 dark:divide-slate-700">
                            @foreach($attestations as $attestation)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition">
                                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">#{{ $attestation->id }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-flex items-center gap-2">
                                            <span class="text-lg">{{ $attestation->department->emoji ?? '📋' }}</span>
                                            <span class="text-slate-900 dark:text-white font-medium">{{ $attestation->department->name }}</span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($attestation->status === 'pending')
                                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300 font-medium">
                                                <span class="w-2 h-2 rounded-full bg-yellow-600"></span>
                                                Pending
                                            </span>
                                        @elseif($attestation->status === 'approved')
                                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300 font-medium">
                                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                                Approved
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300 font-medium">
                                                <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                                Rejected
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                                        {{ $attestation->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.attestations.edit', $attestation) }}" class="px-3 py-2 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-900/50 transition font-medium">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.attestations.destroy', $attestation) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this attestation?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-2 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-lg hover:bg-red-200 dark:hover:bg-red-900/50 transition font-medium">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-green-200 dark:border-slate-700">
                    {{ $attestations->links() }}
                </div>
            @else
                <div class="p-12 text-center">
                    <p class="text-slate-600 dark:text-slate-400 mb-4">No attestations yet</p>
                    <a href="{{ route('admin.attestations.create') }}" class="text-green-600 hover:text-green-700 font-medium">
                        Create the first one →
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-layouts.base>
