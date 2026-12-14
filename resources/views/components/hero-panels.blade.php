@props(['slides', 'interval' => 6500])

{{--
    Hero concept 2: expanding photo panels. Six photographs stand side by side
    as slim panels; the active one opens wide while the others close to slivers.
    Panels run in a row on desktop and stack as rows on phones.
--}}
<section
    data-hero-panels
    style="--hero-interval: {{ $interval }}ms"
    aria-roledescription="carousel"
    aria-label="Featured work"
    class="wrap pt-10 pb-14 lg:pt-14"
>
    <h1 class="sr-only">{{ config('app.name') }}: custom steel, stainless steel and glass fabrication in Houston</h1>

    {{-- Copy --}}
    <div class="grid gap-6 lg:grid-cols-12 lg:items-end lg:gap-10">
        <div class="lg:col-span-7">
            <p class="text-xs font-semibold tracking-[0.14em] text-charcoal/70 uppercase">Steel, stainless and glass · Houston</p>

            <div class="mt-5 grid">
                @foreach ($slides as $slide)
                    <h2
                        data-hero-copy
                        @if ($loop->first) data-active @else aria-hidden="true" @endif
                        class="group/copy invisible col-start-1 row-start-1 overflow-hidden pb-[0.14em] text-4xl leading-[1.06] font-semibold tracking-[-0.025em] text-balance text-ink data-active:visible sm:text-5xl xl:text-6xl"
                    >
                        <span class="block translate-y-[105%] motion-safe:transition-transform motion-safe:duration-[800ms] motion-safe:ease-expo group-data-active/copy:translate-y-0 group-data-active/copy:delay-100 motion-reduce:translate-y-0">{{ $slide['title'] }}</span>
                    </h2>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="grid">
                @foreach ($slides as $slide)
                    <p
                        data-hero-copy
                        @if ($loop->first) data-active @else aria-hidden="true" @endif
                        class="invisible col-start-1 row-start-1 max-w-md text-base leading-relaxed text-pretty text-charcoal/75 opacity-0 data-active:visible data-active:opacity-100 sm:text-lg motion-safe:transition-opacity motion-safe:duration-500 motion-safe:data-active:delay-200"
                    >{{ $slide['text'] }}</p>
                @endforeach
            </div>

            <div class="mt-7 flex flex-wrap items-center gap-3">
                <x-button :href="route('contact')">Get a quote</x-button>
                <x-button :href="route('projects')" variant="outline" :arrow="false">View projects</x-button>
                <button
                    type="button"
                    data-hero-toggle
                    aria-label="Pause slideshow"
                    class="ml-auto grid size-11 place-items-center rounded-full border border-line text-ink hover:border-charcoal/30 hover:bg-surface motion-safe:transition-colors motion-safe:active:scale-95"
                >
                    <svg data-hero-icon-pause class="size-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="3.5" y="2.5" width="3" height="11" rx="1"/><rect x="9.5" y="2.5" width="3" height="11" rx="1"/></svg>
                    <svg data-hero-icon-play class="hidden size-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4.5 2.8v10.4a.8.8 0 0 0 1.2.7l8.3-5.2a.8.8 0 0 0 0-1.4L5.7 2.1a.8.8 0 0 0-1.2.7Z"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Panels --}}
    <div data-hero-track class="mt-10 flex h-[540px] flex-col gap-2 lg:mt-12 lg:h-[min(58svh,560px)] lg:min-h-[440px] lg:flex-row lg:gap-3">
        @foreach ($slides as $slide)
            <button
                type="button"
                data-hero-panel
                @if ($loop->first) aria-current="true" @endif
                aria-label="Show {{ $slide['label'] }}"
                class="hero-panel group/panel relative min-h-0 min-w-0 overflow-hidden rounded-[18px] bg-charcoal text-left lg:rounded-[22px]"
            >
                <img
                    src="{{ asset($slide['image']) }}"
                    alt="{{ $slide['alt'] }}"
                    width="{{ $slide['width'] }}"
                    height="{{ $slide['height'] }}"
                    @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                    decoding="async"
                    draggable="false"
                    class="absolute inset-0 size-full object-cover"
                >

                {{-- Closed: darkened, label reads along the sliver --}}
                <span class="hero-panel-shade absolute inset-0 bg-ink/55 group-hover/panel:bg-ink/40" aria-hidden="true"></span>
                <span class="hero-panel-closed absolute inset-0 flex items-center justify-between gap-3 px-5 text-white lg:flex-col lg:justify-between lg:px-0 lg:py-6" aria-hidden="true">
                    <span class="text-xs font-semibold tabular-nums text-white/70">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="truncate text-sm font-semibold tracking-[0.08em] uppercase lg:rotate-180 lg:[writing-mode:vertical-rl]">{{ $slide['label'] }}</span>
                </span>

                {{-- Open: label and progress along the bottom --}}
                <span class="hero-panel-open pointer-events-none absolute inset-x-0 bottom-0 bg-linear-to-t from-black/60 to-black/0 px-5 pt-16 pb-5 sm:px-6 sm:pb-6" aria-hidden="true">
                    <span class="flex items-center gap-3 text-sm font-semibold tracking-[0.08em] text-white uppercase">
                        <span class="tabular-nums text-white/70">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        {{ $slide['label'] }}
                    </span>
                    <span class="mt-4 block h-0.5 overflow-hidden rounded-full bg-white/25">
                        <span data-hero-progress class="block h-full origin-left bg-white"></span>
                    </span>
                </span>
            </button>
        @endforeach
    </div>

    <p data-hero-status class="sr-only" aria-live="off" aria-atomic="true"></p>
</section>
