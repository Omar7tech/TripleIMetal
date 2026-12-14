@props(['slides', 'interval' => 7000])

{{--
    Hero concept 3: the sliding gate. A fixed statement sits on top; below it a
    large photograph changes with a wipe that slides across like a gate opening,
    led by a thin bright edge. Beside it a dark panel carries the current
    project's title and text and an index of all six areas of work.
--}}
<section
    data-hero-gate
    style="--hero-interval: {{ $interval }}ms"
    aria-roledescription="carousel"
    aria-label="Featured work"
    class="wrap pt-10 pb-16 lg:pt-10"
>
    {{-- Statement --}}
    <div class="grid gap-8 lg:grid-cols-12 lg:items-end lg:gap-10">
        <div class="lg:col-span-8">
            <p class="text-xs font-semibold tracking-[0.14em] text-charcoal/70 uppercase">Triple I Metal · Houston, TX</p>
            <h1 class="mt-5 max-w-4xl text-[2.6rem] leading-[1.02] font-semibold tracking-[-0.035em] text-balance text-ink sm:text-6xl xl:text-[4rem]">
                Custom steel, stainless and glass, built and installed in Houston.
            </h1>
        </div>

        <div class="lg:col-span-4 lg:pb-2">
            <p class="max-w-sm text-base leading-relaxed text-charcoal/75 sm:text-lg">
                Staircases, railings, canopies, gates and fences, fabricated and installed for homes and businesses.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <x-button :href="route('contact')">Get a quote</x-button>
                <x-button :href="route('projects')" variant="outline" :arrow="false">View projects</x-button>
            </div>
        </div>
    </div>

    {{-- Stage --}}
    <div class="mt-10 grid gap-3 lg:mt-8 lg:grid-cols-12">
        {{-- Photograph --}}
        <div
            data-gate-stage
            class="relative aspect-[4/3] touch-pan-y overflow-hidden rounded-[22px] bg-charcoal select-none sm:aspect-[16/10] lg:col-span-8 lg:aspect-auto lg:min-h-[max(440px,calc(100svh-27rem))]"
        >
            @foreach ($slides as $slide)
                <img
                    data-gate-image
                    src="{{ asset($slide['image']) }}"
                    alt="{{ $slide['alt'] }}"
                    width="{{ $slide['width'] }}"
                    height="{{ $slide['height'] }}"
                    @if ($loop->first) fetchpriority="high" @else loading="lazy" aria-hidden="true" @endif
                    decoding="async"
                    draggable="false"
                    @class([
                        'absolute inset-0 size-full object-cover',
                        'z-[2]' => $loop->first,
                        'z-0 opacity-0' => ! $loop->first,
                    ])
                >
            @endforeach

            {{-- The gate's leading edge --}}
            <span data-gate-edge class="pointer-events-none absolute inset-y-0 left-full z-[3] w-px bg-white opacity-0 shadow-[0_0_24px_4px_rgba(255,255,255,0.55)]" aria-hidden="true"></span>
        </div>

        {{-- Panel --}}
        <div class="flex flex-col rounded-[22px] bg-ink p-6 text-white sm:p-8 lg:col-span-4 lg:p-7">
            <div class="flex items-center justify-between gap-4">
                <p class="text-sm font-semibold tabular-nums" aria-hidden="true">
                    <span data-gate-count>01</span><span class="text-white/45"> / {{ str_pad(count($slides), 2, '0', STR_PAD_LEFT) }}</span>
                </p>
                <div class="flex items-center gap-2">
                    @php($panelButtonClasses = 'grid size-11 place-items-center rounded-full border border-white/15 text-white hover:border-white/40 hover:bg-white/10 focus-visible:outline-white motion-safe:transition-colors motion-safe:active:scale-95')
                    <button type="button" data-gate-toggle aria-label="Pause slideshow" class="{{ $panelButtonClasses }}">
                        <svg data-gate-icon-pause class="size-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="3.5" y="2.5" width="3" height="11" rx="1"/><rect x="9.5" y="2.5" width="3" height="11" rx="1"/></svg>
                        <svg data-gate-icon-play class="hidden size-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4.5 2.8v10.4a.8.8 0 0 0 1.2.7l8.3-5.2a.8.8 0 0 0 0-1.4L5.7 2.1a.8.8 0 0 0-1.2.7Z"/></svg>
                    </button>
                    <button type="button" data-gate-prev aria-label="Previous project" class="{{ $panelButtonClasses }}">
                        <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 8H3M7 4 3 8l4 4"/></svg>
                    </button>
                    <button type="button" data-gate-next aria-label="Next project" class="{{ $panelButtonClasses }}">
                        <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                    </button>
                </div>
            </div>

            {{-- Current project copy --}}
            <div class="mt-6 grid">
                @foreach ($slides as $slide)
                    <div
                        data-gate-copy
                        @if ($loop->first) data-active @else aria-hidden="true" @endif
                        class="group/copy invisible col-start-1 row-start-1 data-active:visible"
                    >
                        <h2 class="overflow-hidden pb-[0.14em] text-2xl leading-[1.12] font-semibold tracking-[-0.015em] text-balance sm:text-3xl">
                            <span class="block translate-y-[105%] motion-safe:transition-transform motion-safe:duration-[800ms] motion-safe:ease-expo group-data-active/copy:translate-y-0 group-data-active/copy:delay-200 motion-reduce:translate-y-0">{{ $slide['title'] }}</span>
                        </h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-pretty text-white/70 opacity-0 motion-safe:transition-opacity motion-safe:duration-500 group-data-active/copy:opacity-100 group-data-active/copy:delay-300 motion-reduce:opacity-100">
                            {{ $slide['text'] }}
                        </p>
                    </div>
                @endforeach
            </div>

            {{-- Index --}}
            <ul class="mt-8 lg:mt-auto lg:pt-6">
                @foreach ($slides as $slide)
                    <li>
                        <button
                            type="button"
                            data-gate-row
                            @if ($loop->first) aria-current="true" @endif
                            aria-label="Show project {{ $loop->iteration }}: {{ $slide['label'] }}"
                            class="group/row relative flex h-11 w-full items-center gap-4 lg:h-10 border-t border-white/10 text-left text-sm focus-visible:outline-white"
                        >
                            <span class="absolute inset-x-0 -top-px h-px overflow-hidden" aria-hidden="true">
                                <span data-hero-progress class="block h-full origin-left bg-white"></span>
                            </span>
                            <span class="w-6 text-white/45 tabular-nums">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="font-medium text-white/60 group-hover/row:text-white group-aria-[current=true]/row:text-white motion-safe:transition-colors">{{ $slide['label'] }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <p data-gate-status class="sr-only" aria-live="off" aria-atomic="true"></p>
</section>
