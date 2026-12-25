@extends('layouts.app')

@section('title', 'Technical Skills — DevPortfolio')

@push('styles')
<style>
    .marquee-container {
        overflow: hidden;
        white-space: nowrap;
        position: relative;
        width: 100%;
        max-width: 100vw;
    }
    .marquee-content {
        display: inline-flex;
        animation: marquee 25s linear infinite;
        will-change: transform;
    }
    .marquee-content-2 {
        display: inline-flex;
        animation: marquee-reverse 28s linear infinite;
        will-change: transform;
    }
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    @keyframes marquee-reverse {
        0% { transform: translateX(-50%); }
        100% { transform: translateX(0); }
    }
    .marquee-container:hover .marquee-content,
    .marquee-container:hover .marquee-content-2 {
        animation-play-state: paused;
    }
</style>
@endpush

@section('content')
<main class="flex-grow w-full max-w-container-max mx-auto px-4 md:px-margin-desktop py-12 md:py-section-padding flex flex-col items-center">
    {{-- Header --}}
    <div data-reveal class="text-center mb-10 max-w-2xl mx-auto">
        <h1 class="text-3xl md:text-headline-lg font-headline-lg font-bold text-primary mb-3 tracking-tight">
            SKILLS & TECHNOLOGIES
        </h1>
        <p class="text-lg text-secondary">
            A curated collection of languages, frameworks, and developer tools I leverage to build robust digital solutions.
        </p>
    </div>

    @if($skills->isEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-12 text-center my-12 w-full">
            <span class="material-symbols-outlined text-5xl text-outline mb-3">code_off</span>
            <h3 class="text-xl font-bold text-on-surface mb-1">No Skills Configured</h3>
            <p class="text-secondary text-sm">Skills will appear here once added in the admin panel.</p>
        </div>
    @else
        {{-- Technical Expertise Marquee (Continuous Infinite Scrolling) --}}
        <div data-reveal class="w-full mt-4 overflow-hidden py-8 relative">
            {{-- Gradient edge masks for smooth fade --}}
            <div class="hidden sm:block absolute left-0 top-0 bottom-0 w-24 bg-gradient-to-r from-surface to-transparent z-10 pointer-events-none"></div>
            <div class="hidden sm:block absolute right-0 top-0 bottom-0 w-24 bg-gradient-to-l from-surface to-transparent z-10 pointer-events-none"></div>

            {{-- Row 1: Forward Marquee --}}
            <div class="marquee-container mb-6">
                <div class="marquee-content flex gap-4 px-2">
                    {{-- Loop twice for seamless infinite scrolling --}}
                    @for($i = 0; $i < 2; $i++)
                        @foreach($frontendSkills->isNotEmpty() ? $frontendSkills : $skills as $skill)
                            <x-skill-item :skill="$skill" />
                        @endforeach
                    @endfor
                </div>
            </div>

            {{-- Row 2: Reverse Marquee --}}
            <div class="marquee-container">
                <div class="marquee-content-2 flex gap-4 px-2">
                    {{-- Loop twice for seamless infinite scrolling --}}
                    @for($i = 0; $i < 2; $i++)
                        @foreach($backendSkills->isNotEmpty() ? $backendSkills : $skills as $skill)
                            <x-skill-item :skill="$skill" variant="tertiary" />
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>

    @endif
</main>
@endsection
