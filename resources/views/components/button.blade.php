@props(['href', 'variant' => 'dark', 'arrow' => true])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'group inline-flex h-11 items-center justify-center gap-2 rounded-full px-6 text-sm font-semibold',
        'motion-safe:transition-[background-color,border-color,translate,scale] motion-safe:duration-150 motion-safe:ease-out',
        'motion-safe:hover:-translate-y-px motion-safe:active:translate-y-px motion-safe:active:scale-[.985] motion-safe:active:duration-[90ms]',
        'bg-charcoal text-white hover:bg-ink' => $variant === 'dark',
        'border border-charcoal/25 text-ink hover:border-charcoal hover:bg-surface' => $variant === 'outline',
        'bg-white text-ink hover:bg-white/85 focus-visible:outline-white' => $variant === 'light',
        'border border-white/50 text-white hover:border-white hover:bg-white/10 focus-visible:outline-white' => $variant === 'outline-light',
    ]) }}
>
    {{ $slot }}
    @if ($arrow)
        <svg class="size-4 motion-safe:transition-transform motion-safe:duration-150 motion-safe:group-hover:translate-x-[3px]" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
    @endif
</a>
