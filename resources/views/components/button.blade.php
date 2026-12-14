@props(['href', 'arrow' => true])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'group inline-flex h-11 items-center justify-center gap-2 rounded-full bg-charcoal px-6 text-sm font-semibold text-white',
        'motion-safe:transition-[background-color,translate,scale] motion-safe:duration-150 motion-safe:ease-out',
        'hover:bg-ink motion-safe:hover:-translate-y-px',
        'motion-safe:active:translate-y-px motion-safe:active:scale-[.985] motion-safe:active:duration-[90ms]',
    ]) }}
>
    {{ $slot }}
    @if ($arrow)
        <svg class="size-4 motion-safe:transition-transform motion-safe:duration-150 motion-safe:group-hover:translate-x-[3px]" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
    @endif
</a>
