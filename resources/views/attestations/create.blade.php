<x-layouts.base :title="'Attestation Form - ' . $department->name">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-4">
                <span class="text-4xl">{{ $department->emoji ?? '📋' }}</span>
                <div>
                    <h1 class="text-3xl font-bold text-green-900 dark:text-green-300">{{ $department->name }} Safety Attestation</h1>
                    <p class="text-slate-600 dark:text-slate-400">Complete your personal information and accept the attestation. Year: {{ date('Y') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 p-8 shadow-lg">
            <form method="POST" action="{{ route('attestations.store', $department->slug) }}" class="space-y-6">
                @csrf

                <!-- Personal Information Section -->
                <div class="border-b-2 border-green-200 dark:border-green-900 pb-6">
                    <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">👤 Personal Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Full Name -->
                        <div>
                            <label for="full_name" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="full_name" 
                                name="full_name" 
                                required
                                value="{{ old('full_name') }}"
                                class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Enter your full name"
                            >
                            @error('full_name')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Payroll ID -->
                        <div>
                            <label for="payroll_id" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                                Payroll ID <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="payroll_id" 
                                name="payroll_id" 
                                required
                                value="{{ old('payroll_id') }}"
                                class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Enter your payroll ID"
                            >
                            @error('payroll_id')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label for="phone_no" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                                Phone Number <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="tel" 
                                id="phone_no" 
                                name="phone_no" 
                                required
                                value="{{ old('phone_no') }}"
                                class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Enter your phone number"
                            >
                            @error('phone_no')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Attestation Section (Read-Only) -->
                <div class="border-b-2 border-green-200 dark:border-green-900 pb-6">
                    <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">⚠️ Safety Attestation</h2>
                    
                    <div class="space-y-6">
                        @if ($template)
                            <!-- Hazards & Risks Table (Read-Only) -->
                            <div>
                                <h3 class="font-semibold text-slate-900 dark:text-white mb-4">Departmental Hazards & Risks Register</h3>
                                @if (is_array($template->hazards_risks) && count($template->hazards_risks) > 0)
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="border-b-2 border-green-200 dark:border-green-900 bg-green-50 dark:bg-green-900/20">
                                                <th class="px-4 py-3 text-left font-semibold text-green-900 dark:text-green-300">Nature of Hazards</th>
                                                <th class="px-4 py-3 text-left font-semibold text-green-900 dark:text-green-300">Hazards Source</th>
                                                <th class="px-4 py-3 text-left font-semibold text-green-900 dark:text-green-300">Risk Level</th>
                                                <th class="px-4 py-3 text-left font-semibold text-green-900 dark:text-green-300">Risk Control</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($template->hazards_risks as $hazard)
                                                <tr class="border-b border-slate-200 dark:border-slate-700">
                                                    <td class="px-4 py-3 text-slate-900 dark:text-white font-medium">{{ $hazard['nature'] ?? '' }}</td>
                                                    <td class="px-4 py-3 text-slate-700 dark:text-slate-300">{{ $hazard['source'] ?? '' }}</td>
                                                    <td class="px-4 py-3">
                                                        @php $riskLevel = $hazard['risk_level'] ?? 'Low'; @endphp
                                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                            @if ($riskLevel === 'High')
                                                                bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300
                                                            @elseif ($riskLevel === 'Medium')
                                                                bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300
                                                            @else
                                                                bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300
                                                            @endif
                                                        ">
                                                            {{ $riskLevel }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-3 text-slate-700 dark:text-slate-300">{{ $hazard['control'] ?? '' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @else
                                <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                                    <p class="text-amber-700 dark:text-amber-300 text-sm">
                                        <strong>ℹ️ Note:</strong> No specific hazards have been registered for this department yet. Please read the attestation statement below carefully before proceeding.
                                    </p>
                                </div>
                                @endif
                            </div>

                            <!-- Attestation Statement (Read-Only) -->
                            <div>
                                <h3 class="font-semibold text-slate-900 dark:text-white mb-3">Employee Safety Attestation</h3>
                                <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 dark:border-blue-400 rounded">
                                    <p class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $template->attestation_statement }}</p>
                                </div>
                            </div>

                            <!-- Acceptance Checkbox -->
                            <div class="p-4 bg-green-50 dark:bg-green-900/20 border-2 border-green-200 dark:border-green-900 rounded-lg">
                                <label class="flex items-start gap-3 cursor-pointer">
                                    <input 
                                        type="checkbox" 
                                        id="accept_attestation" 
                                        name="accept_attestation" 
                                        required
                                        class="mt-1 w-5 h-5 rounded border-green-300 dark:border-green-700 text-green-600 focus:ring-green-500"
                                    >
                                    <span class="text-slate-900 dark:text-white">
                                        <span class="font-semibold">I acknowledge and accept the above</span>
                                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">I understand the hazards/risks associated with my job and will comply with all safety requirements, including the use of appropriate Personal Protective Equipment (PPE).</p>
                                    </span>
                                </label>
                                @error('accept_attestation')
                                    <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Employee Signature -->
                            <div>
                                <label for="employee_signature" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                                    Your Signature <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="employee_signature" 
                                    name="employee_signature" 
                                    required
                                    value="{{ old('employee_signature') }}"
                                    placeholder="Type your full name as signature"
                                    class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500"
                                >
                                @error('employee_signature')
                                    <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Signed Date -->
                            <div>
                                <label for="employee_signed_date" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                                    Date of Acceptance <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="date" 
                                    id="employee_signed_date" 
                                    name="employee_signed_date" 
                                    required
                                    value="{{ old('employee_signed_date', date('Y-m-d')) }}"
                                    class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500"
                                >
                                @error('employee_signed_date')
                                    <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @else
                            <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 border-l-4 border-yellow-500 dark:border-yellow-400 rounded">
                                <p class="text-yellow-800 dark:text-yellow-200">
                                    <span class="font-semibold">⚠️ No Attestation Template Available</span>
                                    <p class="text-sm mt-1">The admin has not yet uploaded the attestation template for this department. Please try again later.</p>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Department (Hidden) -->
                <input type="hidden" name="department_id" value="{{ $department->id }}">
                <input type="hidden" name="year" value="{{ date('Y') }}">

                <!-- Submit Button -->
                <div class="flex gap-4 pt-6 border-t border-green-200 dark:border-green-900">
                    <button 
                        type="submit"
                        {{ !$template ? 'disabled' : '' }}
                        class="flex-1 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Submit Attestation
                    </button>
                    <a 
                        href="{{ route('attestations.index') }}"
                        class="px-6 py-3 bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-white font-semibold rounded-lg hover:bg-slate-300 dark:hover:bg-slate-600 transition"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Info Section -->
        <div class="mt-8 p-6 bg-green-50 dark:bg-green-900/20 rounded-2xl border border-green-200 dark:border-green-900">
            <h3 class="font-bold text-green-900 dark:text-green-300 mb-3">✓ Important Information</h3>
            <ul class="text-sm text-green-800 dark:text-green-400 space-y-2">
                <li>• Fill out all required fields marked with <span class="text-red-500">*</span></li>
                <li>• Read the hazards register and attestation statement carefully</li>
                <li>• Check the acceptance checkbox to acknowledge you understand the hazards</li>
                <li>• Your signature (typed name) and date are required</li>
                <li>• Your attestation will be submitted to the {{ $department->name }} department for review</li>
                <li>• Your Head of Department (HOD) will review and sign off on your attestation</li>
                <li>• Keep a copy of this submission for your records</li>
            </ul>
        </div>
    </div>
</x-layouts.base>
