<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') — Portfolio Admin</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body-md min-h-screen flex antialiased">
    {{-- SideNavBar (Desktop) --}}
    <aside class="hidden md:flex bg-surface-container-lowest border-r border-outline-variant fixed left-0 top-0 h-full flex-col p-4 w-[260px] z-50 shadow-2xs">
        {{-- Brand / Admin Profile Header --}}
        <div class="mb-6 flex items-center gap-3 p-2 border-b border-outline-variant pb-4">
            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">
                <span class="material-symbols-outlined text-[24px]">admin_panel_settings</span>
            </div>
            <div class="overflow-hidden">
                <h2 class="text-sm font-bold text-on-surface truncate">{{ Auth::user()->name ?? 'Admin User' }}</h2>
                <p class="text-xs text-secondary truncate">{{ Auth::user()->email ?? 'admin@portfolio.test' }}</p>
            </div>
        </div>

        {{-- Nav Links --}}
        <ul class="flex flex-col gap-1.5 flex-1">
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-on-primary font-semibold shadow-xs' : 'text-secondary hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.about.edit') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.about.*') ? 'bg-primary text-on-primary font-semibold shadow-xs' : 'text-secondary hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">person</span>
                    <span>About Profile</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.projects.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.projects.*') ? 'bg-primary text-on-primary font-semibold shadow-xs' : 'text-secondary hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">folder_open</span>
                    <span>Projects</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.experiences.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.experiences.*') ? 'bg-primary text-on-primary font-semibold shadow-xs' : 'text-secondary hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">work</span>
                    <span>Experience</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.skills.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.skills.*') ? 'bg-primary text-on-primary font-semibold shadow-xs' : 'text-secondary hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">star</span>
                    <span>Skills</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.settings.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-primary text-on-primary font-semibold shadow-xs' : 'text-secondary hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">tune</span>
                    <span>CV & Settings</span>
                </a>
            </li>
        </ul>

        {{-- Live Site Link & Logout --}}
        <div class="mt-auto pt-4 border-t border-outline-variant space-y-2">
            <a href="{{ route('home') }}" target="_blank" 
               class="flex items-center justify-center gap-2 w-full px-3 py-2 text-xs font-medium text-secondary hover:text-primary bg-surface-container-low hover:bg-surface-container rounded-lg transition-colors">
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                <span>View Live Portfolio</span>
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center justify-center gap-2 p-2.5 bg-error/10 hover:bg-error/20 text-error rounded-lg text-sm font-medium transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col md:ml-[260px] min-h-screen">
        {{-- TopAppBar --}}
        <header class="bg-surface-container-lowest border-b border-outline-variant flex justify-between items-center h-16 px-4 md:px-8 sticky top-0 z-40 w-full">
            <div class="flex items-center gap-3">
                {{-- Mobile Menu Trigger --}}
                <button type="button" 
                        onclick="document.getElementById('mobile-admin-menu').classList.toggle('hidden')"
                        class="md:hidden text-on-surface p-1.5 rounded-lg hover:bg-surface-container-low">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <h1 class="text-lg md:text-xl font-bold font-headline-sm text-on-surface">
                    @yield('title', 'Admin Dashboard')
                </h1>
            </div>

            <div class="flex items-center gap-4">
                <x-theme-toggle />
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs text-primary font-semibold hover:underline">
                    <span>Live Site</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_outward</span>
                </a>
            </div>
        </header>

        {{-- Mobile Drawer Navigation --}}
        <div id="mobile-admin-menu" class="hidden md:hidden bg-surface border-b border-outline-variant px-4 py-3 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-on-primary font-semibold' : 'text-secondary' }}">Dashboard</a>
            <a href="{{ route('admin.about.edit') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.about.*') ? 'bg-primary text-on-primary font-semibold' : 'text-secondary' }}">About Profile</a>
            <a href="{{ route('admin.projects.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.projects.*') ? 'bg-primary text-on-primary font-semibold' : 'text-secondary' }}">Projects</a>
            <a href="{{ route('admin.experiences.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.experiences.*') ? 'bg-primary text-on-primary font-semibold' : 'text-secondary' }}">Experience</a>
            <a href="{{ route('admin.skills.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.skills.*') ? 'bg-primary text-on-primary font-semibold' : 'text-secondary' }}">Skills</a>
            <a href="{{ route('admin.settings.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.settings.*') ? 'bg-primary text-on-primary font-semibold' : 'text-secondary' }}">CV & Settings</a>
            <form action="{{ route('admin.logout') }}" method="POST" class="pt-2 border-t border-outline-variant">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 text-sm text-error font-medium">Logout</button>
            </form>
        </div>

        {{-- Flash Alerts Container --}}
        <div class="px-4 md:px-8 pt-6">
            @if(session('success'))
                <div class="bg-[#dcfce7] border border-[#86efac] text-[#166534] px-4 py-3 rounded-xl flex items-center gap-3 mb-4 text-sm font-medium shadow-2xs">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-error-container border border-error/30 text-on-error-container px-4 py-3 rounded-xl flex items-center gap-3 mb-4 text-sm font-medium shadow-2xs">
                    <span class="material-symbols-outlined text-[20px]">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-error-container border border-error/30 text-on-error-container px-4 py-3 rounded-xl mb-4 text-sm shadow-2xs">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <span class="material-symbols-outlined text-[20px]">warning</span>
                        <span>Please correct the errors below:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Main Page Content --}}
        <main class="flex-grow p-4 md:p-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
