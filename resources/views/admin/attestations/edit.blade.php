<x-layouts.base title="Edit Attestation">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                Edit Attestation ✏️
            </h1>
            <p class="text-slate-600 dark:text-slate-400">
                Update the attestation details and status
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 p-8 shadow-lg">
            <form action="{{ route('admin.attestations.update', $attestation) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Department Selection -->
                <div>
                    <label for="department_id" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                        Department <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="department_id"
                        name="department_id"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $attestation->department_id) == $dept->id ? 'selected' : '' }}>
                                {{ $dept->emoji ?? '📋' }} {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Selection -->
                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="status"
                        name="status"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="pending" {{ old('status', $attestation->status) === 'pending' ? 'selected' : '' }}>
                            ⏳ Pending
                        </option>
                        <option value="approved" {{ old('status', $attestation->status) === 'approved' ? 'selected' : '' }}>
                            ✓ Approved
                        </option>
                        <option value="rejected" {{ old('status', $attestation->status) === 'rejected' ? 'selected' : '' }}>
                            ✗ Rejected
                        </option>
                    </select>
                    @error('status')
                        <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Attestation Content -->
                <div>
                    <label for="attestation_content" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                        Attestation Content
                    </label>
                    <textarea
                        id="attestation_content"
                        name="attestation_content"
                        rows="8"
                        placeholder="Update the attestation content if needed"
                        class="w-full px-4 py-3 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500"
                    >{{ old('attestation_content', $attestation->attestation_content) }}</textarea>
                    @if($attestation->attestation_file)
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                            📁 Current file: <a href="{{ asset('storage/' . $attestation->attestation_file) }}" target="_blank" class="text-green-600 hover:text-green-700 font-medium">
                                {{ basename($attestation->attestation_file) }}
                            </a>
                        </p>
                    @endif
                    @error('attestation_content')
                        <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Original Details -->
                <div class="border-t-2 border-green-200 dark:border-green-900 pt-6">
                    <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">Original Details</h2>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-slate-600 dark:text-slate-400">Created</p>
                            <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-slate-600 dark:text-slate-400">Last Updated</p>
                            <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-slate-600 dark:text-slate-400">Submitted By</p>
                            <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->employee_name }}</p>
                        </div>
                        <div>
                            <p class="text-slate-600 dark:text-slate-400">Payroll ID</p>
                            <p class="text-slate-900 dark:text-white font-medium">{{ $attestation->payroll_id }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6 border-t border-green-200 dark:border-green-900">
                    <button
                        type="submit"
                        class="flex-1 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105"
                    >
                        Update Attestation
                    </button>
                    <a
                        href="{{ route('admin.attestations') }}"
                        class="px-6 py-3 bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-white font-semibold rounded-lg hover:bg-slate-300 dark:hover:bg-slate-600 transition"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.base>
