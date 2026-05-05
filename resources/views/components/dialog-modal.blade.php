@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="px-6 py-4 border-b border-[var(--color-border-glass)]">
        <div class="text-lg font-bold text-[var(--color-text-primary)]">
            {{ $title }}
        </div>

        <div class="mt-4 text-sm text-[var(--color-text-muted)]">
            {{ $content }}
        </div>
    </div>

    <div class="flex flex-row justify-end px-6 py-4 text-end" style="background:var(--color-bg-glass)">
        {{ $footer }}
    </div>
</x-modal>
