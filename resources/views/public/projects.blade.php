@extends('layouts.app')

@section('title', 'Projects — DevPortfolio')

@section('content')
<main class="flex-grow w-full max-w-container-max mx-auto px-4 md:px-margin-desktop py-12 md:py-section-padding">
    <header data-reveal class="mb-12">
        <h1 class="text-3xl md:text-headline-lg font-headline-lg font-bold text-primary mb-3">
            PROJECTS
        </h1>
        <p class="text-lg text-secondary max-w-2xl">
            A curated selection of software development projects showcasing expertise in frontend architecture, mobile apps, and robust systems.
        </p>
    </header>

    @if($projects->isEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-12 text-center my-12">
            <span class="material-symbols-outlined text-5xl text-outline mb-3">folder_off</span>
            <h3 class="text-xl font-bold text-on-surface mb-1">No Projects Available</h3>
            <p class="text-secondary text-sm">Projects will be updated soon. Stay tuned!</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 auto-rows-fr gap-gutter">
            @foreach($projects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>
    @endif
</main>
@endsection
