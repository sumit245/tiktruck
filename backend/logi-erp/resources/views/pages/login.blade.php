@extends('layouts.auth')

@section('title', 'Tik Truck Logistics| ERP Login')

@section('content')
    <main class="tt-auth" role="main">
        <section class="tt-auth__brand-panel" aria-label="Platform introduction">
            <p class="tt-auth__eyebrow">Tik Truck</p>
            <h1>Manage your logistics with ease</h1>
            <p class="tt-auth__copy">
                Sign in to your account to manage your logistics with ease.
            </p>

            <ul class="tt-auth__highlights" aria-label="Key capabilities">
                <li><i class="fi fi-ts-map-location-track"></i>
                    Live route and dispatch visibility</li>
                <li> <i class="fi fi-ts-truck-box"></i>
                    Order and shipment management</li>
                <li><i class="fi fi-ts-analytics-magnifying-glass"></i>
                    Real-time operations analytics</li>
            </ul>
        </section>

        <section class="tt-auth__card-wrap" aria-label="Login form">
            <div class="tt-auth__card">
                <h2>Sign in</h2>
                <p class="tt-auth__card-copy">Use your TikTruck Admin credentials.</p>

                <form class="tt-auth__form" id="tt-login-form" method="GET" action="{{ url('/dashboard') }}" novalidate>
                    <x-forms.field label="Email" for="login_email" hint="Use your registered work email address only.">
                        <x-forms.input id="login_email" name="email" type="email" placeholder="driver@tiktruck.com" required
                            aria-describedby="login_email-error" />
                        <p class="tt-auth__field-error" id="login_email-error" role="alert" aria-live="polite"></p>
                    </x-forms.field>

                    <x-forms.field label="Password" for="login_password">
                        <div class="tt-auth__password-field">
                            <x-forms.input id="login_password" name="password" type="password"
                                placeholder="Enter your password" required aria-describedby="login_password-error" />
                            <button class="tt-auth__password-toggle" type="button" data-password-toggle
                                data-target="login_password" data-icon-show="fi fi-ts-eye"
                                data-icon-hide="fi fi-ts-eye-crossed" aria-label="Show password">
                                <i class="fi fi-ts-eye-crossed"></i>
                            </button>
                        </div>
                        <p class="tt-auth__field-error" id="login_password-error" role="alert" aria-live="polite"></p>
                    </x-forms.field>

                    <div class="tt-auth__meta-row">
                        <label class="tt-auth__remember">
                            <input type="checkbox" name="remember" value="1">
                            <span>Remember this device</span>
                        </label>
                        <a href="#" aria-label="Recover your password">Forgot password?</a>
                    </div>

                    <button class="ui-icon-btn ui-icon-btn--primary ui-icon-btn--block ui-icon-btn--md" type="submit">
                        <span class="ui-icon-btn__inner">
                            <span class="ui-icon-btn__label">Sign in to dashboard</span>
                        </span>
                    </button>
                </form>

                <p class="tt-auth__help">
                    Need access? <a href="#">Contact operations admin</a>
                </p>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('tt-login-form');
            const emailInput = document.getElementById('login_email');
            const passwordInput = document.getElementById('login_password');
            const emailError = document.getElementById('login_email-error');
            const passwordError = document.getElementById('login_password-error');

            function setError(input, errorNode, message) {
                errorNode.textContent = message;
                input.classList.add('tt-auth__input-error');
            }

            function clearError(input, errorNode) {
                errorNode.textContent = '';
                input.classList.remove('tt-auth__input-error');
            }

            form.addEventListener('submit', function (event) {
                let hasError = false;
                const emailValue = emailInput.value.trim();
                const passwordValue = passwordInput.value;
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                clearError(emailInput, emailError);
                clearError(passwordInput, passwordError);

                if (!emailValue) {
                    setError(emailInput, emailError, 'Email is required.');
                    hasError = true;
                } else if (!emailPattern.test(emailValue)) {
                    setError(emailInput, emailError, 'Please enter a valid work email address.');
                    hasError = true;
                }

                if (!passwordValue) {
                    setError(passwordInput, passwordError, 'Password is required.');
                    hasError = true;
                }

                if (hasError) {
                    event.preventDefault();
                }
            });

            emailInput.addEventListener('input', function () {
                clearError(emailInput, emailError);
            });

            passwordInput.addEventListener('input', function () {
                clearError(passwordInput, passwordError);
            });

            document.addEventListener('click', function (event) {
                const toggle = event.target.closest('[data-password-toggle]');
                if (!toggle) return;

                const targetId = toggle.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (!input) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                toggle.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');

                const icon = toggle.querySelector('i');
                if (icon) {
                    const showIconClass = toggle.getAttribute('data-icon-show') || 'fi fi-ts-eye';
                    const hideIconClass = toggle.getAttribute('data-icon-hide') || 'fi fi-ts-eye-crossed';
                    icon.className = isPassword ? showIconClass : hideIconClass;
                }
            });
        });
    </script>
@endsection