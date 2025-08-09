<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="keywords" content="" />
    <title>Dashboard | Login Page </title>
    <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/login.css') }}">
    <link href="{{ URL::to('admin/assets/css/app.min.css') }}" rel="stylesheet" />
    <style>

    </style>
</head>

<body>
    <div class="trail">
        <canvas id="world"></canvas>
    </div>
    <div class="main">

        <!-- Sing in  Form -->
        <section class="sign-in">
            <div class="container">
                <div class="main_bg">
                    <div class="site_logo">
                        <center>
                            <img src="{{ asset('logo.png') }}" alt="">
                        </center>
                        <h4>IT Plan BD</h4>
                    </div>
                    <div class="signin-content">
                        <div class="signin-image">
                            <figure><img src="{{ asset('pic.jpg') }}" alt="sing up image"></figure>
                        </div>

                        <div class="signin-form">
                            <!-- Session Status -->
                            <x-auth-session-status class="mb-4" :status="session('status')" />

                            <!-- Validation Errors -->
                            <x-auth-validation-errors class="mb-4" :errors="$errors" />
                            <h2 class="form-title">Login</h2>
                            <form method="POST" action="{{ route('login') }}" class="register-form" id="login-form">
                                @csrf
                                <div class="form-group">
                                    <label for="email">👤</label>
                                    <input type="text" name="email" id="email"
                                        class="@error('email') is-invalid @enderror" value="{{ old('email') }}"
                                        placeholder="Your Email" />
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div> <!-- This closing div was missing -->

                                <div class="form-group">
                                    <label for="password">🔒</label>
                                    <input type="password" class="@error('password') is-invalid @enderror"
                                        name="password" id="password" placeholder="Password" />
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group remember-me-container">
                                    <input type="checkbox" name="remember-me" id="remember-me"
                                        class="remember-me-checkbox" />
                                    <label for="remember-me" class="remember-me-label">Remember me</label>
                                </div>

                                <div class="form-group form-button">
                                    <input type="submit" name="signin" id="signin" class="form-submit"
                                        value="Log in" />
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
    <script src="{{ asset('admin/assets/js/login.js') }}"></script>
</body>

</html>




{{-- <x-guest-layout>
    <x-auth-card>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-label for="email" :value="__('Email')" />

                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-label for="password" :value="__('Password')" />

                <x-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="remember">
                    <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-button class="ml-3">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout> --}}
