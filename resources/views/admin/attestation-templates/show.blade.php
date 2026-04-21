<x-layouts.base title="View Template - {{ $template->department->name }}">
    <div class="space-y-8">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.attestation-templates.index') }}" class="text-green-600 dark:text-green-400 hover:underline text-sm mb-2 inline-block">&larr; Back to Templates</a>
                <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2 flex items-center gap-3">
                    <span>{{ $template->department->emoji ?? '📋' }}</span>
                    {{ $template->department->name }} - {{ $template->year }}
                </h1>
                <p class="text-slate-600 dark:text-slate-400">
                    Uploaded by {{ $template->uploadedBy?->name ?? 'System' }} on {{ $template->created_at->format('M d, Y \a\t h:i A') }}
                </p>
            </div>
            <a 
                href="{{ route('admin.attestation-templates.edit', $template) }}"
                class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105"
            >
                Edit Template
            </a>
        </div>

        <!-- Attestation Statement -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 overflow-hidden shadow-lg">
            <div class="px-6 py-4 bg-green-50 dark:bg-green-900/20 border-b-2 border-green-200 dark:border-green-900">
                <h2 class="text-xl font-bold text-green-900 dark:text-green-300">Attestation Statement</h2>
            </div>
            <div class="p-6">
                <p class="text-slate-700 dark:text-slate-300 leading-relaxed">{{ $template->attestation_statement }}</p>
            </div>
        </div>

        <!-- Hazards & Risks Table -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 overflow-hidden shadow-lg">
            <div class="px-6 py-4 bg-green-50 dark:bg-green-900/20 border-b-2 border-green-200 dark:border-green-900">
                <h2 class="text-xl font-bold text-green-900 dark:text-green-300">Hazards & Risks Register</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">{{ count($template->hazards_risks ?? []) }} hazards identified</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-green-200 dark:border-green-900 bg-slate-50 dark:bg-slate-700/50">
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">#</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Nature of Hazard</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Source</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Risk Level</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-green-900 dark:text-green-300">Control Measures</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($template->hazards_risks ?? [] as $index => $hazard)
                            <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-green-50 dark:hover:bg-green-900/10 transition">
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-400 font-medium">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-900 dark:text-white">{{ $hazard['nature'] ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4 text-slate-700 dark:text-slate-300">{{ $hazard['source'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $riskLevel = strtolower($hazard['risk_level'] ?? 'low');
                                        $badgeClass = match($riskLevel) {
                                            'high' => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 border-l-4 border-red-500',
                                            'medium' => 'bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-300 border-l-4 border-orange-500',
                                            default => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 border-l-4 border-green-500',
                                        };
                                    @endphp
                                    <span class="inline-block px-3 py-1 rounded text-sm font-bold uppercase {{ $badgeClass }}">
                                        {{ $hazard['risk_level'] ?? 'Low' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $controls = $hazard['control'] ?? 'N/A';
                                        $controlList = is_string($controls) ? preg_split('/[\n\r]+/', $controls) : [$controls];
                                    @endphp
                                    <ul class="list-none space-y-1">
                                        @foreach ($controlList as $control)
                                            @if(trim($control))
                                                <li class="flex items-start gap-2 text-slate-700 dark:text-slate-300 text-sm">
                                                    <span class="text-green-600 dark:text-green-400 font-bold">✓</span>
                                                    <span>{{ trim($control) }}</span>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-600 dark:text-slate-400">
                                    No hazards defined for this template
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mandatory Note - Below Hazards Table -->
            @if($template->mandatory_note)
            <div class="mx-6 mb-6 bg-amber-50 dark:bg-amber-900/20 border-2 border-amber-300 dark:border-amber-700 rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6 text-amber-600 dark:text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <p class="text-amber-900 dark:text-amber-200 font-bold">{{ $template->mandatory_note }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Risk Level Legend -->
        <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl p-6 border border-slate-200 dark:border-slate-700">
            <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wide mb-4">Risk Level Guide</h3>
            <div class="flex flex-wrap gap-6">
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 bg-red-100 border-l-4 border-red-500 rounded-sm"></span>
                    <span class="text-sm text-slate-700 dark:text-slate-300">High Risk</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 bg-orange-100 border-l-4 border-orange-500 rounded-sm"></span>
                    <span class="text-sm text-slate-700 dark:text-slate-300">Medium Risk</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 bg-green-100 border-l-4 border-green-500 rounded-sm"></span>
                    <span class="text-sm text-slate-700 dark:text-slate-300">Low Risk</span>
                </div>
            </div>
        </div>
    </div>
</x-layouts.base>
