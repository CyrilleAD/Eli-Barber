@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Animated Confetti Background -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden" x-data="{}" x-init="
        for(let i = 0; i < 50; i++) {
            setTimeout(() => {
                const confetti = document.createElement('div');
                confetti.style.cssText = `
                    position: fixed;
                    width: 10px;
                    height: 10px;
                    background: ${['#6366f1', '#8b5cf6', '#ec4899', '#10b981', '#f59e0b'][Math.floor(Math.random() * 5)]};
                    top: -10px;
                    left: ${Math.random() * 100}%;
                    animation: fall ${3 + Math.random() * 2}s linear;
                    opacity: 0;
                    border-radius: 50%;
                    z-index: 1000;
                `;
                document.body.appendChild(confetti);
                setTimeout(() => confetti.remove(), 5000);
            }, i * 50);
        }
    "></div>

    <div class="max-w-3xl mx-auto">
        <!-- Success Icon -->
        <div class="text-center mb-8 animate-fade-in-up">
            <div class="inline-block relative">
                <div class="w-32 h-32 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6 animate-scale-in shadow-2xl">
                    <svg class="w-20 h-20 text-white animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <!-- Success Pulse Rings -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-32 h-32 border-4 border-green-500 rounded-full animate-ping opacity-20"></div>
                </div>
                <div class="absolute inset-0 flex items-center justify-center" style="animation-delay: 0.2s;">
                    <div class="w-40 h-40 border-4 border-emerald-500 rounded-full animate-ping opacity-10"></div>
                </div>
            </div>

            <h1 class="text-5xl font-extrabold text-gray-900 dark:text-white mb-4 animate-shimmer">
                {{ __('Booking Confirmed!') }}
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400">
                {{ __('Your appointment has been successfully scheduled') }}
            </p>
        </div>

        <!-- Appointment Details Card -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden mb-8 animate-fade-in-up" style="animation-delay: 0.1s;">
            <div class="bg-gradient-to-r from-green-500 via-emerald-500 to-teal-500 px-8 py-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    {{ __('Appointment Details') }}
                </h2>
            </div>

            <div class="p-8 space-y-6">
                <!-- Client Info -->
                <div class="flex items-start space-x-4 p-5 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 rounded-2xl">
                    <div class="flex-shrink-0">
                        <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg animate-glow">
                            {{ substr($appointment->client_name, 0, 1) }}
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                            {{ $appointment->client_name }}
                        </h3>
                        <div class="space-y-1">
                            <p class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ $appointment->client_email }}
                            </p>
                            <p class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                {{ $appointment->client_phone }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Date & Time -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-5 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/30 dark:to-indigo-900/30 border-2 border-blue-200 dark:border-blue-800 rounded-2xl">
                        <div class="flex items-center mb-2">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-xs font-semibold text-blue-900 dark:text-blue-100 uppercase tracking-wide">{{ __('Date') }}</p>
                        </div>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">
                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('l') }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('F j, Y') }}
                        </p>
                    </div>

                    <div class="p-5 bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/30 dark:to-pink-900/30 border-2 border-purple-200 dark:border-purple-800 rounded-2xl">
                        <div class="flex items-center mb-2">
                            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs font-semibold text-purple-900 dark:text-purple-100 uppercase tracking-wide">{{ __('Time') }}</p>
                        </div>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">
                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            {{ __('45 minutes session') }}
                        </p>
                    </div>
                </div>

                <!-- Barber Info -->
                <div class="p-5 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/30 dark:to-emerald-900/30 border-2 border-green-200 dark:border-green-800 rounded-2xl">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center text-white font-bold mr-4 animate-float shadow-lg">
                            {{ substr($appointment->slot->availability->barber->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-green-900 dark:text-green-100 uppercase tracking-wide mb-1">{{ __('Your Barber') }}</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">
                                {{ $appointment->slot->availability->barber->name }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Notes (if any) -->
                @if($appointment->notes)
                    <div class="p-5 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-yellow-900/30 dark:to-orange-900/30 border-2 border-yellow-200 dark:border-yellow-800 rounded-2xl">
                        <p class="text-xs font-semibold text-yellow-900 dark:text-yellow-100 uppercase tracking-wide mb-2">{{ __('Your Notes') }}</p>
                        <p class="text-sm text-gray-700 dark:text-gray-300 italic">
                            "{{ $appointment->notes }}"
                        </p>
                    </div>
                @endif

                <!-- Booking Reference -->
                <div class="p-5 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 rounded-2xl border-2 border-gray-200 dark:border-gray-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-1">{{ __('Booking Reference') }}</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white font-mono">
                                #{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>
                        <div class="px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full">
                            <p class="text-xs font-bold text-white uppercase">{{ __(ucfirst($appointment->status)) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Important Information -->
        <div class="bg-blue-50 dark:bg-blue-900/30 rounded-2xl p-6 mb-8 border-2 border-blue-200 dark:border-blue-800 animate-fade-in-up" style="animation-delay: 0.2s;">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="text-lg font-bold text-blue-900 dark:text-blue-100 mb-2">
                        {{ __('Important Information') }}
                    </h3>
                    <ul class="space-y-2 text-sm text-blue-800 dark:text-blue-200">
                        <li class="flex items-start">
                            <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            {{ __('A confirmation email has been sent to') }} <strong>{{ $appointment->client_email }}</strong>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            {{ __('Please arrive 5 minutes before your appointment time') }}
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            {{ __('If you need to cancel or reschedule, please contact us at least 24 hours in advance') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 animate-fade-in-up" style="animation-delay: 0.3s;">
            <!-- Add to Calendar -->
            <a href="{{ route('appointments.calendar', $appointment) }}"
               class="flex-1 flex items-center justify-center px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-2xl group">
                <svg class="w-6 h-6 mr-2 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                {{ __('Add to Calendar') }}
            </a>

            <!-- Back to Home -->
            <a href="{{ route('home') }}"
               class="flex-1 flex items-center justify-center px-6 py-4 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-bold rounded-xl border-2 border-gray-300 dark:border-gray-600 hover:border-indigo-500 dark:hover:border-indigo-500 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl group">
                <svg class="w-6 h-6 mr-2 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                {{ __('Back to Home') }}
            </a>
        </div>

        <!-- Thank You Message -->
        <div class="text-center mt-8 animate-fade-in-up" style="animation-delay: 0.4s;">
            <p class="text-gray-600 dark:text-gray-400 text-lg">
                {{ __('Thank you for choosing us! We look forward to seeing you.') }}
            </p>
        </div>
    </div>
</div>

<!-- Confetti Animation Styles -->
<style>
@keyframes fall {
    0% {
        transform: translateY(-100vh) rotate(0deg);
        opacity: 1;
    }
    100% {
        transform: translateY(100vh) rotate(720deg);
        opacity: 0;
    }
}
</style>
@endsection
