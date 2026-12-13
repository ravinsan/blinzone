<div class="bg-slate-50/70">
    <header class="border-b border-blue-100 bg-gradient-to-br from-blue-50 via-white to-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-blue-700">
                Blinzone policies
            </p>
            <h1 class="mt-3 text-3xl font-black tracking-tight text-indigo-950 sm:text-4xl">
                {{ $legalTitle }}
            </h1>
            @if(!empty($lastUpdated))
                <p class="mt-2 text-sm text-zinc-500">
                    {{ $lastUpdated }}
                </p>
            @endif
        </div>
    </header>

    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:grid-cols-[15rem_minmax(0,1fr)] lg:gap-8 lg:px-8">
        <aside class="h-fit rounded-2xl border border-blue-100 bg-white p-5 shadow-sm lg:sticky lg:top-40">
            <h2 class="text-sm font-bold text-indigo-950">On this page</h2>
            <nav aria-label="{{ $legalTitle }} sections" class="mt-3">
                <ul class="flex flex-wrap gap-2 lg:flex-col lg:gap-1">
                    @foreach($sections as $section)
                        <li>
                            <a
                                href="#{{ $section['id'] }}"
                                class="inline-flex rounded-lg px-2.5 py-2 text-sm text-zinc-600 transition hover:bg-blue-50 hover:text-blue-800 focus-visible:bg-blue-50 focus-visible:text-blue-800 lg:w-full"
                            >
                                {{ $section['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </aside>

        <article class="min-w-0 space-y-3">
            {{ $slot }}
        </article>
    </div>
</div>
