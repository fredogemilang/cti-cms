@extends('layouts.auth')

@section('title', 'Reset Password — ' . setting('site_name', config('app.name')))
@section('auth_icon', 'key')
@section('auth_heading', 'Reset Password')
@section('auth_subheading', 'Create a new password for your account.')

@section('content')
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5" autocomplete="off">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label class="block text-xs font-bold text-[#6F767E] uppercase tracking-wider mb-2" for="email">
                Email Address
            </label>
            <input
                class="input-field @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $email) }}"
                placeholder="name@company.com"
                required
                autofocus
            >
        </div>

        <div>
            <label class="block text-xs font-bold text-[#6F767E] uppercase tracking-wider mb-2" for="password">
                New Password
            </label>
            <div class="relative">
                <input
                    type="password"
                    class="input-field pr-12 @error('password') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    autocomplete="new-password"
                    required
                >
                <button
                    type="button"
                    id="togglePasswordBtn"
                    data-password-toggle="password"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-[#6F767E] hover:text-[#111827] dark:hover:text-white transition-colors focus:outline-none"
                    aria-label="Toggle password visibility"
                >
                    <span class="material-symbols-outlined text-xl">visibility</span>
                </button>
            </div>
            <p class="mt-2 text-xs text-[#6F767E]">Minimum 8 characters with letters and numbers.</p>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#6F767E] uppercase tracking-wider mb-2" for="password_confirmation">
                Confirm Password
            </label>
            <div class="relative">
                <input
                    type="password"
                    class="input-field pr-12"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="••••••••"
                    autocomplete="new-password"
                    required
                >
                <button
                    type="button"
                    id="togglePasswordConfirmBtn"
                    data-password-toggle="password_confirmation"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-[#6F767E] hover:text-[#111827] dark:hover:text-white transition-colors focus:outline-none"
                    aria-label="Toggle confirm password visibility"
                >
                    <span class="material-symbols-outlined text-xl">visibility</span>
                </button>
            </div>
        </div>

        <button
            type="submit"
            class="w-full bg-[#2563EB] hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-[#2563EB]/20 mt-4 active:scale-[0.98]"
        >
            Reset Password
        </button>
    </form>
@endsection

@section('footer')
    <p class="mt-8 text-center text-sm text-[#6F767E] font-medium">
        Remember your password?
        <a class="text-[#111827] dark:text-white hover:underline font-bold" href="{{ route('login') }}">Back to Sign In</a>
    </p>
@endsection
