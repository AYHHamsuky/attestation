<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-green-900 dark:text-green-300 mb-2">Employee Safety Attestation</h1>
        <p class="text-slate-600 dark:text-slate-400">Complete your personal information and accept the attestation. Year: {{ date('Y') }}</p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 p-8 shadow-lg">
        <form wire:submit="submit" class="space-y-6">
            <!-- Department Selection -->
            <div class="border-b-2 border-green-200 dark:border-green-900 pb-6">
                <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">🏢 Select Department</h2>
                
                <div>
                    <label for="department" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                        Department <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="department" 
                        wire:model.live="selectedDepartmentId"
                        class="w-full px-4 py-3 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="">-- Select your department --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->emoji ?? '📋' }} {{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('selectedDepartmentId')
                        <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @if ($selectedDepartmentId)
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
                                wire:model="full_name"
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
                                wire:model="payroll_id"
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
                                wire:model="phone_no"
                                class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Enter your phone number"
                            >
                            @error('phone_no')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Hazards & Risks Section -->
                <div class="border-b-2 border-green-200 dark:border-green-900 pb-6">
                    <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">⚠️ Departmental Hazards & Risks Register</h2>
                    
                    @if ($template && count($hazards) > 0)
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
                                    @foreach ($hazards as $hazard)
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

                        <!-- Mandatory Note -->
                        @if($template->mandatory_note)
                        <div class="mt-4 bg-amber-50 dark:bg-amber-900/20 border-2 border-amber-300 dark:border-amber-700 rounded-lg p-4">
                            <div class="flex items-center gap-3">
                                <span class="text-xl">⚠️</span>
                                <p class="text-amber-900 dark:text-amber-200 font-bold">{{ $template->mandatory_note }}</p>
                            </div>
                        </div>
                        @endif
                    @else
                        <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                            <p class="text-amber-700 dark:text-amber-300 text-sm">
                                <strong>ℹ️ Note:</strong> No specific hazards have been registered for this department yet. Please read the attestation statement below carefully before proceeding.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Attestation Statement -->
                @if ($template)
                    <div class="border-b-2 border-green-200 dark:border-green-900 pb-6">
                        <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">📜 Employee Safety Attestation</h2>
                        <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 dark:border-blue-400 rounded">
                            <p class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $template->attestation_statement }}</p>
                        </div>
                    </div>
                @endif

                <!-- Acceptance & Signature Section -->
                <div class="space-y-6">
                    <h2 class="text-lg font-bold text-green-900 dark:text-green-300">✍️ Acceptance & Signature</h2>

                    <!-- Checkbox to Accept -->
                    <div class="flex items-start gap-3 p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                        <input 
                            type="checkbox" 
                            id="accept_attestation" 
                            wire:model="accept_attestation"
                            class="mt-1 w-5 h-5 text-green-600 border-green-300 rounded focus:ring-green-500"
                        >
                        <label for="accept_attestation" class="text-slate-700 dark:text-slate-300">
                            I have read, understood, and accept all the hazards, risks, and safety measures outlined above. I commit to following all safety protocols and procedures in my workplace.
                        </label>
                    </div>
                    @error('accept_attestation')
                        <p class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</p>
                    @enderror

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Electronic Signature -->
                        <div>
                            <label for="employee_signature" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                                Electronic Signature (Type Full Name) <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="employee_signature" 
                                wire:model="employee_signature"
                                class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 font-cursive italic"
                                placeholder="Type your full name as signature"
                            >
                            @error('employee_signature')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date -->
                        <div>
                            <label for="employee_signed_date" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                                Date <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="date" 
                                id="employee_signed_date" 
                                wire:model="employee_signed_date"
                                class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500"
                            >
                            @error('employee_signed_date')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6">
                    <button 
                        type="submit"
                        class="w-full px-6 py-4 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold text-lg rounded-xl shadow-lg hover:shadow-xl transition-all duration-200"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-50 cursor-not-allowed"
                    >
                        <span wire:loading.remove>Submit Attestation</span>
                        <span wire:loading>Submitting...</span>
                    </button>
                </div>
            @else
                <!-- Prompt to select department -->
                <div class="p-8 text-center bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <div class="text-6xl mb-4">👆</div>
                    <h3 class="text-xl font-semibold text-slate-700 dark:text-slate-300 mb-2">Select a Department</h3>
                    <p class="text-slate-500 dark:text-slate-400">Please select your department above to view the hazards register and complete your attestation.</p>
                </div>
            @endif
        </form>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('home') }}" class="text-green-600 hover:text-green-700 font-medium">← Back to Home</a>
    </div>
</div>
