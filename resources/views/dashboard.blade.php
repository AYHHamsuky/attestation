<x-layouts.base title="Admin Dashboard">
    <div class="space-y-8">
        <div>
            <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                Welcome, {{ auth()->user()->name }}!
            </h1>
            <p class="text-slate-600 dark:text-slate-400">
                Here is an overview of attestation activity.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 p-6 shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-slate-600 dark:text-slate-400 text-sm font-medium mb-1">Total Submissions</p>
                        <p class="text-4xl font-bold text-green-600">{{ $totalSubmissions ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                        <i class="fas fa-file-alt text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-yellow-200 dark:border-yellow-900 p-6 shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-slate-600 dark:text-slate-400 text-sm font-medium mb-1">Pending Review</p>
                        <p class="text-4xl font-bold text-yellow-600">{{ $pendingReview ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-emerald-200 dark:border-emerald-900 p-6 shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-slate-600 dark:text-slate-400 text-sm font-medium mb-1">Approved</p>
                        <p class="text-4xl font-bold text-emerald-600">{{ $approved ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                        <i class="fas fa-check-circle text-emerald-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 p-8 shadow-lg">
            <h2 class="text-2xl font-bold text-green-900 dark:text-green-300 mb-6">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('admin.attestations') }}" class="p-6 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border border-green-300 dark:border-green-700 rounded-xl hover:shadow-lg transition hover:-translate-y-1 group">
                    <h3 class="font-bold text-green-900 dark:text-green-300 mb-1">View All Attestations</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Review and manage all submissions</p>
                </a>

                <a href="{{ route('admin.reports.index') }}" class="p-6 bg-gradient-to-br from-indigo-50 to-blue-50 dark:from-indigo-900/20 dark:to-blue-900/20 border border-indigo-300 dark:border-indigo-700 rounded-xl hover:shadow-lg transition hover:-translate-y-1 group">
                    <h3 class="font-bold text-indigo-900 dark:text-indigo-300 mb-1">Reports</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Open analytics and reporting views</p>
                </a>

                <a href="{{ route('home') }}" class="p-6 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border border-blue-300 dark:border-blue-700 rounded-xl hover:shadow-lg transition hover:-translate-y-1 group">
                    <h3 class="font-bold text-blue-900 dark:text-blue-300 mb-1">Back to Home</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Return to the main landing page</p>
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 p-8 shadow-lg">
            <h2 class="text-2xl font-bold text-green-900 dark:text-green-300 mb-6">Recent Submissions</h2>

            @if($recentSubmissions && count($recentSubmissions) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b-2 border-green-200 dark:border-green-900 bg-green-50 dark:bg-green-900/20">
                                <th class="px-4 py-3 text-left font-semibold text-green-900 dark:text-green-300">Employee</th>
                                <th class="px-4 py-3 text-left font-semibold text-green-900 dark:text-green-300">Department</th>
                                <th class="px-4 py-3 text-left font-semibold text-green-900 dark:text-green-300">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-green-900 dark:text-green-300">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSubmissions as $submission)
                                <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-green-50 dark:hover:bg-green-900/10">
                                    <td class="px-4 py-3 text-slate-900 dark:text-white font-medium">{{ $submission->employee_name }}</td>
                                    <td class="px-4 py-3 text-slate-700 dark:text-slate-300">{{ $submission->department->name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            @if ($submission->status === 'approved')
                                                bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300
                                            @elseif ($submission->status === 'pending')
                                                bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300
                                            @else
                                                bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300
                                            @endif
                                        ">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600 dark:text-slate-400 text-xs">{{ $submission->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-slate-600 dark:text-slate-400 mb-4">No submissions yet</p>
                    <p class="text-sm text-slate-500 dark:text-slate-500">Submissions will appear here as users submit attestation forms.</p>
                </div>
            @endif
        </div>
    </div>
</x-layouts.base>
