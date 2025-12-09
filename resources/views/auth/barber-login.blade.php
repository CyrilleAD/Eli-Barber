@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 dark:from-indigo-900 dark:via-purple-900 dark:to-pink-900 py-12 px-4 sm:px-6 lg:px-8 animate-gradient">
    <div class="max-w-md w-full space-y-8 animate-fade-in-up">
        <!-- Logo & Title -->
        <div class="text-center">
            <div class="mx-auto h-20 w-20 bg-white/10 backdrop-blur-lg rounded-3xl flex items-center justify-center mb-6 animate-float shadow-2xl">
                <svg class="h-12 w-12 text-white animate-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
                </svg>
            </div>
            <h2 class="text-4xl font-extrabold text-white mb-2 animate-shimmer">
                {{ __('Barber Access') }}
            </h2>
            <p class="text-indigo-100 text-lg">
                {{ __('Enter your secret code to continue') }}
            </p>
        </div>

        <!-- Login Form -->
        <div class="bg-white/10 backdrop-blur-xl rounded-3xl shadow-2xl p-8 border border-white/20 animate-scale-in">
            <form class="space-y-6" action="{{ route('barber.login.submit') }}" method="POST">
                @csrf

                <!-- Secret Code Input -->
                <div>
                    <label for="secret_code" class="block text-sm font-medium text-white mb-2">
                        {{ __('Secret Code') }}
                    </label>
                    <div class="relative">
                        <input
                            id="secret_code"
                            name="secret_code"
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="4"
                            required
                            autofocus
                            class="appearance-none relative block w-full px-6 py-4 border-2 border-white/30 bg-white/5 backdrop-blur-sm placeholder-white/50 text-white text-center text-3xl font-bold tracking-widest rounded-2xl focus:outline-none focus:ring-4 focus:ring-white/50 focus:border-white transition-all duration-300 hover:bg-white/10 @error('secret_code') border-red-300 @enderror"
                            placeholder="••••"
                            x-data="{ code: '' }"
                            x-model="code"
                            @input="if (code.length === 4) $el.form.submit()"
                        >
                        <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-transparent via-white/10 to-transparent animate-shimmer pointer-events-none"></div>
                    </div>

                    <!-- Error Message -->
                    @error('secret_code')
                        <div class="mt-3 flex items-center text-red-200 text-sm bg-red-500/20 backdrop-blur-sm px-4 py-3 rounded-xl border border-red-300/30 animate-shake">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror

                    <!-- Hint -->
                    <p class="mt-3 text-center text-sm text-indigo-100">
                        {{ __('Enter the 4-digit code provided by your administrator') }}
                    </p>
                </div>

                <!-- Submit Button -->
                <div>
                    <button
                        type="submit"
                        class="group relative w-full flex justify-center py-4 px-6 border-2 border-white/30 text-lg font-bold rounded-2xl text-white bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-500 hover:via-purple-500 hover:to-pink-500 focus:outline-none focus:ring-4 focus:ring-white/50 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl animate-glow"
                    >
                        <span class="absolute left-0 inset-y-0 flex items-center pl-4">
                            <svg class="h-6 w-6 text-white group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        {{ __('Access Admin Panel') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Back to Home -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-white hover:text-indigo-100 font-medium transition-colors duration-200 group">
                <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('Back to Homepage') }}
            </a>
        </div>
    </div>
</div>

<!-- Animated Background Particles -->
<div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-purple-300/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-float"></div>
    <div class="absolute top-1/3 right-1/4 w-72 h-72 bg-yellow-300/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-float" style="animation-delay: 2s;"></div>
    <div class="absolute bottom-1/4 left-1/3 w-72 h-72 bg-pink-300/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-float" style="animation-delay: 4s;"></div>
</div>
@endsection
