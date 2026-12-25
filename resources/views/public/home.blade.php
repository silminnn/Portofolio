@extends('layouts.app')

@section('title', ($about->name ?? 'Salman') . ' — ' . ($about->role ?? 'Portfolio'))

@section('content')
<main class="flex-grow flex flex-col justify-center px-4 md:px-margin-desktop py-12 md:py-section-padding max-w-container-max mx-auto w-full">
    <div class="flex flex-col-reverse lg:flex-row items-center justify-between gap-12 lg:gap-gutter">
        {{-- Hero Left Content --}}
        <div class="flex-1 flex flex-col items-start text-left max-w-2xl">
            <span data-hero class="inline-block px-3 py-1 bg-surface-container-low text-primary font-label-md text-label-md rounded-full mb-4 border border-outline-variant">
                {{ $about->role ?? 'Software Developer' }}
            </span>
            
            <h1 data-hero class="text-3xl md:text-headline-lg font-headline-lg font-bold text-on-surface tracking-tight leading-tight mb-4">
                Hi, I'm <span class="text-primary">{{ $about->name ?? 'Salman' }}</span>.
            </h1>
            
            <p data-hero class="text-lg md:text-body-lg font-body-lg text-secondary mb-8 leading-relaxed">
                {{ $about->short_description ?? 'Building scalable, high-performance web applications with modern architectures and clean user interfaces.' }}
            </p>

            {{-- Action Buttons --}}
            <div data-hero class="flex flex-wrap gap-4 w-full sm:w-auto">
                <a href="{{ route('projects') }}" 
                   class="bg-primary text-on-primary px-6 py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm active:scale-95 text-center">
                    Explore Projects
                </a>

                @if($cv)
                    <a href="{{ route('cv.download') }}" 
                       class="bg-transparent border border-outline-variant text-on-surface px-6 py-3 rounded-lg font-label-md text-label-md hover:border-primary hover:text-primary transition-colors active:scale-95 inline-flex items-center justify-center gap-2">
                        Download CV
                        <span class="material-symbols-outlined text-[18px]">download</span>
                    </a>
                @endif
            </div>

            {{-- Dynamic Social Links --}}
            @if($socialLinks->isNotEmpty())
                <div data-hero class="flex items-center gap-3 mt-8 text-secondary">
                    @foreach($socialLinks as $social)
                        <a href="{{ $social->url }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           aria-label="{{ $social->platform }}" 
                           class="p-2.5 border border-outline-variant rounded-full hover:border-primary hover:text-primary transition-all hover:-translate-y-1 bg-surface-container-lowest shadow-2xs">
                            <x-social-icon :social="$social" class="w-5 h-5" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Hero Right: Profile Photo --}}
        <div class="flex-1 w-full flex justify-center lg:justify-end" style="perspective: 1000px">
            <div data-photo class="relative w-full max-w-[280px] sm:max-w-[340px] lg:max-w-[380px] aspect-[3/4]">
                <div data-photo-frame aria-hidden="true" class="absolute top-3 left-3 -right-3 -bottom-3 rounded-2xl border-2 border-primary/40"></div>
                <div data-photo-float class="relative w-full h-full">
                    <div data-photo-tilt class="w-full h-full rounded-2xl overflow-hidden border border-outline-variant bg-surface-container-low shadow-sm flex items-center justify-center">
                        @if($about && $about->photo)
                            <img src="{{ asset('storage/' . $about->photo) }}"
                                 alt="{{ $about->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <span class="material-symbols-outlined text-7xl text-secondary">person</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Featured Projects Section --}}
    @if($projects->isNotEmpty())
        <section class="mt-20 pt-16 border-t border-outline-variant">
            <div data-reveal class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-2xl md:text-headline-md font-headline-md font-bold text-on-surface">
                        Featured Projects
                    </h2>
                    <p class="text-secondary mt-1">A sample of recent applications and systems built.</p>
                </div>
                <a href="{{ route('projects') }}" class="text-primary font-semibold text-sm hover:underline inline-flex items-center gap-1">
                    View All
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 auto-rows-fr gap-gutter">
                @foreach($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection
