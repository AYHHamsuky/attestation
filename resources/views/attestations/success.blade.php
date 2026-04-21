<x-layouts.base title="Attestation Submitted Successfully">
    <div class="max-w-2xl mx-auto">
        <!-- Success Message -->
        <div class="bg-gradient-to-br from-emerald-50 to-green-50 dark:from-emerald-900/20 dark:to-green-900/20 border-2 border-emerald-300 dark:border-emerald-700 rounded-2xl p-12 text-center shadow-lg">
            <div class="text-6xl mb-6">✓</div>
            <h1 class="text-4xl font-bold text-emerald-900 dark:text-emerald-300 mb-4">
                Submission Successful!
            </h1>
            <p class="text-lg text-slate-700 dark:text-slate-300 mb-8">
                Your attestation form has been submitted successfully. You will receive a confirmation email shortly.
            </p>

            <!-- Next Steps -->
            <div class="bg-white dark:bg-slate-800 rounded-xl p-6 mb-8 text-left border border-green-200 dark:border-green-900">
                <h3 class="font-bold text-green-900 dark:text-green-300 mb-4">📋 What happens next?</h3>
                <ol class="space-y-3 text-slate-700 dark:text-slate-300">
                    <li class="flex gap-3">
                        <span class="font-bold text-green-600 flex-shrink-0">1.</span>
                        <span>We've received your attestation and sent a confirmation email</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="font-bold text-green-600 flex-shrink-0">2.</span>
                        <span>Our admin team will review your submission within 24-48 hours</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="font-bold text-green-600 flex-shrink-0">3.</span>
                        <span>You'll receive an email notification once your status is updated</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="font-bold text-green-600 flex-shrink-0">4.</span>
                        <span>Check back here anytime to view your submission status</span>
                    </li>
                </ol>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105">
                    Back to Home
                </a>
                <a href="{{ route('attestations.index') }}" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105">
                    Submit Another Form
                </a>
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-8 p-6 bg-blue-50 dark:bg-blue-900/20 rounded-2xl border border-blue-200 dark:border-blue-900">
            <h3 class="font-bold text-blue-900 dark:text-blue-300 mb-3">ℹ️ Important Information</h3>
            <ul class="text-sm text-blue-800 dark:text-blue-200 space-y-2">
                <li>• Keep your confirmation email for your records</li>
                <li>• Check spam folder if you don't receive the confirmation within a few minutes</li>
                <li>• Contact support if you have any questions about your submission</li>
            </ul>
        </div>
    </div>
</x-layouts.base>
