<div data-service-search class="relative min-w-0 flex-1">
    <input
        id="{{ $id }}"
        type="search"
        name="q"
        value="{{ $initialValue ?? '' }}"
        required
        role="combobox"
        aria-label="Search factory and industrial services"
        aria-autocomplete="list"
        aria-expanded="false"
        aria-controls="{{ $id }}-suggestions"
        placeholder="Search factory and industrial services"
        toolparamdescription="Search keywords describing an industrial service or factory work requirement"
        class="{{ $inputClass }}"
    >
    <ul
        id="{{ $id }}-suggestions"
        data-search-suggestions
        role="listbox"
        aria-label="Service suggestions"
        class="hidden absolute inset-x-0 top-full z-30 mt-1 max-h-80 overflow-y-auto rounded-xl border border-zinc-200 bg-white py-2 shadow-xl"
    ></ul>
</div>
