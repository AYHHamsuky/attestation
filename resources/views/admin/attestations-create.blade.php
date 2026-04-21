<x-layouts.base title="Upload Attestation - Admin">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">
                Upload Attestation 📋
            </h1>
            <p class="text-slate-600 dark:text-slate-400">
                Upload attestation document or paste content for a specific department
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 border-green-200 dark:border-green-900 p-8 shadow-lg">
            <form method="POST" action="{{ route('admin.attestations.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Department Selection -->
                <div>
                    <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">🏢 Select Department</h2>

                    <label for="department_id" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                        Department <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="department_id"
                        name="department_id"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="">-- Select a department --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->emoji ?? '📋' }} {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Attestation Upload Section -->
                <div class="border-t-2 border-green-200 dark:border-green-900 pt-6">
                    <h2 class="text-lg font-bold text-green-900 dark:text-green-300 mb-4">📄 Attestation Document</h2>

                    <div class="space-y-6">
                        <!-- File Upload -->
                        <div>
                            <label for="attestation_file" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                                Upload File (PDF, DOC, DOCX)
                            </label>
                            <div class="border-2 border-dashed border-green-300 dark:border-green-700 rounded-lg p-6 text-center hover:bg-green-50 dark:hover:bg-green-900/10 transition">
                                <input
                                    type="file"
                                    id="attestation_file"
                                    name="attestation_file"
                                    accept=".pdf,.doc,.docx"
                                    class="hidden"
                                    onchange="updateFileName(this)"
                                >
                                <label for="attestation_file" class="cursor-pointer">
                                    <div class="text-4xl mb-2">📁</div>
                                    <p class="text-slate-600 dark:text-slate-400 font-medium">
                                        Click to upload or drag and drop
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-500 mt-1">
                                        PDF, DOC, or DOCX (Max 10MB)
                                    </p>
                                </label>
                            </div>
                            <p id="file-name" class="text-sm text-green-600 dark:text-green-400 mt-2 font-semibold"></p>
                            @error('attestation_file')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- OR Divider -->
                        <div class="flex items-center gap-4">
                            <div class="flex-1 h-px bg-slate-300 dark:bg-slate-600"></div>
                            <span class="text-slate-600 dark:text-slate-400 font-semibold">OR</span>
                            <div class="flex-1 h-px bg-slate-300 dark:bg-slate-600"></div>
                        </div>

                        <!-- Paste Content -->
                        <div>
                            <label for="attestation_content" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                                Paste Attestation Content
                            </label>
                            <textarea
                                id="attestation_content"
                                name="attestation_content"
                                rows="8"
                                placeholder="Paste the attestation content here... (minimum 10 characters)"
                                class="w-full px-4 py-3 rounded-lg border border-green-300 dark:border-green-700 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500"
                            >{{ old('attestation_content') }}</textarea>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                Character count: <span id="char-count">0</span>
                            </p>
                            @error('attestation_content')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- General Error -->
                        @error('attestation')
                            <p class="text-red-600 dark:text-red-400 text-sm bg-red-50 dark:bg-red-900/20 p-3 rounded">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex gap-4 pt-6 border-t border-green-200 dark:border-green-900">
                    <button
                        type="submit"
                        class="flex-1 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105"
                    >
                        Upload Attestation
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

    <script>
        function updateFileName(input) {
            const fileName = input.files[0]?.name || '';
            document.getElementById('file-name').textContent = fileName
                ? `✓ File selected: ${fileName}`
                : '';
        }

        const contentArea = document.getElementById('attestation_content');
        const charCount = document.getElementById('char-count');

        contentArea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Initial count
        charCount.textContent = contentArea.value.length;

        // Form submission validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('attestation_file');
            const contentInput = document.getElementById('attestation_content');
            
            const hasFile = fileInput.files && fileInput.files.length > 0;
            const hasContent = contentInput.value.trim().length >= 10;
            
            if (!hasFile && !hasContent) {
                e.preventDefault();
                alert('Please upload a file or paste at least 10 characters of content.');
            }
        });
    </script>
</x-layouts.base>
