@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<section class="relative overflow-hidden hero-gradient py-20 md:py-32">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-8" data-aos="fade-in-up">
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight">
                    <span class="bg-gradient-to-r from-primary-500 to-primary-600 bg-clip-text text-transparent animate-glow">Votre style,</span>
                    <br><span class="text-gray-900 dark:text-white">notre passion</span>
                </h1>
                <p class="text-xl text-gray-600 dark:text-gray-300">Réservez votre rendez-vous en quelques clics et profitez d'une expérience de coiffure exceptionnelle.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('appointments.index') }}" class="btn-primary btn-shimmer text-center"><span class="relative z-10">Réserver maintenant</span></a>
                    <a href="#how-it-works" class="btn-secondary text-center">Comment ça marche?</a>
                </div>
            </div>
            <div class="relative" data-aos="fade-in-up">
                <div class="glass-card aspect-square rounded-3xl bg-gradient-to-br from-primary-500/20 to-primary-600/20 flex items-center justify-center animate-float">
                    <svg class="w-64 h-64 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" /></svg>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-white dark:bg-dark-900">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Pourquoi nous choisir?</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="glass-card card-hover"><h3 class="text-2xl font-bold mb-4">Équipe professionnelle</h3></div>
            <div class="glass-card card-hover"><h3 class="text-2xl font-bold mb-4">Service de qualité</h3></div>
            <div class="glass-card card-hover"><h3 class="text-2xl font-bold mb-4">Réservation facile</h3></div>
        </div>
    </div>
</section>
@endsection
