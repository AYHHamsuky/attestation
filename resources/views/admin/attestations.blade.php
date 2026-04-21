<x-layouts.base title="Manage Attestations">
    <div class="space-y-8">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                    Manage Attestations 📋
                </h1>
                <p class="text-slate-600 dark:text-slate-400">
                    Review and manage all attestation submissions
                </p>
            </div>
            <a 
                href="{{ route('admin.attestations.create') }}"
                class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105"
            >
                + Create Attestation
            </a>
        </div>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap gap-3">
            <button class="px-6 py-2 rounded-lg font-medium bg-gradient-to-r from-green-600 to-emerald-600 text-white hover:shadow-lg transition hover:-translate-y-0.5">
                All
            </button>
            <button class="px-6 py-2 rounded-lg font-medium bg-white dark:bg-slate-800 border border-yellow-300 dark:border-yellow-700 text-yellow-900 dark:text-yellow-300 hover:shadow-lg transition">
                Pending
            </button>
            <button class="px-6 py-2 rounded-lg font-medium bg-white dark:bg-slate-800 border border-emerald-300 dark:border-emerald-700 text-emerald-900 dark:text-emerald-300 hover:shadow-lg transition">
                Approved
            </button>
            <button class="px-6 py-2 rounded-lg font-medium bg-white dark:bg-slate-800 border border-red-300 dark:border-red-700 text-red-900 dark:text-red-300 hover:shadow-lg transition">
                Rejected
            </button>
        </div>

        <!-- Attestations Table -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-green-200 dark:border-green-900 bg-green-50 dark:bg-green-900/20">
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Employee Name</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Department</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Date</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-green-50 dark:hover:bg-green-900/10 transition">
                            <td colspan="6" class="px-6 py-12 text-center">
                                <p class="text-slate-600 dark:text-slate-400 mb-3">No attestations submitted yet</p>
                                <p class="text-sm text-slate-500 dark:text-slate-500">Submitted forms will appear here for review</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Information Box -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-900 rounded-2xl p-6">
            <div class="flex gap-4">
                <div class="text-2xl flex-shrink-0">ℹ️</div>
                <div>
                    <h3 class="font-bold text-blue-900 dark:text-blue-300 mb-2">About Review Process</h3>
                    <ul class="text-sm text-blue-800 dark:text-blue-200 space-y-1">
                        <li>• Review each submitted attestation carefully</li>
                        <li>• Approve valid submissions or request additional information</li>
                        <li>• Send notifications to employees about the status</li>
                        <li>• Keep records of all submissions for compliance</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-layouts.base>
