<x-layouts.base title="Attestation Approvals - HOD">
    <div class="space-y-8">
        <!-- Header -->
        <div>
            <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                Attestation Approvals 📋
            </h1>
            <p class="text-slate-600 dark:text-slate-400">
                Review and approve employee attestations for your department
            </p>
        </div>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('hod.approvals.index') }}" class="px-6 py-2 rounded-lg font-medium bg-gradient-to-r from-green-600 to-emerald-600 text-white hover:shadow-lg transition hover:-translate-y-0.5">
                All
            </a>
            <a href="?status=pending" class="px-6 py-2 rounded-lg font-medium bg-white dark:bg-slate-800 border border-yellow-300 dark:border-yellow-700 text-yellow-900 dark:text-yellow-300 hover:shadow-lg transition">
                Pending
            </a>
            <a href="?status=approved" class="px-6 py-2 rounded-lg font-medium bg-white dark:bg-slate-800 border border-emerald-300 dark:border-emerald-700 text-emerald-900 dark:text-emerald-300 hover:shadow-lg transition">
                Approved
            </a>
            <a href="?status=rejected" class="px-6 py-2 rounded-lg font-medium bg-white dark:bg-slate-800 border border-red-300 dark:border-red-700 text-red-900 dark:text-red-300 hover:shadow-lg transition">
                Rejected
            </a>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-50 dark:bg-green-900/20 border-2 border-green-200 dark:border-green-900 rounded-lg p-4">
                <p class="text-green-800 dark:text-green-300 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Attestations Table -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-green-200 dark:border-green-900 bg-green-50 dark:bg-green-900/20">
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Employee Name</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Payroll ID</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Submitted</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attestations as $attestation)
                            <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-green-50 dark:hover:bg-green-900/10 transition">
                                <td class="px-6 py-4 text-slate-900 dark:text-white font-medium">
                                    {{ $attestation->employee_name }}
                                </td>
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                    {{ $attestation->payroll_id }}
                                </td>
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                    {{ $attestation->email ?: 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($attestation->status === 'pending')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300">
                                            Pending Review
                                        </span>
                                    @elseif ($attestation->status === 'approved')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                                            Approved
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300">
                                            Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                                    {{ $attestation->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <a 
                                        href="{{ route('hod.approvals.show', $attestation) }}"
                                        class="px-4 py-2 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-900/50 transition text-sm font-medium"
                                    >
                                        Review
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="text-slate-600 dark:text-slate-400 mb-3">No attestations to review</p>
                                    <p class="text-sm text-slate-500 dark:text-slate-500">New submissions will appear here</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($attestations->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                    {{ $attestations->links() }}
                </div>
            @endif
        </div>

        <!-- Info Box -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-900 rounded-2xl p-6">
            <div class="flex gap-4">
                <div class="text-2xl flex-shrink-0">ℹ️</div>
                <div>
                    <h3 class="font-bold text-blue-900 dark:text-blue-300 mb-2">Your Role</h3>
                    <ul class="text-sm text-blue-800 dark:text-blue-200 space-y-1">
                        <li>• Review all attestations submitted by your department employees</li>
                        <li>• Approve attestations that meet safety and compliance standards</li>
                        <li>• Reject submissions that require corrections (with feedback)</li>
                        <li>• Track approval status and maintain records</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-layouts.base>
