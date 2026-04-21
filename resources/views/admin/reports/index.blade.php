<x-layouts.base title="Attestation Reports">
    <div class="space-y-8">
        <div>
            <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">Attestation Reports</h1>
            <p class="text-slate-600 dark:text-slate-400">
                Analyze submissions and download Excel-compatible reports.
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 shadow-lg p-6">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Department</label>
                    <select name="department_id" class="w-full rounded-lg border-green-200 dark:border-green-900 dark:bg-slate-700 dark:text-white focus:ring-green-500 focus:border-green-500">
                        <option value="">All departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border-green-200 dark:border-green-900 dark:bg-slate-700 dark:text-white focus:ring-green-500 focus:border-green-500">
                        <option value="">All statuses</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Submission Type</label>
                    <select name="submission_type" class="w-full rounded-lg border-green-200 dark:border-green-900 dark:bg-slate-700 dark:text-white focus:ring-green-500 focus:border-green-500">
                        <option value="">All types</option>
                        <option value="employee" @selected(request('submission_type') === 'employee')>Employee</option>
                        <option value="admin" @selected(request('submission_type') === 'admin')>Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Year</label>
                    <input type="number" name="year" value="{{ request('year') }}" class="w-full rounded-lg border-green-200 dark:border-green-900 dark:bg-slate-700 dark:text-white focus:ring-green-500 focus:border-green-500" placeholder="e.g. 2026">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-lg border-green-200 dark:border-green-900 dark:bg-slate-700 dark:text-white focus:ring-green-500 focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-lg border-green-200 dark:border-green-900 dark:bg-slate-700 dark:text-white focus:ring-green-500 focus:border-green-500">
                </div>

                <div class="md:col-span-2 lg:col-span-3 flex flex-wrap gap-3 pt-2">
                    <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">
                        Apply Filters
                    </button>
                    <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-900 rounded-lg font-medium">
                        Reset
                    </a>
                    <a href="{{ route('admin.reports.export.csv', request()->query()) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium">
                        Download CSV (Excel)
                    </a>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-xl border-2 border-green-200 dark:border-green-900 p-5">
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-chart-bar text-green-600"></i>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Total</p>
                </div>
                <p class="text-3xl font-bold text-slate-900 dark:text-white">{{ $totalSubmissions }}</p>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-xl border-2 border-emerald-200 dark:border-emerald-900 p-5">
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-check-circle text-emerald-600"></i>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Approved</p>
                </div>
                <p class="text-3xl font-bold text-emerald-600">{{ $approvedSubmissions }}</p>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-xl border-2 border-yellow-200 dark:border-yellow-900 p-5">
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-clock text-yellow-600"></i>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pending</p>
                </div>
                <p class="text-3xl font-bold text-yellow-600">{{ $pendingSubmissions }}</p>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-xl border-2 border-red-200 dark:border-red-900 p-5">
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-times-circle text-red-600"></i>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Rejected</p>
                </div>
                <p class="text-3xl font-bold text-red-600">{{ $rejectedSubmissions }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-green-200 dark:border-green-900 bg-green-50 dark:bg-green-900/10">
                <h2 class="text-xl font-bold text-green-900 dark:text-green-300">Department Summary</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-green-50 dark:bg-green-900/20 border-b-2 border-green-200 dark:border-green-900">
                            <th class="px-6 py-3 text-left font-semibold text-green-900 dark:text-green-300">Department</th>
                            <th class="px-6 py-3 text-left font-semibold text-green-900 dark:text-green-300">Submissions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($departmentSummary as $row)
                            <tr class="hover:bg-green-50 dark:hover:bg-green-900/10">
                                <td class="px-6 py-3 text-slate-900 dark:text-white">{{ $row->department?->name ?? 'N/A' }}</td>
                                <td class="px-6 py-3 text-slate-700 dark:text-slate-300">{{ $row->total }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-6 py-6 text-center text-slate-500 dark:text-slate-400">No data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-green-200 dark:border-green-900 bg-green-50 dark:bg-green-900/10">
                <h2 class="text-xl font-bold text-green-900 dark:text-green-300">Users Who Submitted Attestation</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-green-50 dark:bg-green-900/20 border-b-2 border-green-200 dark:border-green-900">
                            <th class="px-6 py-3 text-left font-semibold text-green-900 dark:text-green-300">Name</th>
                            <th class="px-6 py-3 text-left font-semibold text-green-900 dark:text-green-300">Email</th>
                            <th class="px-6 py-3 text-left font-semibold text-green-900 dark:text-green-300">Submissions</th>
                            <th class="px-6 py-3 text-left font-semibold text-green-900 dark:text-green-300">Last Submission</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($userSummary as $row)
                            <tr class="hover:bg-green-50 dark:hover:bg-green-900/10">
                                <td class="px-6 py-3 text-slate-900 dark:text-white">{{ $row->employee_name ?: 'Unknown Employee' }}</td>
                                <td class="px-6 py-3 text-slate-700 dark:text-slate-300">{{ $row->email }}</td>
                                <td class="px-6 py-3 text-slate-700 dark:text-slate-300">{{ $row->submissions }}</td>
                                <td class="px-6 py-3 text-slate-700 dark:text-slate-300">
                                    {{ \Carbon\Carbon::parse($row->last_submission)->format('M d, Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-slate-500 dark:text-slate-400">No user submissions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 bg-green-50 dark:bg-green-900/10 border-t border-green-200 dark:border-green-900">
                {{ $userSummary->links() }}
            </div>
        </div>
    </div>
</x-layouts.base>
