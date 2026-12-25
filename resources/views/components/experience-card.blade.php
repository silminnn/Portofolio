@props(['experience'])

<div data-reveal class="relative group">
    {{-- Timeline Node --}}
    <div class="absolute -left-[41px] md:-left-[57px] top-0 w-10 h-10 rounded-full bg-surface border-2 border-outline-variant group-hover:border-primary transition-colors duration-300 flex items-center justify-center overflow-hidden z-10 shadow-sm">
        @if($experience->photo)
            <img src="{{ asset('storage/' . $experience->photo) }}" 
                 alt="{{ $experience->organization }}" 
                 class="w-full h-full object-cover">
        @else
            <span class="material-symbols-outlined text-primary text-xl">work</span>
        @endif
    </div>

    {{-- Content Card --}}
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-lg shadow-sm hover:border-primary transition-colors duration-300">
        <div class="flex flex-col md:flex-row md:justify-between md:items-baseline mb-stack-md gap-2">
            <div>
                <h2 class="text-headline-sm font-headline-sm text-on-surface">
                    {{ $experience->position }}
                </h2>
                <h3 class="text-body-lg font-body-lg text-primary mt-1 font-medium">
                    {{ $experience->organization }}
                </h3>
            </div>
            @if($experience->period)
                <span class="text-label-md font-label-md text-secondary bg-surface-container-low px-3 py-1 rounded-full w-fit">
                    {{ $experience->period }}
                </span>
            @endif
        </div>

        {{-- Description --}}
        <div class="text-body-md font-body-md text-on-surface-variant space-y-2 whitespace-pre-line leading-relaxed">
            {{ $experience->description }}
        </div>
    </div>
</div>
