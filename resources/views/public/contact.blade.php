@extends('layouts.app')

@section('title', 'Contact — DevPortfolio')

@section('content')
<main class="flex-grow flex flex-col justify-center items-center px-4 md:px-margin-desktop py-12 md:py-section-padding max-w-container-max mx-auto w-full">
    <div data-reveal class="w-full max-w-3xl text-center mb-12">
        <h1 class="text-3xl md:text-headline-lg font-headline-lg font-bold text-primary mb-3">
            LET'S CONNECT
        </h1>
        <p class="text-lg text-secondary">
            Have a question, project inquiry, or exciting opportunity? Reach out directly.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-4xl">
        {{-- Email Option --}}
        @if($contact && $contact->email)
            <a data-reveal href="mailto:{{ $contact->email }}" 
               class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest border border-outline-variant rounded-2xl hover:border-primary hover:shadow-md transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-primary-container transition-all">
                    <span class="material-symbols-outlined text-3xl text-primary group-hover:text-on-primary-container">mail</span>
                </div>
                <span class="text-xl font-headline-sm font-bold text-on-surface mb-1">Email</span>
                <span class="text-primary font-medium text-sm mb-2">{{ $contact->email }}</span>
                <span class="text-sm text-secondary text-center">Drop me a line anytime. I usually reply within 24 hours.</span>
            </a>
        @endif

        {{-- WhatsApp Option --}}
        @if($contact && $contact->whatsapp)
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $contact->whatsapp);
            @endphp
            <a data-reveal href="https://wa.me/{{ $cleanPhone }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest border border-outline-variant rounded-2xl hover:border-primary hover:shadow-md transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-[#25D366]/20 transition-all">
                    <span class="material-symbols-outlined text-3xl text-[#25D366]">chat</span>
                </div>
                <span class="text-xl font-headline-sm font-bold text-on-surface mb-1">WhatsApp</span>
                <span class="text-[#25D366] font-medium text-sm mb-2">{{ $contact->whatsapp }}</span>
                <span class="text-sm text-secondary text-center">Fastest way to get in touch for urgent inquiries.</span>
            </a>
        @endif

        {{-- Dynamic Social Media Cards --}}
        @foreach($socialLinks as $social)
            <a data-reveal href="{{ $social->url }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest border border-outline-variant rounded-2xl hover:border-primary hover:shadow-md transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-primary/10 transition-all">
                    <x-social-icon :social="$social" branded class="w-7 h-7" fallback-class="text-3xl text-primary" />
                </div>
                <span class="text-xl font-headline-sm font-bold text-on-surface mb-1">{{ $social->platform }}</span>
                <span class="text-xs text-primary font-medium mb-2 truncate max-w-[200px]">{{ $social->url }}</span>
                <span class="text-sm text-secondary text-center">Connect with me on {{ $social->platform }}.</span>
            </a>
        @endforeach
    </div>
</main>
@endsection
