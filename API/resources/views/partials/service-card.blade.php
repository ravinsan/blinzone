<article class="min-w-0">
    <a
        href="{{ route('services.show', ['serviceSlug' => $service->slug ?? $service->id]) }}"
        aria-label="View details for {{ $service->name }}"
        class="group block rounded-xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600"
    >
        <div class="relative aspect-[1.15] overflow-hidden rounded-xl bg-zinc-100">
            @if(!empty($service->image))
                <img
                    src="{{ $service->image }}"
                    alt="{{ $service->name }}"
                    loading="lazy"
                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                >
            @else
                <div aria-hidden="true" class="h-full w-full bg-gradient-to-br from-blue-100 to-indigo-100"></div>
            @endif
        </div>
        <div class="pt-3">
            @if(!empty($service->subcategory))
                <p class="text-xs font-medium text-blue-700">
                    {{ $service->subcategory }}
                </p>
            @endif
            <h3 class="mt-1 text-sm font-bold leading-5 text-[lab(11_5.92_-30.18)] transition group-hover:text-blue-700 sm:text-base">
                {{ $service->name }}
            </h3>
        </div>
    </a>
</article>
