@extends('layouts.app')

@section('title', 'About Me — ' . ($about->name ?? 'Portfolio'))

@section('content')
<main class="flex-grow w-full max-w-container-max mx-auto px-4 md:px-margin-desktop py-12 md:py-section-padding">
    <header data-reveal class="mb-12">
        <h1 class="text-3xl md:text-headline-lg font-headline-lg font-bold text-primary mb-2">
            ABOUT ME
        </h1>
        <p class="text-lg text-secondary max-w-2xl">
            A closer look into my background, technical focus, and journey as a software developer.
        </p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-stretch">
        {{-- Left Column: Profile Card & Quick Info (Bento Style) --}}
        <div class="lg:col-span-4 flex flex-col gap-6">
            {{-- Profile Card --}}
            <div data-reveal class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 flex flex-col items-center shadow-sm">
                <div class="w-48 h-48 rounded-2xl overflow-hidden mb-5 border border-outline-variant bg-surface-container-low flex items-center justify-center">
                    @if($about && $about->photo)
                        <img src="{{ asset('storage/' . $about->photo) }}" 
                             alt="{{ $about->name }}" 
                             class="w-full h-full object-cover">
                    @else
                        <span class="material-symbols-outlined text-7xl text-secondary">person</span>
                    @endif
                </div>

                <h2 class="text-2xl font-headline-sm font-bold text-on-surface text-center mb-1">
                    {{ $about->name ?? 'Salman' }}
                </h2>
                
                <p class="text-sm font-medium text-secondary text-center">
                    {{ $about->role ?? 'Frontend Developer' }}
                </p>

                {{-- Action Links --}}
                <div class="flex gap-3 mt-6 w-full justify-center">
                    <a href="{{ route('contact') }}" 
                       class="p-2.5 border border-outline-variant rounded-full text-secondary hover:text-primary hover:border-primary transition-colors"
                       title="Contact Me">
                        <span class="material-symbols-outlined text-[20px]">mail</span>
                    </a>
                    @if($cv)
                        <a href="{{ route('cv.view') }}" 
                           target="_blank"
                           class="p-2.5 border border-outline-variant rounded-full text-secondary hover:text-primary hover:border-primary transition-colors"
                           title="View CV">
                            <span class="material-symbols-outlined text-[20px]">description</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Education & Focus Card --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-sm space-y-4" data-reveal>
                @if($about && $about->education)
                    <div>
                        <span class="text-xs font-semibold text-secondary uppercase tracking-wider block mb-1">Education</span>
                        <p class="text-base font-medium text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">school</span>
                            {{ $about->education }}
                        </p>
                    </div>
                @endif

                @if($about && $about->focus)
                    <div class="pt-3 border-t border-outline-variant">
                        <span class="text-xs font-semibold text-secondary uppercase tracking-wider block mb-1">Specialization</span>
                        <p class="text-base font-medium text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">psychology</span>
                            {{ $about->focus }}
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Column: Detailed Narrative & Philosophy --}}
        <div class="lg:col-span-8 flex flex-col gap-6">
            {{-- Main Bio Card --}}
            <div data-reveal class="flex-1 bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 md:p-8 shadow-sm">
                <h3 class="text-xl md:text-2xl font-headline-sm font-bold text-on-surface mb-4">
                    Biography & Overview
                </h3>
                <div class="text-body-md font-body-md text-on-surface-variant space-y-4 leading-relaxed whitespace-pre-line">
                    {{ $about->description ?? 'I am a dedicated software developer passionate about building intuitive, performant, and scalable applications.' }}
                </div>
            </div>

            {{-- CTA Box --}}
            <div data-reveal class="bg-surface-container-low border border-outline-variant rounded-2xl p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div>
                    <h4 class="text-lg font-bold text-on-surface">Interested in collaborating?</h4>
                    <p class="text-sm text-secondary">Let's discuss how we can work together on your next project.</p>
                </div>
                <a href="{{ route('contact') }}" class="bg-primary text-on-primary px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-primary-container transition-colors shrink-0">
                    Get in Touch
                </a>
            </div>
        </div>
    </div>
</main>
@endsection
