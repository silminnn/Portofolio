@props(['about' => null])

@php
    $aboutData = $about ?? \App\Models\About::first();
    $brandName = $aboutData && $aboutData->name ? $aboutData->name . ' Portfolio' : 'DevPortfolio';
@endphp

<header class="sticky top-0 z-50 bg-surface border-b border-outline-variant w-full" x-data="{ mobileMenuOpen: false }">
    <div class="flex justify-between items-center px-4 md:px-margin-desktop w-full max-w-container-max mx-auto h-20">
        {{-- Brand --}}
        <a href="{{ route('home') }}" class="text-body-lg font-headline-md font-bold text-on-surface hover:text-primary transition-colors">
            {{ $brandName }}
        </a>

        {{-- Desktop Navigation Links --}}
        <nav class="hidden md:flex gap-8 items-center text-label-md font-label-md">
            <a href="{{ route('home') }}" 
               class="{{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary pb-1 font-semibold' : 'text-secondary hover:text-primary transition-colors duration-200' }} cursor-pointer transition-all active:scale-95">
                Home
            </a>
            <a href="{{ route('about') }}" 
               class="{{ request()->routeIs('about') ? 'text-primary border-b-2 border-primary pb-1 font-semibold' : 'text-secondary hover:text-primary transition-colors duration-200' }} cursor-pointer transition-all active:scale-95">
                About
            </a>
            <a href="{{ route('projects') }}" 
               class="{{ request()->routeIs('projects') ? 'text-primary border-b-2 border-primary pb-1 font-semibold' : 'text-secondary hover:text-primary transition-colors duration-200' }} cursor-pointer transition-all active:scale-95">
                Projects
            </a>
            <a href="{{ route('experience') }}" 
               class="{{ request()->routeIs('experience') ? 'text-primary border-b-2 border-primary pb-1 font-semibold' : 'text-secondary hover:text-primary transition-colors duration-200' }} cursor-pointer transition-all active:scale-95">
                Experience
            </a>
            <a href="{{ route('skills') }}" 
               class="{{ request()->routeIs('skills') ? 'text-primary border-b-2 border-primary pb-1 font-semibold' : 'text-secondary hover:text-primary transition-colors duration-200' }} cursor-pointer transition-all active:scale-95">
                Skills
            </a>
            <a href="{{ route('contact') }}" 
               class="{{ request()->routeIs('contact') ? 'text-primary border-b-2 border-primary pb-1 font-semibold' : 'text-secondary hover:text-primary transition-colors duration-200' }} cursor-pointer transition-all active:scale-95">
                Contact
            </a>
        </nav>

        {{-- Trailing Action --}}
        <div class="flex items-center gap-1 md:gap-3">
            <x-theme-toggle />
            <a href="{{ route('contact') }}" class="bg-primary text-on-primary font-label-md text-label-md px-4 py-2 rounded-lg hover:bg-primary-container transition-colors shadow-sm cursor-pointer active:scale-95 hidden md:inline-block">
                Hire Me
            </a>

        {{-- Mobile Menu Toggle Button --}}
        <button type="button" 
                id="mobile-menu-button"
                onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" 
                class="md:hidden text-on-surface p-2 rounded-lg hover:bg-surface-container-low focus:outline-none"
                aria-label="Toggle navigation">
            <span class="material-symbols-outlined">menu</span>
        </button>
        </div>
    </div>

    {{-- Mobile Menu Dropdown --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-outline-variant bg-surface px-4 py-4 space-y-3">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-body-md {{ request()->routeIs('home') ? 'bg-secondary-container text-primary font-semibold' : 'text-secondary hover:bg-surface-container-low' }}">
            Home
        </a>
        <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-body-md {{ request()->routeIs('about') ? 'bg-secondary-container text-primary font-semibold' : 'text-secondary hover:bg-surface-container-low' }}">
            About
        </a>
        <a href="{{ route('projects') }}" class="block px-3 py-2 rounded-md text-body-md {{ request()->routeIs('projects') ? 'bg-secondary-container text-primary font-semibold' : 'text-secondary hover:bg-surface-container-low' }}">
            Projects
        </a>
        <a href="{{ route('experience') }}" class="block px-3 py-2 rounded-md text-body-md {{ request()->routeIs('experience') ? 'bg-secondary-container text-primary font-semibold' : 'text-secondary hover:bg-surface-container-low' }}">
            Experience
        </a>
        <a href="{{ route('skills') }}" class="block px-3 py-2 rounded-md text-body-md {{ request()->routeIs('skills') ? 'bg-secondary-container text-primary font-semibold' : 'text-secondary hover:bg-surface-container-low' }}">
            Skills
        </a>
        <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-body-md {{ request()->routeIs('contact') ? 'bg-secondary-container text-primary font-semibold' : 'text-secondary hover:bg-surface-container-low' }}">
            Contact
        </a>
        <div class="pt-2">
            <a href="{{ route('contact') }}" class="block w-full text-center bg-primary text-on-primary font-label-md py-2.5 rounded-lg">
                Hire Me
            </a>
        </div>
    </div>
</header>
