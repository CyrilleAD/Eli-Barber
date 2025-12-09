@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Hero Section -->
        <div class="text-center mb-12 animate-fade-in-up">
            <div class="inline-block p-6 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-full mb-6 animate-float shadow-2xl">
                <svg class="w-16 h-16 text-white animate-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h1 class="text-5xl font-extrabold text-gray-900 dark:text-white mb-4 animate-shimmer">
                {{ __('Book Your Appointment') }}
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                {{ __('Choose your preferred date and time slot. We\'ll take care of the rest!') }}
            </p>
        </div>

        <!-- Date Selection -->
        <div class="mb-10" x-data="{ selectedDate: null, selectedSlots: [] }">
            <!-- Available Dates -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden mb-8 animate-fade-in-up" style="animation-delay: 0.1s;">
                <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 px-6 py-4">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ __('Step 1: Choose a Date') }}
                    </h2>
                </div>

                <div class="p-6">
                    @if($availabilities->isEmpty())
                        <div class="text-center py-12">
                            <div class="inline-block p-8 bg-gray-100 dark:bg-gray-700 rounded-full mb-4 animate-float">
                                <svg class="w-20 h-20 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                                {{ __('No dates available yet') }}
                            </h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-6">
                                {{ __('Please check back later for available appointment slots.') }}
                            </p>
                            <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                {{ __('Back to Home') }}
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                            @foreach($availabilities as $availability)
                                <button
                                    @click="selectedDate = selectedDate === {{ $availability->id }} ? null : {{ $availability->id }}; selectedSlots = []"
                                    :class="selectedDate === {{ $availability->id }} ? 'ring-4 ring-indigo-500 shadow-2xl scale-105' : 'hover:shadow-xl hover:scale-105'"
                                    class="p-6 bg-gradient-to-br from-white to-gray-50 dark:from-gray-700 dark:to-gray-600 rounded-2xl border-2 border-gray-200 dark:border-gray-600 transition-all duration-300 transform group animate-scale-in"
                                    style="animation-delay: {{ $loop->index * 0.05 }}s;">
                                    <div class="text-center">
                                        <div class="w-16 h-16 mx-auto mb-3 rounded-xl flex flex-col items-center justify-center shadow-lg transition-all duration-300 group-hover:animate-bounce"
                                             :class="selectedDate === {{ $availability->id }} ? 'bg-gradient-to-br from-indigo-500 to-purple-600 text-white' : 'bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-600 dark:to-gray-700 text-gray-700 dark:text-gray-200'">
                                            <span class="text-xs font-semibold uppercase">{{ \Carbon\Carbon::parse($availability->date)->format('M') }}</span>
                                            <span class="text-2xl font-bold">{{ \Carbon\Carbon::parse($availability->date)->format('d') }}</span>
                                        </div>
                                        <p class="text-sm font-bold text-gray-900 dark:text-white mb-1">
                                            {{ \Carbon\Carbon::parse($availability->date)->format('l') }}
                                        </p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">
                                            {{ \Carbon\Carbon::parse($availability->date)->format('F j, Y') }}
                                        </p>
                                        <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-600">
                                            <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center justify-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                {{ $availability->available_slots_count ?? 0 }} {{ __('slots') }}
                                            </p>
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Time Slots -->
            @if(!$availabilities->isEmpty())
                <div x-show="selectedDate !== null" x-transition class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden animate-fade-in-up" style="animation-delay: 0.2s; display: none;">
                    <div class="bg-gradient-to-r from-purple-500 via-pink-500 to-red-500 px-6 py-4">
                        <h2 class="text-2xl font-bold text-white flex items-center">
                            <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ __('Step 2: Choose a Time Slot') }}
                        </h2>
                    </div>

                    <div class="p-6">
                        @foreach($availabilities as $availability)
                            <div x-show="selectedDate === {{ $availability->id }}" class="space-y-4">
                                @if($availability->availableSlots->isEmpty())
                                    <div class="text-center py-8">
                                        <div class="inline-block p-6 bg-gray-100 dark:bg-gray-700 rounded-full mb-3 animate-float">
                                            <svg class="w-12 h-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <p class="text-lg text-gray-600 dark:text-gray-400 font-medium">
                                            {{ __('No available slots for this date') }}
                                        </p>
                                    </div>
                                @else
                                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                                        @foreach($availability->availableSlots as $slot)
                                            <a href="{{ route('appointments.create', [
                                                    'availability_id' => $availability->id,
                                                    'start_time' => $slot['start'],
                                                    'end_time' => $slot['end']
                                                ]) }}"
                                               class="group p-6 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/30 dark:to-emerald-900/30 rounded-2xl border-2 border-green-300 dark:border-green-700 hover:border-green-500 dark:hover:border-green-500 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl animate-scale-in"
                                               style="animation-delay: {{ $loop->index * 0.03 }}s;">
                                                <div class="text-center">
                                                    <div class="w-16 h-16 mx-auto mb-3 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg group-hover:animate-bounce animate-glow">
                                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </div>
                                                    <p class="text-2xl font-bold text-gray-900 dark:text-white mb-1">
                                                        {{ $slot['formatted'] }}
                                                    </p>
                                                    <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center justify-center">
                                                        <svg class="w-4 h-4 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        {{ __('Available') }}
                                                    </p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Info Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 animate-fade-in-up" style="animation-delay: 0.3s;">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg animate-glow">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('45 Minutes') }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Per session') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-lg animate-glow">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('Easy Booking') }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Simple & fast') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl shadow-lg animate-glow">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('Confirmation') }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('By email') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Animated Background -->
<div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-indigo-300/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-float"></div>
    <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-purple-300/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-float" style="animation-delay: 2s;"></div>
    <div class="absolute bottom-1/4 left-1/3 w-96 h-96 bg-pink-300/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-float" style="animation-delay: 4s;"></div>
</div>
@endsection
