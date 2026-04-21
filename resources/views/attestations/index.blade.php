<x-layouts.base title="Submit Attestation">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-green-900 dark:text-green-300 mb-2">Select Department</h1>
            <p class="text-slate-600 dark:text-slate-400">Choose the department for your attestation form</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($departments as $department)
                <a href="{{ route('attestations.create', $department->slug) }}" class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500 to-emerald-600 opacity-0 group-hover:opacity-5 transition-opacity"></div>
                    <div class="bg-white dark:bg-slate-800 border-2 border-green-200 dark:border-green-900 rounded-2xl p-6 relative z-10 h-full flex flex-col justify-between">
                        <div>
                            <div class="text-5xl mb-4">{{ $department->emoji ?? '📋' }}</div>
                            <h3 class="text-xl font-bold text-green-900 dark:text-green-300 mb-2">
                                {{ $department->name }}
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Submit your {{ $department->name }} attestation form
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-green-200 dark:border-green-900">
                            <button class="w-full px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 group-hover:scale-105">
                                Submit Form →
                            </button>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-12 p-6 bg-blue-50 dark:bg-blue-900/20 rounded-2xl border border-blue-200 dark:border-blue-900">
            <h3 class="font-bold text-blue-900 dark:text-blue-300 mb-2">ℹ️ Information</h3>
            <p class="text-sm text-blue-800 dark:text-blue-400">
                Please select the appropriate department and complete all required fields in the form. All submissions will be reviewed by the admin team.
            </p>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-green-600 hover:text-green-700 font-medium">← Back to Home</a>
        </div>
    </div>
</x-layouts.base>
