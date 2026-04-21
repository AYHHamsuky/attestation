<x-layouts.base title="Manage Attestation Templates">
    <div class="space-y-8">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                    Attestation Templates 📋
                </h1>
                <p class="text-slate-600 dark:text-slate-400">
                    Manage departmental hazards and attestation statements by year
                </p>
            </div>
            <a 
                href="{{ route('admin.attestation-templates.create') }}"
                class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105"
            >
                + Create Template
            </a>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-50 dark:bg-green-900/20 border-2 border-green-200 dark:border-green-900 rounded-lg p-4">
                <p class="text-green-800 dark:text-green-300 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Templates Table -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-green-200 dark:border-green-900 bg-green-50 dark:bg-green-900/20">
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Department</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Year</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Uploaded By</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Created</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($templates as $template)
                            <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-green-50 dark:hover:bg-green-900/10 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="text-xl">{{ $template->department->emoji ?? '📋' }}</span>
                                        <span class="font-medium text-slate-900 dark:text-white">{{ $template->department->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-900 dark:text-white font-semibold">{{ $template->year }}</td>
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-400">{{ $template->uploadedBy?->name ?? 'System' }}</td>
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-400 text-sm">{{ $template->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-3">
                                        <a 
                                            href="{{ route('admin.attestation-templates.show', $template) }}"
                                            class="px-4 py-2 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-lg hover:bg-green-200 dark:hover:bg-green-900/50 transition text-sm font-medium"
                                            title="View Template"
                                        >
                                            View
                                        </a>
                                        <a 
                                            href="{{ route('admin.attestation-templates.edit', $template) }}"
                                            class="px-4 py-2 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-900/50 transition text-sm font-medium"
                                        >
                                            Edit
                                        </a>
                                        <form 
                                            action="{{ route('admin.attestation-templates.destroy', $template) }}" 
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Are you sure? This will delete the template.');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button 
                                                type="submit"
                                                class="px-4 py-2 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-lg hover:bg-red-200 dark:hover:bg-red-900/50 transition text-sm font-medium"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <p class="text-slate-600 dark:text-slate-400 mb-3">No attestation templates yet</p>
                                    <a href="{{ route('admin.attestation-templates.create') }}" class="text-green-600 dark:text-green-400 hover:underline">Create the first template</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($templates->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                    {{ $templates->links() }}
                </div>
            @endif
        </div>

        <!-- Info Box -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-900 rounded-2xl p-6">
            <div class="flex gap-4">
                <div class="text-2xl flex-shrink-0">ℹ️</div>
                <div>
                    <h3 class="font-bold text-blue-900 dark:text-blue-300 mb-2">About Attestation Templates</h3>
                    <ul class="text-sm text-blue-800 dark:text-blue-200 space-y-1">
                        <li>• Upload departmental hazards and risks registers annually</li>
                        <li>• Create the attestation statement that employees must accept</li>
                        <li>• Employees will see these as read-only when filling attestation forms</li>
                        <li>• One template per department per year</li>
                        <li>• Update templates before employees start the attestation process</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-layouts.base>
