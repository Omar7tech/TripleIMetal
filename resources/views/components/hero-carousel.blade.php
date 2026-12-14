@props(['slides', 'interval' => 6500])

@php
    $controlButtonClasses = 'grid size-11 place-items-center rounded-full border border-line text-ink hover:border-charcoal/30 hover:bg-surface motion-safe:transition-colors motion-safe:active:scale-95';
@endphp

<section
    data-hero-carousel
    style="--hero-interval: {{ $interval }}ms"
    aria-roledescription="carousel"
    aria-label="Featured work"
    class="overflow-hidden"
>
    <h1 class="sr-only">{{ config('app.name') }}: custom steel, stainless steel and glass fabrication in Houston</h1>

    <div class="wrap grid items-center gap-12 pt-8 pb-14 lg:min-h-[calc(100svh-5rem)] lg:grid-cols-12 lg:gap-10 lg:py-14">
        {{-- Card deck --}}
        <div class="lg:order-2 lg:col-span-7">
            <div class="pt-5 pr-5 sm:pt-8 sm:pr-8 lg:pt-12 lg:pr-12">
                <div data-hero-deck class="relative aspect-[16/11] touch-pan-y select-none">
                    @foreach ($slides as $slide)
                        <figure
                            data-hero-card
                            data-stack="{{ $loop->index < 3 ? $loop->index : 'hidden' }}"
                            role="group"
                            aria-roledescription="slide"
                            aria-label="{{ $loop->iteration }} of {{ count($slides) }}: {{ $slide['label'] }}"
                            @unless ($loop->first) aria-hidden="true" @endunless
                            class="hero-card absolute inset-0 overflow-hidden rounded-[22px] bg-charcoal shadow-[0_24px_48px_-20px_rgba(21,21,21,0.4)]"
                        >
                            <img
                                src="{{ asset($slide['image']) }}"
                                alt="{{ $slide['alt'] }}"
                                width="{{ $slide['width'] }}"
                                height="{{ $slide['height'] }}"
                                @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                decoding="async"
                                draggable="false"
                                class="size-full object-cover"
                            >
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Copy --}}
        <div class="lg:order-1 lg:col-span-5">
            <p class="text-xs font-semibold tracking-[0.14em] text-charcoal/70 uppercase">Steel, stainless and glass · Houston</p>

            <div class="mt-5 grid">
                @foreach ($slides as $slide)
                    <div
                        data-hero-copy
                        @if ($loop->first) data-active @else aria-hidden="true" @endif
                        class="group/copy invisible col-start-1 row-start-1 data-active:visible"
                    >
                        <h2 class="overflow-hidden pb-[0.14em] text-4xl leading-[1.06] font-semibold tracking-[-0.025em] text-balance text-ink sm:text-5xl xl:text-[3.5rem]">
                            <span class="block translate-y-[105%] motion-safe:transition-transform motion-safe:duration-[800ms] motion-safe:ease-expo group-data-active/copy:translate-y-0 group-data-active/copy:delay-100 motion-reduce:translate-y-0">{{ $slide['title'] }}</span>
                        </h2>
                        <p class="mt-5 max-w-md text-base leading-relaxed text-pretty text-charcoal/75 opacity-0 sm:text-lg motion-safe:transition-opacity motion-safe:duration-500 group-data-active/copy:opacity-100 group-data-active/copy:delay-200 motion-reduce:opacity-100">
                            {{ $slide['text'] }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <x-button :href="route('contact')">Get a quote</x-button>
                <x-button :href="route('projects')" variant="outline" :arrow="false">View projects</x-button>
            </div>

            {{-- Progress: the current segment fills over one interval and drives autoplay --}}
            <div class="mt-12">
                <div class="grid grid-cols-6 gap-1.5">
                    @foreach ($slides as $slide)
                        <button
                            type="button"
                            data-hero-dot
                            @if ($loop->first) aria-current="true" @endif
                            aria-label="Show slide {{ $loop->iteration }}: {{ $slide['label'] }}"
                            class="group/dot flex h-11 items-center"
                        >
                            <span class="relative block h-0.5 w-full overflow-hidden rounded-full bg-line motion-safe:transition-colors group-hover/dot:bg-charcoal/25">
                                <span data-hero-progress class="absolute inset-0 origin-left bg-charcoal"></span>
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="flex items-center justify-between gap-4 max-lg:flex-row-reverse">
                    <p class="flex min-w-0 items-baseline gap-3 text-sm" aria-hidden="true">
                        <span class="font-semibold text-ink tabular-nums"><span data-hero-count>01</span><span class="text-charcoal/40"> / {{ str_pad(count($slides), 2, '0', STR_PAD_LEFT) }}</span></span>
                        <span data-hero-label class="truncate text-charcoal/70">{{ $slides[0]['label'] }}</span>
                    </p>

                    <div class="flex shrink-0 items-center gap-2">
                        <button type="button" data-hero-toggle aria-label="Pause slideshow" class="{{ $controlButtonClasses }}">
                            <svg data-hero-icon-pause class="size-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="3.5" y="2.5" width="3" height="11" rx="1"/><rect x="9.5" y="2.5" width="3" height="11" rx="1"/></svg>
                            <svg data-hero-icon-play class="hidden size-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4.5 2.8v10.4a.8.8 0 0 0 1.2.7l8.3-5.2a.8.8 0 0 0 0-1.4L5.7 2.1a.8.8 0 0 0-1.2.7Z"/></svg>
                        </button>
                        <button type="button" data-hero-prev aria-label="Previous slide" class="{{ $controlButtonClasses }}">
                            <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 8H3M7 4 3 8l4 4"/></svg>
                        </button>
                        <button type="button" data-hero-next aria-label="Next slide" class="{{ $controlButtonClasses }}">
                            <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <p data-hero-status class="sr-only" aria-live="off" aria-atomic="true"></p>
</section>
