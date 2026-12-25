@props(['socialLinks' => null, 'about' => null])

@php
    $socials = $socialLinks ?? \App\Models\SocialLink::active()->ordered()->get();
    $aboutData = $about ?? \App\Models\About::first();
    $ownerName = $aboutData->name ?? 'Developer';
@endphp

<footer class="bg-surface-container-low border-t border-outline-variant w-full py-stack-lg px-4 md:px-margin-desktop flex flex-col md:flex-row justify-between items-center gap-stack-md mt-auto">
    <div class="text-label-md font-headline-sm text-on-surface text-center md:text-left">
        <span class="text-body-md font-body-md text-secondary block mb-1">
            © {{ date('Y') }} {{ $ownerName }} Portfolio. All rights reserved.
        </span>
    </div>
    
    <div class="flex flex-wrap justify-center items-center gap-stack-md text-label-sm font-label-sm">
        @foreach($socials as $social)
            <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" 
               class="text-on-surface-variant hover:text-primary transition-colors underline-offset-4">
                {{ $social->platform }}
            </a>
        @endforeach

        <a href="#top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" 
           class="text-on-surface-variant hover:text-primary transition-colors inline-flex items-center ml-2">
            Back to Top
            <span class="material-symbols-outlined text-[16px] ml-1">arrow_upward</span>
        </a>
    </div>
</footer>
