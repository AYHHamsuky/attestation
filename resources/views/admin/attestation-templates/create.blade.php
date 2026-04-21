<x-layouts.base title="Create Attestation Template">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                Create Attestation Template
            </h1>
            <p class="text-slate-600 dark:text-slate-400">
                Upload hazards and risks register and attestation statement for a department
            </p>
        </div>

        <form method="POST" action="{{ route('admin.attestation-templates.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 p-8 shadow-lg">
                <!-- Department & Year Selection -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 pb-8 border-b-2 border-green-200 dark:border-green-900">
                    <!-- Department -->
                    <div>
                        <label for="department_id" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                            Department <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="department_id" 
                            name="department_id" 
                            required
                            class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                            <option value="">Select a department</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->emoji ?? '📋' }} {{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Year -->
                    <div>
                        <label for="year" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                            Year <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number" 
                            id="year" 
                            name="year" 
                            value="{{ old('year', $currentYear) }}"
                            min="2020"
                            max="2100"
                            required
                            class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                        @error('year')
                            <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Import Options Section -->
                <div class="mb-8 pb-8 border-b-2 border-green-200 dark:border-green-900">
                    <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">📥 Import Hazards & Risks Data</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Choose one of the options below to import your hazards and risks register, or manually add rows.</p>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Option 1: File Upload -->
                        <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-5 border-2 border-dashed border-slate-300 dark:border-slate-600 hover:border-green-400 dark:hover:border-green-500 transition-colors">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-green-100 dark:bg-green-900/50 rounded-lg flex items-center justify-center">
                                    <span class="text-xl">📄</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">Upload Document</h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">PDF, DOC, CSV, XLS files</p>
                                </div>
                            </div>
                            
                            <input 
                                type="file" 
                                id="hazards_file" 
                                name="hazards_file"
                                accept=".pdf,.doc,.docx,.csv,.xls,.xlsx"
                                class="hidden"
                            >
                            <label 
                                for="hazards_file"
                                class="block w-full px-4 py-3 bg-white dark:bg-slate-600 border border-slate-300 dark:border-slate-500 rounded-lg cursor-pointer hover:bg-green-50 dark:hover:bg-green-900/20 transition text-center"
                            >
                                <span class="text-green-600 dark:text-green-400 font-medium">Click to choose file</span>
                            </label>
                            <div id="file-name" class="mt-2 text-sm text-slate-600 dark:text-slate-400 hidden">
                                <span class="font-medium">Selected:</span> <span id="file-name-text"></span>
                            </div>
                            @error('hazards_file')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Option 2: Paste Text -->
                        <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-5 border-2 border-dashed border-slate-300 dark:border-slate-600 hover:border-green-400 dark:hover:border-green-500 transition-colors">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/50 rounded-lg flex items-center justify-center">
                                    <span class="text-xl">📋</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">Paste from Clipboard</h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Copy from Excel/Word and paste</p>
                                </div>
                            </div>
                            
                            <textarea 
                                id="paste_text"
                                name="paste_text"
                                rows="4"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-500 bg-white dark:bg-slate-600 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500 resize-none"
                                placeholder="Paste your hazards data here...&#10;Format: Nature | Source | Risk Level | Control&#10;(Tab or comma separated)"
                            ></textarea>
                            <button 
                                type="button" 
                                id="parse-paste-btn"
                                class="mt-2 w-full px-4 py-2 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-900/50 transition font-medium text-sm"
                            >
                                Parse Pasted Text
                            </button>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-3 bg-amber-50 dark:bg-amber-900/20 rounded-lg border border-amber-200 dark:border-amber-800">
                        <p class="text-xs text-amber-700 dark:text-amber-300">
                            <strong>💡 Tip:</strong> For best results, format your data with 4 columns: Nature of Hazards, Hazards Source, Risk Level (Low/Medium/High), and Risk Control. Use tabs or commas to separate columns.
                        </p>
                    </div>
                </div>

                <!-- Hazards & Risks Table Builder -->
                <div class="mb-8 pb-8 border-b-2 border-green-200 dark:border-green-900">
                    <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">⚠️ Departmental Hazards & Risks Register</h2>
                    
                    <div id="hazards-container" class="space-y-4">
                        <!-- Hazards rows will be added here -->
                    </div>

                    <button 
                        type="button" 
                        id="add-hazard-btn"
                        class="mt-4 px-4 py-2 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-lg hover:bg-green-200 dark:hover:bg-green-900/50 transition font-medium"
                    >
                        + Add Hazard Row
                    </button>

                    @error('hazards_risks')
                        <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    <!-- Hidden input to store JSON -->
                    <input type="hidden" id="hazards_risks" name="hazards_risks" value="{{ old('hazards_risks', '[]') }}">
                </div>

                <!-- Attestation Statement -->
                <div class="mb-8">
                    <label for="attestation_statement" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                        Employee Safety Attestation Statement <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="attestation_statement" 
                        name="attestation_statement" 
                        required
                        rows="6"
                        class="w-full px-4 py-2 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500"
                        placeholder="I understand the hazards/risks associated with my Job and I will use the risks control which include the engineering and operational precautions indicated, including Personal Protective Equipment (PPE), for hazard containment and risk mitigation..."
                    >{{ old('attestation_statement') }}</textarea>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">This statement will be displayed read-only on the attestation form</p>
                    @error('attestation_statement')
                        <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button 
                    type="submit"
                    class="flex-1 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105"
                >
                    Create Template
                </button>
                <a 
                    href="{{ route('admin.attestation-templates.index') }}"
                    class="px-6 py-3 bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-white font-semibold rounded-lg hover:bg-slate-300 dark:hover:bg-slate-600 transition"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        const hazardsContainer = document.getElementById('hazards-container');
        const hazardsInput = document.getElementById('hazards_risks');
        const addBtn = document.getElementById('add-hazard-btn');
        const fileInput = document.getElementById('hazards_file');
        const fileNameDiv = document.getElementById('file-name');
        const fileNameText = document.getElementById('file-name-text');
        const pasteText = document.getElementById('paste_text');
        const parsePasteBtn = document.getElementById('parse-paste-btn');

        // Load existing hazards or create one empty row
        function loadHazards() {
            try {
                const data = JSON.parse(hazardsInput.value || '[]');
                if (data.length === 0) {
                    addHazardRow();
                } else {
                    data.forEach(hazard => addHazardRow(hazard));
                }
            } catch (e) {
                addHazardRow();
            }
        }

        function addHazardRow(hazard = {}) {
            const index = hazardsContainer.children.length;
            const html = `
                <div class="hazard-row grid grid-cols-1 md:grid-cols-5 gap-3 p-4 bg-slate-50 dark:bg-slate-700 rounded-lg border border-slate-200 dark:border-slate-600">
                    <input 
                        type="text" 
                        placeholder="Nature of Hazards" 
                        value="${escapeHtml(hazard.nature || '')}"
                        class="px-3 py-2 rounded border border-slate-300 dark:border-slate-500 bg-white dark:bg-slate-600 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                        data-field="nature"
                    >
                    <input 
                        type="text" 
                        placeholder="Hazards Source" 
                        value="${escapeHtml(hazard.source || '')}"
                        class="px-3 py-2 rounded border border-slate-300 dark:border-slate-500 bg-white dark:bg-slate-600 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                        data-field="source"
                    >
                    <select 
                        class="px-3 py-2 rounded border border-slate-300 dark:border-slate-500 bg-white dark:bg-slate-600 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                        data-field="risk_level"
                    >
                        <option value="" ${!hazard.risk_level ? 'selected' : ''}>Select Risk Level</option>
                        <option value="Low" ${hazard.risk_level === 'Low' ? 'selected' : ''}>Low</option>
                        <option value="Medium" ${hazard.risk_level === 'Medium' ? 'selected' : ''}>Medium</option>
                        <option value="High" ${hazard.risk_level === 'High' ? 'selected' : ''}>High</option>
                    </select>
                    <textarea 
                        placeholder="Risk Control" 
                        class="px-3 py-2 rounded border border-slate-300 dark:border-slate-500 bg-white dark:bg-slate-600 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500 md:col-span-2"
                        data-field="control"
                        rows="1"
                    >${escapeHtml(hazard.control || '')}</textarea>
                    <button 
                        type="button" 
                        onclick="this.closest('.hazard-row').remove(); saveHazards();"
                        class="px-3 py-2 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded hover:bg-red-200 dark:hover:bg-red-900/50 text-sm font-medium md:col-span-5"
                    >
                        Remove
                    </button>
                </div>
            `;
            hazardsContainer.insertAdjacentHTML('beforeend', html);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function saveHazards() {
            const hazards = [];
            document.querySelectorAll('.hazard-row').forEach(row => {
                hazards.push({
                    nature: row.querySelector('[data-field="nature"]').value,
                    source: row.querySelector('[data-field="source"]').value,
                    risk_level: row.querySelector('[data-field="risk_level"]').value,
                    control: row.querySelector('[data-field="control"]').value,
                });
            });
            hazardsInput.value = JSON.stringify(hazards);
        }

        function clearAllHazards() {
            hazardsContainer.innerHTML = '';
        }

        // Parse pasted text
        function parsePastedText(text) {
            if (!text.trim()) {
                alert('Please paste some text first.');
                return;
            }

            const lines = text.trim().split('\n');
            const hazards = [];

            lines.forEach(line => {
                if (!line.trim()) return;
                
                // Try to split by tab first, then comma, then pipe
                let parts;
                if (line.includes('\t')) {
                    parts = line.split('\t');
                } else if (line.includes('|')) {
                    parts = line.split('|');
                } else if (line.includes(',')) {
                    parts = line.split(',');
                } else {
                    // Single column - treat as nature
                    parts = [line.trim()];
                }

                parts = parts.map(p => p.trim());

                // Skip header row if detected
                const firstCol = parts[0].toLowerCase();
                if (firstCol.includes('nature') || firstCol.includes('hazard') || firstCol.includes('s/n') || firstCol === '#') {
                    return;
                }

                // Map to hazard object
                const hazard = {
                    nature: parts[0] || '',
                    source: parts[1] || '',
                    risk_level: parseRiskLevel(parts[2] || ''),
                    control: parts[3] || ''
                };

                // Only add if has some content
                if (hazard.nature || hazard.source || hazard.control) {
                    hazards.push(hazard);
                }
            });

            if (hazards.length === 0) {
                alert('No valid data found. Please check your format.');
                return;
            }

            // Clear existing and add new
            clearAllHazards();
            hazards.forEach(h => addHazardRow(h));
            saveHazards();

            // Clear paste text and show success
            pasteText.value = '';
            alert(`Successfully imported ${hazards.length} hazard row(s).`);
        }

        function parseRiskLevel(text) {
            const lower = text.toLowerCase().trim();
            if (lower.includes('high') || lower === 'h') return 'High';
            if (lower.includes('medium') || lower === 'm' || lower.includes('med')) return 'Medium';
            if (lower.includes('low') || lower === 'l') return 'Low';
            return '';
        }

        // Event Listeners
        addBtn.addEventListener('click', () => {
            addHazardRow();
            saveHazards();
        });

        hazardsContainer.addEventListener('change', saveHazards);
        hazardsContainer.addEventListener('input', saveHazards);

        // File upload display
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                fileNameText.textContent = this.files[0].name;
                fileNameDiv.classList.remove('hidden');
            } else {
                fileNameDiv.classList.add('hidden');
            }
        });

        // Parse paste button
        parsePasteBtn.addEventListener('click', () => {
            parsePastedText(pasteText.value);
        });

        // Load on page load
        loadHazards();

        // Save before form submission
        document.querySelector('form').addEventListener('submit', saveHazards);
    </script>
</x-layouts.base>
