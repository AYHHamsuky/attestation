<x-layouts.base :title="'Review Attestation - ' . $attestation->employee_name">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-4xl font-bold text-green-900 dark:text-green-300">
                        Review Attestation
                    </h1>
                    <p class="text-slate-600 dark:text-slate-400 mt-2">
                        {{ $attestation->employee_name }} - {{ $attestation->department->name }}
                    </p>
                </div>
                <div class="text-right">
                    @if ($attestation->status === 'pending')
                        <span class="inline-block px-4 py-2 rounded-lg text-sm font-semibold bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300">
                            Pending Review
                        </span>
                    @elseif ($attestation->status === 'approved')
                        <span class="inline-block px-4 py-2 rounded-lg text-sm font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                            Approved
                        </span>
                    @else
                        <span class="inline-block px-4 py-2 rounded-lg text-sm font-semibold bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300">
                            Rejected
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 p-8 shadow-lg space-y-6">
            <!-- Personal Information -->
            <div class="border-b-2 border-green-200 dark:border-green-900 pb-6">
                <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">👤 Personal Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Full Name</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->employee_name }}</p>
                    </div>
                    @if ($attestation->middle_name)
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Middle Name</p>
                            <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->middle_name }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Payroll ID</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->payroll_id }}</p>
                    </div>
                </div>
            </div>

            <!-- Work Information -->
            <div class="border-b-2 border-green-200 dark:border-green-900 pb-6">
                <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">💼 Work Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Designation</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->designation ?: 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Work Location</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->work_location ?: 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Email</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->email ?: 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Phone</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->phone_no }}</p>
                    </div>
                    @if ($attestation->address)
                        <div class="md:col-span-2">
                            <p class="text-sm text-slate-600 dark:text-slate-400">Address</p>
                            <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->address }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Signature Information -->
            <div class="border-b-2 border-green-200 dark:border-green-900 pb-6">
                <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">✍️ Signature Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Employee Signature</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->employee_signature }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Date of Signature</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->employee_signed_date->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Submission Information -->
            <div>
                <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">📅 Submission Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Submitted On</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Year</p>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->year }}</p>
                    </div>
                </div>
            </div>

            <!-- Rejection Reason (if rejected) -->
            @if ($attestation->status === 'rejected' && $attestation->rejection_reason)
                <div class="p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 dark:border-red-400 rounded">
                    <p class="text-sm text-red-800 dark:text-red-200 font-semibold mb-2">Rejection Reason:</p>
                    <p class="text-red-700 dark:text-red-300">{{ $attestation->rejection_reason }}</p>
                </div>
            @endif
        </div>

        <!-- Actions -->
        @if ($attestation->status === 'pending')
            <div class="mt-8 flex gap-4">
                <form action="{{ route('hod.approvals.approve', $attestation) }}" method="POST" class="flex-1">
                    @csrf
                    <button 
                        type="submit"
                        class="w-full px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105"
                    >
                        ✓ Approve Attestation
                    </button>
                </form>

                <button 
                    type="button"
                    onclick="document.getElementById('rejectForm').style.display = 'block'"
                    class="flex-1 px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition"
                >
                    ✗ Reject Attestation
                </button>

                <a 
                    href="{{ route('hod.approvals.index') }}"
                    class="px-6 py-3 bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-white font-semibold rounded-lg hover:bg-slate-300 dark:hover:bg-slate-600 transition"
                >
                    Cancel
                </a>
            </div>

            <!-- Rejection Form -->
            <div id="rejectForm" style="display: none;" class="mt-8 p-6 bg-red-50 dark:bg-red-900/20 border-2 border-red-200 dark:border-red-900 rounded-2xl">
                <h3 class="text-lg font-bold text-red-900 dark:text-red-300 mb-4">Reject Attestation</h3>
                <form action="{{ route('hod.approvals.reject', $attestation) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="rejection_reason" class="block text-sm font-semibold text-red-900 dark:text-red-300 mb-2">
                            Reason for Rejection <span class="text-red-600">*</span>
                        </label>
                        <textarea 
                            id="rejection_reason"
                            name="rejection_reason"
                            required
                            rows="4"
                            class="w-full px-4 py-2 rounded-lg border border-red-300 dark:border-red-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-red-500"
                            placeholder="Explain why this attestation is being rejected..."
                        ></textarea>
                        @error('rejection_reason')
                            <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex gap-3">
                        <button 
                            type="submit"
                            class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition"
                        >
                            Confirm Rejection
                        </button>
                        <button 
                            type="button"
                            onclick="document.getElementById('rejectForm').style.display = 'none'"
                            class="px-6 py-2 bg-slate-300 dark:bg-slate-600 text-slate-900 dark:text-white font-semibold rounded-lg hover:bg-slate-400 dark:hover:bg-slate-700 transition"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="mt-8">
                <a 
                    href="{{ route('hod.approvals.index') }}"
                    class="px-6 py-3 bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-white font-semibold rounded-lg hover:bg-slate-300 dark:hover:bg-slate-600 transition"
                >
                    ← Back to List
                </a>
            </div>
        @endif
    </div>
</x-layouts.base>
