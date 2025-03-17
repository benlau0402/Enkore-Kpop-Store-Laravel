<x-header />
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
<div style="height: 80vh; display: flex; justify-content: center; align-items: center; ">

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Validation Errors -->
    <x-auth-validation-errors class="mb-4" :errors="$errors" />

    <form method="POST" action="{{ route('password.email') }}" style="background-color: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px;">
        @csrf

        <div>
            <h2 style="text-align: center;">Reset Password</h2>
        </div>

        <!-- Email Address -->
        <div>
            <x-label for="email" :value="__('Email')" />

            <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
        </div>

        <div class="flex items-center justify-end mt-4 font">
            <x-button>
                {{ __('Reset Password') }}
            </x-button>
        </div>
    </form>
</div>
<x-footer />