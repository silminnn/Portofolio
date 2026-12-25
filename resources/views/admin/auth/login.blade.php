<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Portfolio Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body-md antialiased min-h-screen flex items-center justify-center p-4">
    <x-theme-toggle class="fixed top-4 right-4" />
    <main class="w-full max-w-[420px] bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 md:p-8 flex flex-col gap-6 shadow-sm">
        {{-- Header --}}
        <header class="flex flex-col items-center text-center gap-2">
            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-1">
                <span class="material-symbols-outlined text-2xl">admin_panel_settings</span>
            </div>
            <h1 class="font-headline-sm text-2xl font-bold text-on-surface">Admin Access</h1>
            <p class="text-sm text-secondary">Sign in to manage your portfolio content</p>
        </header>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="bg-[#dcfce7] border border-[#86efac] text-[#166534] p-3 rounded-lg text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-error-container border border-error/30 text-on-error-container p-3 rounded-lg text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Login Form --}}
        <form action="{{ route('admin.login.submit') }}" method="POST" class="flex flex-col gap-4">
            @csrf

            {{-- Email --}}
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-on-surface" for="email">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-secondary">
                        <span class="material-symbols-outlined text-[18px]">mail</span>
                    </div>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="admin@portfolio.test" 
                           required 
                           autocomplete="email"
                           autofocus
                           class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-9 pr-3 text-sm text-on-surface placeholder-outline focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-all">
                </div>
            </div>

            {{-- Password --}}
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-on-surface" for="password">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-secondary">
                        <span class="material-symbols-outlined text-[18px]">lock</span>
                    </div>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           placeholder="••••••••" 
                           required 
                           autocomplete="current-password"
                           class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-9 pr-3 text-sm text-on-surface placeholder-outline focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-all">
                </div>
            </div>

            {{-- Remember Me --}}
            <div class="flex items-center">
                <input type="checkbox" 
                       id="remember" 
                       name="remember" 
                       class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary bg-surface cursor-pointer">
                <label for="remember" class="ml-2 block text-xs text-secondary cursor-pointer">
                    Remember me on this device
                </label>
            </div>

            {{-- Submit --}}
            <button type="submit" 
                    class="w-full bg-primary hover:bg-primary-container text-on-primary py-2.5 rounded-lg text-sm font-semibold shadow-xs transition-colors cursor-pointer active:scale-95 mt-2">
                Sign In
            </button>
        </form>

        <div class="text-center pt-2 border-t border-outline-variant">
            <a href="{{ route('home') }}" class="text-xs text-secondary hover:text-primary transition-colors">
                ← Back to public portfolio
            </a>
        </div>
    </main>
</body>
</html>
