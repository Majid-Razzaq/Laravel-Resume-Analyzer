@extends('layouts.app')
@section('title', 'Login')

@section('content')

    <div class="min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="col-md-5">
            <div class="auth-wrapper">
                <div class="card auth-card shadow-lg">

                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: #111111; color:white;">

                        <!-- Header -->
                        <div class="text-center py-4" style="background: linear-gradient(to right, #000000, #1a1a1a);">

                            <h2 class="fw-bold mb-1">Welcome Back</h2>
                            <p class="text-secondary mb-0">
                                Login to continue
                            </p>

                        </div>

                        <!-- Body -->
                        <div class="card-body p-5">
                            @include('includes.alerts')
                            <form method="POST" action="/login">
                                @csrf

                                <!-- Email -->
                                <div class="mb-4">
                                    <label class="form-label text-light">Email</label>

                                    <input type="email" name="email"
                                        class="form-control bg-dark border-secondary text-white py-3 @error('email') is-invalid @enderror"
                                        placeholder="Enter your email">
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="mb-4">
                                    <label class="form-label text-light">Password</label>

                                    <div class="password-wrapper">

                                        <input type="password" name="password" id="password"
                                            class="form-control bg-dark border-secondary text-white py-3 pe-5 @error('password') is-invalid @enderror"
                                            placeholder="Enter your password" minlength="8" maxlength="8">

                                        <i class="fa fa-eye toggle-password" data-target="password"></i>
                                    </div>

                                    @error('password')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Button -->
                                <button type="submit" class="btn btn-light w-100 py-3 fw-semibold rounded-3">

                                    Login
                                </button>

                            </form>

                        </div>

                        <!-- Footer -->
                        <div class="text-center pb-4">

                            <a href="/register" class="text-decoration-none text-secondary">

                                Don't have an account?
                                <span class="text-white fw-semibold">
                                    Register
                                </span>

                            </a>

                        </div>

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

        });
    </script>
@endsection
