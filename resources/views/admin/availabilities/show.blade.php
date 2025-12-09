@extends('layouts.admin')

@section('page-title', __('Availability Details'))

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="{ selectedAppointment: null }">
    <!-- Header -->
    <div class="flex items-center justify-between animate-fade-in-up">
        <div>
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">
                {{ __('Time Slots Details') }}
            </h2>
            <p class="text-gray-600 dark:text-gray-400 mt-2">
                {{ __('View all 45-minute time slots for this availability') }}
            </p>
        </div>
        <a href="{{ route('barber.availabilities.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-200 group">
            <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            {{ __('Back to List') }}
        </a>
    </div>

    <!-- Availability Info Card -->
    <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 rounded-3xl shadow-2xl overflow-hidden animate-fade-in-up" style="animation-delay: 0.1s;">
        <div class="p-8">
            <div class="flex items-center justify-between flex-wrap gap-6">
                <!-- Date Info -->
                <div class="flex items-center space-x-6">
                    <div class="w-24 h-24 bg-white/20 backdrop-blur-lg rounded-2xl flex flex-col items-center justify-center text-white shadow-xl animate-float">
                        <span class="text-sm font-semibold uppercase">{{ \Carbon\Carbon::parse($availability->date)->format('M') }}</span>
                        <span class="text-4xl font-bold">{{ \Carbon\Carbon::parse($availability->date)->format('d') }}</span>
                        <span class="text-xs">{{ \Carbon\Carbon::parse($availability->date)->format('Y') }}</span>
                    </div>
                    <div class="text-white">
                        <h3 class="text-3xl font-bold mb-2">
                            {{ \Carbon\Carbon::parse($availability->date)->translatedFormat('l') }}
                        </h3>
                        <p class="text-lg text-indigo-100">
                            {{ \Carbon\Carbon::parse($availability->date)->translatedFormat('j F Y') }}
                        </p>
                    </div>
                </div>

                <!-- Time Range -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-8 py-6 border-2 border-white/20">
                    <div class="flex items-center space-x-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-white">
                            <p class="text-sm text-indigo-100 mb-1">{{ __('Working Hours') }}</p>
                            <p class="text-2xl font-bold">
                                {{ \Carbon\Carbon::parse($availability->start_time)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($availability->end_time)->format('H:i') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Slots Count -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-8 py-6 border-2 border-white/20">
                    <div class="flex items-center space-x-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <div class="text-white">
                            <p class="text-sm text-indigo-100 mb-1">{{ __('Total Slots') }}</p>
                            <p class="text-2xl font-bold">{{ $slots->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slots Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 animate-fade-in-up" style="animation-delay: 0.2s;">
        <!-- Available Slots -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 dark:from-green-600 dark:to-green-700 rounded-2xl p-6 shadow-xl transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/90 text-sm font-medium uppercase tracking-wide mb-1">{{ __('Available') }}</p>
                    <p class="text-4xl font-bold text-white">{{ $slots->where('is_available', true)->count() }}</p>
                </div>
                <div class="p-4 bg-white/20 backdrop-blur-sm rounded-xl animate-pulse">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Booked Slots -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 dark:from-blue-600 dark:to-blue-700 rounded-2xl p-6 shadow-xl transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/90 text-sm font-medium uppercase tracking-wide mb-1">{{ __('Booked') }}</p>
                    <p class="text-4xl font-bold text-white">{{ $slots->where('is_booked', true)->count() }}</p>
                </div>
                <div class="p-4 bg-white/20 backdrop-blur-sm rounded-xl animate-pulse">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Booking Rate -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 dark:from-purple-600 dark:to-purple-700 rounded-2xl p-6 shadow-xl transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/90 text-sm font-medium uppercase tracking-wide mb-1">{{ __('Booking Rate') }}</p>
                    <p class="text-4xl font-bold text-white">
                        {{ $slots->count() > 0 ? round(($slots->where('is_booked', true)->count() / $slots->count()) * 100) : 0 }}%
                    </p>
                </div>
                <div class="p-4 bg-white/20 backdrop-blur-sm rounded-xl animate-pulse">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Time Slots Grid -->
    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden animate-fade-in-up" style="animation-delay: 0.3s;">
        <div class="bg-gradient-to-r from-purple-500 via-pink-500 to-red-500 px-6 py-4">
            <h3 class="text-xl font-bold text-white flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ __('45-Minute Time Slots') }}
            </h3>
        </div>

        <div class="p-6">
            @if($slots->isEmpty())
                <div class="text-center py-12">
                    <div class="inline-block p-8 bg-gray-100 dark:bg-gray-700 rounded-full mb-4 animate-float">
                        <svg class="w-16 h-16 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="text-xl text-gray-500 dark:text-gray-400 font-medium">
                        {{ __('No slots available') }}
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach($slots as $index => $slot)
                        @if($slot->is_booked && $slot->appointment)
                            <!-- Booked Slot - Clickable -->
                            <button
                                @click="selectedAppointment = {{ json_encode([
                                    'time' => $slot->formatted,
                                    'client_name' => $slot->appointment->user->name ?? 'N/A',
                                    'client_email' => $slot->appointment->user->email ?? 'N/A',
                                    'client_phone' => $slot->appointment->user->phone ?? 'N/A',
                                    'notes' => $slot->appointment->notes ?? '',
                                    'status' => $slot->appointment->status,
                                    'created_at' => $slot->appointment->created_at->translatedFormat('d/m/Y à H:i')
                                ]) }}"
                                class="p-5 rounded-2xl border-2 transition-all duration-300 transform hover:scale-105 animate-scale-in bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-blue-900/40 dark:to-indigo-900/40 border-blue-400 dark:border-blue-600 hover:shadow-xl cursor-pointer"
                                style="animation-delay: {{ $index * 0.02 }}s;">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold mr-3 shadow-lg bg-gradient-to-br from-blue-500 to-indigo-600">
                                            {{ $index + 1 }}
                                        </div>
                                        <div class="text-left">
                                            <p class="text-lg font-bold text-gray-900 dark:text-white">
                                                {{ $slot->start_time }}
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                45 min
                                            </p>
                                        </div>
                                    </div>
                                    <div>
                                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="mt-3 pt-3 border-t-2 border-blue-200 dark:border-blue-800">
                                    <div class="flex items-center text-sm">
                                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <p class="font-semibold text-blue-900 dark:text-blue-100 truncate">
                                            {{ $slot->appointment->user->name ?? 'Client' }}
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-200 dark:bg-blue-800 text-blue-800 dark:text-blue-200">
                                            {{ __('RESERVED') }}
                                        </span>
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                </div>
                            </button>
                        @else
                            <!-- Available Slot - Not Clickable -->
                            <div class="p-5 rounded-2xl border-2 transition-all duration-300 transform hover:scale-105 animate-scale-in bg-gradient-to-br from-green-50 to-emerald-100 dark:from-green-900/40 dark:to-emerald-900/40 border-green-400 dark:border-green-600"
                                 style="animation-delay: {{ $index * 0.02 }}s;">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold mr-3 shadow-lg bg-gradient-to-br from-green-500 to-emerald-600">
                                            {{ $index + 1 }}
                                        </div>
                                        <div>
                                            <p class="text-lg font-bold text-gray-900 dark:text-white">
                                                {{ $slot->start_time }}
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                45 min
                                            </p>
                                        </div>
                                    </div>
                                    <div>
                                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="mt-3 pt-3 border-t-2 border-green-200 dark:border-green-800">
                                    <p class="text-sm font-semibold text-green-700 dark:text-green-300 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ __('Available') }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Appointment Details Modal -->
    <div x-show="selectedAppointment !== null"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="selectedAppointment !== null"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="selectedAppointment = null"
                 class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity"
                 aria-hidden="true"></div>

            <!-- Modal panel -->
            <div x-show="selectedAppointment !== null"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">

                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-2xl font-bold text-white flex items-center">
                            <svg class="w-7 h-7 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ __('Appointment Details') }}
                        </h3>
                        <button @click="selectedAppointment = null"
                                class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-6 space-y-6">
                    <!-- Time Slot -->
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/30 dark:to-purple-900/30 rounded-2xl p-4 border-2 border-indigo-200 dark:border-indigo-800">
                        <div class="flex items-center">
                            <div class="p-3 bg-indigo-500 rounded-xl mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">{{ __('Time Slot') }}</p>
                                <p class="text-xl font-bold text-gray-900 dark:text-white" x-text="selectedAppointment?.time"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Client Information -->
                    <div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            {{ __('Client Information') }}
                        </h4>

                        <div class="space-y-3">
                            <!-- Name -->
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Name') }}</p>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="selectedAppointment?.client_name"></p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Email') }}</p>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="selectedAppointment?.client_email"></p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Phone') }}</p>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="selectedAppointment?.client_phone"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div x-show="selectedAppointment?.notes">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                            </svg>
                            {{ __('Notes') }}
                        </h4>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                            <p class="text-sm text-gray-700 dark:text-gray-300" x-text="selectedAppointment?.notes || '{{ __('No notes') }}'"></p>
                        </div>
                    </div>

                    <!-- Booking Info -->
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                        <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ __('Booked on') }}:
                            </span>
                            <span class="font-semibold text-gray-700 dark:text-gray-300" x-text="selectedAppointment?.created_at"></span>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="bg-gray-50 dark:bg-gray-900 px-6 py-4">
                    <button @click="selectedAppointment = null"
                            class="w-full inline-flex justify-center items-center px-6 py-3 border-2 border-gray-300 dark:border-gray-600 rounded-xl text-base font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200">
                        {{ __('Close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-center space-x-4 animate-fade-in-up" style="animation-delay: 0.4s;">
        <form action="{{ route('barber.availabilities.destroy', $availability) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this availability? All associated bookings will be cancelled.') }}');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-bold rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-2xl group">
                <svg class="w-5 h-5 mr-2 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                {{ __('Delete Availability') }}
            </button>
        </form>
    </div>
</div>
@endsection
