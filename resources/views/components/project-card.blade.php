@props(['project'])

<article data-reveal class="bg-surface-container-lowest border border-outline-variant rounded-[16px] overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:border-primary hover:shadow-sm">
    <div class="h-48 w-full relative overflow-hidden bg-surface-container-low flex items-center justify-center">
        @if($project->image)
            <img src="{{ asset('storage/' . $project->image) }}" 
                 alt="{{ $project->title }}" 
                 class="object-cover w-full h-full"
                 loading="lazy">
        @else
            <div class="w-full h-full bg-surface-container-low flex flex-col items-center justify-center text-secondary">
                <span class="material-symbols-outlined text-4xl text-primary mb-1">terminal</span>
                <span class="text-label-sm font-label-sm uppercase tracking-wider text-outline">
                    {{ $project->year ?? 'Project' }}
                </span>
            </div>
        @endif

        @if($project->year)
            <span class="absolute top-3 right-3 bg-surface/90 backdrop-blur-sm border border-outline-variant text-on-surface text-label-sm font-label-sm px-2.5 py-0.5 rounded-full">
                {{ $project->year }}
            </span>
        @endif
    </div>

    <div class="p-stack-lg flex flex-col flex-grow">
        <h2 class="text-headline-sm font-headline-sm text-on-surface mb-stack-sm">
            {{ $project->title }}
        </h2>
        <div class="mb-stack-md flex-grow">
            <p data-clamp class="text-body-md font-body-md text-secondary line-clamp-4">
                {{ $project->description }}
            </p>
            <button type="button" data-dialog-open hidden aria-haspopup="dialog"
                    class="mt-2 text-primary font-label-md text-label-md hover:underline underline-offset-4 cursor-pointer">
                Selengkapnya
            </button>
        </div>

        @if(!empty($project->technologies_list))
            <div class="flex flex-wrap gap-2 mb-stack-lg">
                @foreach($project->technologies_list as $tech)
                    <span class="bg-surface-bright border border-outline-variant text-secondary font-label-sm text-label-sm px-2.5 py-1 rounded">
                        {{ $tech }}
                    </span>
                @endforeach
            </div>
        @endif

        @if($project->github_url)
            <a href="{{ $project->github_url }}" 
               target="_blank" 
               rel="noopener noreferrer" 
               class="inline-flex items-center text-primary font-label-md text-label-md hover:underline underline-offset-4 mt-auto group">
                View on GitHub
                <span class="material-symbols-outlined ml-1 text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
        @endif
    </div>

    <dialog aria-label="{{ $project->title }}"
            class="m-auto w-[calc(100%-2rem)] max-w-lg max-h-[85vh] overflow-y-auto rounded-2xl border border-outline-variant bg-surface-container-lowest p-6 text-on-surface backdrop:bg-black/50">
        <div class="flex items-start justify-between gap-4 mb-4">
            <h3 class="text-headline-sm font-headline-sm">{{ $project->title }}</h3>
            <form method="dialog">
                <button aria-label="Tutup" class="text-secondary hover:text-primary cursor-pointer">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </form>
        </div>
        <p class="text-body-md font-body-md text-secondary whitespace-pre-line leading-relaxed">{{ $project->description }}</p>
    </dialog>
</article>
