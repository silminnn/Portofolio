@extends('layouts.app')

@section('title', 'Contact — DevPortfolio')

@section('content')
<main class="flex-grow flex flex-col justify-center items-center px-4 md:px-margin-desktop py-12 md:py-section-padding max-w-container-max mx-auto w-full">
    <div data-reveal class="w-full max-w-3xl text-center mb-12">
        <h1 class="text-3xl md:text-headline-lg font-headline-lg font-bold text-primary mb-3">
            LET'S CONNECT
        </h1>
        <p class="text-lg text-secondary">
            Have a question, project inquiry, or exciting opportunity? Reach out directly.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-4xl">
        {{-- Email Option --}}
        @if($contact && $contact->email)
            <a data-reveal href="mailto:{{ $contact->email }}" 
               class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest border border-outline-variant rounded-2xl hover:border-primary hover:shadow-md transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-primary-container transition-all">
                    <span class="material-symbols-outlined text-3xl text-primary group-hover:text-on-primary-container">mail</span>
                </div>
                <span class="text-xl font-headline-sm font-bold text-on-surface mb-1">Email</span>
                <span class="text-primary font-medium text-sm mb-2">{{ $contact->email }}</span>
                <span class="text-sm text-secondary text-center">Drop me a line anytime. I usually reply within 24 hours.</span>
            </a>
        @endif

        {{-- WhatsApp Option --}}
        @if($contact && $contact->whatsapp)
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $contact->whatsapp);
            @endphp
            <a data-reveal href="https://wa.me/{{ $cleanPhone }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest border border-outline-variant rounded-2xl hover:border-primary hover:shadow-md transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-[#25D366]/20 transition-all">
                    <span class="material-symbols-outlined text-3xl text-[#25D366]">chat</span>
                </div>
                <span class="text-xl font-headline-sm font-bold text-on-surface mb-1">WhatsApp</span>
                <span class="text-[#25D366] font-medium text-sm mb-2">{{ $contact->whatsapp }}</span>
                <span class="text-sm text-secondary text-center">Fastest way to get in touch for urgent inquiries.</span>
            </a>
        @endif

        {{-- Dynamic Social Media Cards --}}
        @foreach($socialLinks as $social)
            <a data-reveal href="{{ $social->url }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest border border-outline-variant rounded-2xl hover:border-primary hover:shadow-md transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-primary/10 transition-all">
                    @if(strtolower($social->platform) === 'github')
                        <svg class="w-7 h-7 text-on-surface group-hover:text-primary transition-colors" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"></path>
                        </svg>
                    @elseif(strtolower($social->platform) === 'linkedin')
                        <svg class="w-7 h-7 text-[#0A66C2] group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"></path>
                        </svg>
                    @elseif(strtolower($social->platform) === 'instagram')
                        <svg class="w-7 h-7 text-[#E1306C] group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"></path>
                        </svg>
                    @else
                        <span class="material-symbols-outlined text-3xl text-primary">{{ $social->icon ?: 'link' }}</span>
                    @endif
                </div>
                <span class="text-xl font-headline-sm font-bold text-on-surface mb-1">{{ $social->platform }}</span>
                <span class="text-xs text-primary font-medium mb-2 truncate max-w-[200px]">{{ $social->url }}</span>
                <span class="text-sm text-secondary text-center">Connect with me on {{ $social->platform }}.</span>
            </a>
        @endforeach
    </div>
</main>
@endsection
