@props(['slides', 'interval' => 6000])

{{--
    Hero concept 4: the picker. One large photograph carries the current title,
    text and buttons; the six photographs sit beside it (below it on small
    screens) to choose from, and the selection moves on by itself.
--}}
<section
    data-hero-picker
    style="--hero-interval: {{ $interval }}ms"
    aria-roledescription="carousel"
    aria-label="Featured work"
    class="wrap pt-4 pb-12 lg:pt-6 lg:pb-16"
>
    <h1 class="sr-only">Custom steel, stainless and glass, built and installed in Houston</h1>

    <div class="grid gap-3 lg:h-[clamp(34rem,calc(100svh-8rem),50rem)] lg:grid-cols-[minmax(0,1fr)_15rem] xl:grid-cols-[minmax(0,1fr)_16.5rem]">
        {{-- Photograph with the copy on it --}}
        <div
            data-picker-stage
            class="relative isolate flex min-h-[max(30rem,calc(100svh-15rem))] touch-pan-y flex-col justify-end overflow-hidden rounded-[22px] bg-charcoal text-white md:min-h-[36rem] lg:min-h-0"
        >
            @foreach ($slides as $slide)
                <img
                    data-picker-image
                    src="{{ asset($slide['image']) }}"
                    alt="{{ $slide['alt'] }}"
                    width="{{ $slide['width'] }}"
                    height="{{ $slide['height'] }}"
                    @if ($loop->first) fetchpriority="high" @else aria-hidden="true" @endif
                    decoding="async"
                    draggable="false"
                    @class([
                        'absolute inset-0 -z-20 size-full object-cover select-none',
                        'opacity-0' => ! $loop->first,
                    ])
                >
            @endforeach

            {{-- Keeps the copy readable on bright photographs --}}
            <div class="pointer-events-none absolute inset-0 -z-10 bg-linear-to-t from-black/85 via-black/45 via-45% to-black/5 to-85%" aria-hidden="true"></div>

            <div class="p-6 sm:p-9 lg:p-11">
                <div class="grid items-end">
                    @foreach ($slides as $slide)
                        <div
                            data-picker-copy
                            @if ($loop->first) data-active @else aria-hidden="true" @endif
                            class="invisible col-start-1 row-start-1 max-w-2xl opacity-0 data-active:visible data-active:opacity-100 motion-safe:translate-y-4 motion-safe:transition-[opacity,translate,visibility] motion-safe:duration-200 motion-safe:data-active:translate-y-0 motion-safe:data-active:delay-300 motion-safe:data-active:duration-700 motion-safe:data-active:ease-expo"
                        >
                            <h2 class="text-[2.1rem] leading-[1.06] font-semibold tracking-[-0.025em] text-balance sm:text-5xl xl:text-[3.5rem]">{{ $slide['title'] }}</h2>
                            <p class="mt-4 max-w-xl text-base leading-relaxed text-pretty text-white/85 sm:text-lg">{{ $slide['text'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <x-button :href="route('contact')" variant="light">Get a quote</x-button>
                    <x-button :href="route('projects')" variant="outline-light" :arrow="false">View projects</x-button>
                </div>
            </div>

            <button
                type="button"
                data-picker-toggle
                aria-label="Pause slideshow"
                class="absolute top-4 right-4 grid size-11 place-items-center rounded-full bg-black/45 text-white hover:bg-black/65 focus-visible:outline-white motion-safe:transition-colors motion-safe:active:scale-95 sm:top-5 sm:right-5"
            >
                <svg data-picker-icon-pause class="size-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="3.5" y="2.5" width="3" height="11" rx="1"/><rect x="9.5" y="2.5" width="3" height="11" rx="1"/></svg>
                <svg data-picker-icon-play class="hidden size-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4.5 2.8v10.4a.8.8 0 0 0 1.2.7l8.3-5.2a.8.8 0 0 0 0-1.4L5.7 2.1a.8.8 0 0 0-1.2.7Z"/></svg>
            </button>
        </div>

        {{-- Photographs to choose from --}}
        <ul
            data-picker-list
            class="relative -mx-6 flex gap-2.5 overflow-x-auto px-6 py-1 [scrollbar-width:none] lg:mx-0 lg:min-h-0 lg:flex-col lg:overflow-visible lg:p-0"
        >
            @foreach ($slides as $slide)
                <li class="w-36 shrink-0 md:w-auto md:flex-1 lg:min-h-0">
                    <button
                        type="button"
                        data-picker-thumb
                        @if ($loop->first) aria-current="true" @endif
                        aria-label="Show project {{ $loop->iteration }}: {{ $slide['label'] }}"
                        class="group/thumb relative isolate block h-24 w-full overflow-hidden rounded-[14px] bg-charcoal text-left text-white lg:h-full"
                    >
                        <img
                            src="{{ asset($slide['image']) }}"
                            alt=""
                            width="{{ $slide['width'] }}"
                            height="{{ $slide['height'] }}"
                            decoding="async"
                            draggable="false"
                            class="absolute inset-0 -z-20 size-full object-cover motion-safe:transition-[scale] motion-safe:duration-700 motion-safe:ease-expo motion-safe:group-hover/thumb:scale-105"
                        >
                        <span class="absolute inset-0 -z-10 bg-black/45 group-hover/thumb:bg-black/20 group-aria-[current=true]/thumb:bg-transparent motion-safe:transition-colors motion-safe:duration-300" aria-hidden="true"></span>
                        <span class="absolute inset-x-0 bottom-0 -z-10 h-2/3 bg-linear-to-t from-black/80 to-transparent" aria-hidden="true"></span>
                        <span class="absolute inset-x-3.5 bottom-3 text-sm leading-tight font-medium md:max-lg:text-xs">{{ $slide['label'] }}</span>
                        <span class="absolute inset-x-0 bottom-0 h-1 overflow-hidden bg-white/30 opacity-0 group-aria-[current=true]/thumb:opacity-100" aria-hidden="true">
                            <span data-hero-progress class="block h-full origin-left bg-white"></span>
                        </span>
                    </button>
                </li>
            @endforeach
        </ul>
    </div>

    <p data-picker-status class="sr-only" aria-live="off" aria-atomic="true"></p>
</section>
