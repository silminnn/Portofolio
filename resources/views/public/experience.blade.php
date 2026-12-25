@extends('layouts.app')

@section('title', 'Experience — DevPortfolio')

@section('content')
<main class="flex-grow max-w-container-max mx-auto w-full px-4 md:px-margin-desktop py-12 md:py-section-padding">
    <header data-reveal class="mb-12 text-left">
        <h1 class="text-3xl md:text-headline-lg font-headline-lg font-bold text-primary mb-3">
            EXPERIENCE
        </h1>
        <p class="text-lg text-secondary max-w-2xl">
            A professional timeline detailing key roles, leadership, and achievements across various organizations.
        </p>
    </header>

    @if($experiences->isEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-12 text-center my-12">
            <span class="material-symbols-outlined text-5xl text-outline mb-3">work_off</span>
            <h3 class="text-xl font-bold text-on-surface mb-1">No Experiences Listed</h3>
            <p class="text-secondary text-sm">Experience entries will appear here once added in the admin panel.</p>
        </div>
    @else
        <div data-timeline class="relative border-l-2 border-outline-variant ml-4 md:ml-8 pl-6 md:pl-12 space-y-10">
            <span data-timeline-progress aria-hidden="true" class="absolute -left-0.5 top-0 h-full w-0.5 bg-primary origin-top !mt-0" style="transform: scaleY(0)"></span>
            @foreach($experiences as $experience)
                <x-experience-card :experience="$experience" />
            @endforeach
        </div>
    @endif
</main>
@endsection
