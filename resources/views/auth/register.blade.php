@extends('layouts.app')
@section('title', 'Register')

@section('content')

    <div class="min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="col-md-5">

            <div class="auth-wrapper">

                <div class="card auth-card shadow-lg">

                    <!-- Header -->
                    <div class="auth-header">
                        <h2>Create Account</h2>
                        <p>Register to continue</p>
                    </div>

                    <!-- Body -->
                    <div class="card-body p-5">

                        <form method="POST" action="/register" id="registerForm">
                            @csrf

                            <!-- Name -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Name
                                </label>

                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Enter your name">
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Email
                                </label>

                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter your email">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <div class="password-wrapper">

                                    <input type="password" name="password" id="password"
                                        class="form-control pe-5 @error('password') is-invalid @enderror"
                                        placeholder="Enter your password" minlength="8" maxlength="8">

                                    <i class="fa fa-eye toggle-password" data-target="password"></i>
                                </div>

                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label class="form-label">Confirm Password</label>

                                <div class="password-wrapper">

                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="form-control pe-5 @error('password_confirmation') is-invalid @enderror"
                                        placeholder="Confirm your password" minlength="8" maxlength="8">

                                    <i class="fa fa-eye toggle-password" data-target="password_confirmation"></i>
                                </div>

                                @error('password_confirmation')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Button -->
                            <button id="registerBtn" type="submit" class="auth-btn w-100">
                                Register
                            </button>

                        </form>

                    </div>

                    <!-- Footer -->
                    <div class="text-center pb-4">

                        <a href="/login" class="auth-link">

                            Already have an account?
                            <span class="text-white fw-semibold">
                                Login
                            </span>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // Toggle password visibility
            document.querySelectorAll(".toggle-password").forEach(function(icon) {
                icon.addEventListener("click", function() {

                    const targetId = this.getAttribute("data-target");
                    const input = document.getElementById(targetId);

                    if (input.type === "password") {
                        input.type = "text";
                        this.classList.remove("fa-eye");
                        this.classList.add("fa-eye-slash");
                    } else {
                        input.type = "password";
                        this.classList.remove("fa-eye-slash");
                        this.classList.add("fa-eye");
                    }

                });
            });

            // Disable submit button
            const form = document.getElementById("registerForm");
            const btn = document.getElementById("registerBtn");

            form.addEventListener("submit", function() {
                btn.disabled = true;
                btn.innerText = "Registering...";
            });

        });
    </script>
@endsection
