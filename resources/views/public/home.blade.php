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
                            @if(strtolower($social->platform) === 'github')
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"></path>
                                </svg>
                            @elseif(strtolower($social->platform) === 'linkedin')
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"></path>
                                </svg>
                            @elseif(strtolower($social->platform) === 'instagram')
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"></path>
                                </svg>
                            @else
                                <span class="material-symbols-outlined text-[20px]">{{ $social->icon ?: 'link' }}</span>
                            @endif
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
