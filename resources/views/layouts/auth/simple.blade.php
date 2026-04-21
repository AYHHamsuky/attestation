<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'Login' }} | Kaduna Electric</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #024925 0%, #065f46 50%, #047857 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .auth-container {
                background: rgba(255, 255, 255, 0.98);
                border-radius: 24px;
                box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25), 0 10px 20px rgba(0, 0, 0, 0.15);
                overflow: hidden;
                max-width: 1000px;
                width: 100%;
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            /* Left Side - Illustration */
            .illustration-side {
                background: linear-gradient(135deg, #024925 0%, #059669 50%, #10b981 100%);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 50px 40px;
                min-height: 600px;
                position: relative;
                overflow: hidden;
            }

            .illustration-side::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
                animation: pulse 4s ease-in-out infinite;
            }

            @keyframes pulse {
                0%, 100% { transform: scale(1); opacity: 0.5; }
                50% { transform: scale(1.1); opacity: 0.3; }
            }

            .illustration-content {
                position: relative;
                z-index: 1;
                text-align: center;
                color: white;
            }
            .illustration-logo {
                width: min(260px, 100%);
                height: auto;
                margin: 0 auto 30px;
                animation: float 3s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-15px); }
            }

            .illustration-content h2 {
                font-size: 28px;
                font-weight: 700;
                margin-bottom: 15px;
                text-shadow: 0 2px 10px rgba(0,0,0,0.2);
            }

            .illustration-content p {
                font-size: 16px;
                opacity: 0.9;
                max-width: 280px;
                line-height: 1.6;
            }

            .illustration-features {
                margin-top: 40px;
                display: flex;
                flex-direction: column;
                gap: 15px;
            }

            .feature-item {
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 14px;
                opacity: 0.9;
            }

            .feature-item span:first-child {
                font-size: 20px;
            }

            /* Right Side - Form */
            .form-side {
                padding: 60px 50px;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            /* Responsive Design */
            @media (max-width: 900px) {
                .auth-container {
                    grid-template-columns: 1fr;
                    max-width: 480px;
                }

                .illustration-side {
                    display: none;
                }

                .form-side {
                    padding: 40px 30px;
                }
            }

            @media (max-width: 480px) {
                body {
                    padding: 15px;
                }

                .auth-container {
                    border-radius: 16px;
                }

                .form-side {
                    padding: 30px 20px;
                }
            }

            /* Loading State */
            .spinner {
                display: inline-block;
                width: 18px;
                height: 18px;
                border: 2px solid rgba(255, 255, 255, 0.3);
                border-top-color: white;
                border-radius: 50%;
                animation: spin 0.8s linear infinite;
                margin-right: 8px;
            }

            @keyframes spin {
                to { transform: rotate(360deg); }
            }
        </style>
    </head>
    <body>
        <div class="auth-container">
            <!-- Left Side - Illustration -->
            <div class="illustration-side">
                <div class="illustration-content">
                    <img src="{{ asset('images/kaduna-electric-logo.png') }}" alt="Kaduna Electric logo" class="illustration-logo">
                    <h2>Kaduna Electric</h2>
                    <p>Attestation Management System for Safety Compliance</p>

                    <div class="illustration-features">
                        <div class="feature-item">
                            <span>Secure Authentication</span>
                        </div>
                        <div class="feature-item">
                            <span>Easy Attestation Submission</span>
                        </div>
                        <div class="feature-item">
                            <span>Data Protection</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="form-side">
                {{ $slot }}
            </div>
        </div>

        @fluxScripts

        <script>
            // Handle form submission loading state
            document.addEventListener('DOMContentLoaded', function() {
                const forms = document.querySelectorAll('form');
                forms.forEach(form => {
                    form.addEventListener('submit', function() {
                        const btn = form.querySelector('button[type="submit"]');
                        if (btn && !btn.disabled) {
                            btn.disabled = true;
                            const originalContent = btn.innerHTML;
                            btn.innerHTML = '<span class="spinner"></span> Please wait...';
                            // Re-enable after 10 seconds in case of error
                            setTimeout(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalContent;
                            }, 10000);
                        }
                    });
                });
            });
        </script>
    </body>
</html>


