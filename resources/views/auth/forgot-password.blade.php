@extends('layouts.auth')

@section('title', 'Forgot Password — ' . setting('site_name', config('app.name')))
@section('auth_icon', 'lock_reset')
@section('auth_heading', 'Forgot Password')
@section('auth_subheading', 'Enter your email address and we will send you a reset link.')

@section('content')
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-bold text-[#6F767E] uppercase tracking-wider mb-2" for="email">
                Email Address
            </label>
            <input
                class="input-field @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="name@company.com"
                required
                autofocus
            >
        </div>

        <button
            type="submit"
            class="w-full bg-[#2563EB] hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-[#2563EB]/20 mt-4 active:scale-[0.98]"
        >
            Send Reset Link
        </button>
    </form>
@endsection

@section('footer')
    <p class="mt-8 text-center text-sm text-[#6F767E] font-medium">
        Remember your password?
        <a class="text-[#111827] dark:text-white hover:underline font-bold" href="{{ route('login') }}">Back to Sign In</a>
    </p>
@endsection
