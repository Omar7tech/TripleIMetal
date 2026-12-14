@php
    $navigationItems = config('site.navigation');
    $primaryPhone = config('site.phones')[0];
@endphp

<header class="sticky top-0 z-50 border-b border-line bg-white">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-8 px-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 rounded-sm" aria-label="{{ config('app.name') }} home">
            <img src="{{ asset('images/brand/logo-mark.svg') }}" alt="" class="h-10 w-auto">
            <span class="hidden h-3.5 text-charcoal sm:block [&>svg]:h-full [&>svg]:w-auto" aria-hidden="true">
                {!! file_get_contents(public_path('images/brand/logo-wordmark.svg')) !!}
            </span>
        </a>

        <nav aria-label="Main" class="hidden lg:block">
            <ul class="flex items-center">
                @foreach ($navigationItems as $item)
                    @php($isActive = request()->routeIs($item['route']))
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($isActive) aria-current="page" @endif
                            @class([
                                'relative block px-4 py-3 text-[13px] font-semibold tracking-[0.08em] uppercase',
                                'after:absolute after:inset-x-4 after:bottom-1.5 after:origin-left after:bg-current',
                                'motion-safe:transition-colors motion-safe:duration-150 motion-safe:after:transition-transform motion-safe:after:duration-150',
                                'text-ink after:h-0.5' => $isActive,
                                'text-charcoal/80 after:h-px after:scale-x-0 hover:text-ink hover:after:scale-x-100' => ! $isActive,
                            ])
                        >{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-6">
            <a href="{{ $primaryPhone['href'] }}" class="hidden rounded-sm text-right xl:block">
                <span class="block text-xs font-medium text-charcoal/70">Call us</span>
                <span class="block text-lg leading-tight font-semibold text-ink">{{ $primaryPhone['number'] }}</span>
            </a>

            <x-button :href="route('contact')" data-quote-button class="max-sm:hidden">Get a quote</x-button>

            <button
                type="button"
                data-menu-toggle
                aria-controls="mobile-menu"
                aria-expanded="false"
                class="-mr-2 grid size-11 place-items-center rounded-full text-ink hover:bg-surface lg:hidden"
            >
                <span class="sr-only">Menu</span>
                <svg data-menu-icon-open class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg data-menu-icon-close class="hidden size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <nav id="mobile-menu" aria-label="Mobile" hidden class="h-[calc(100dvh-5rem)] overflow-y-auto border-t border-line bg-white lg:hidden">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6 py-4">
            <ul class="flex flex-col">
                @foreach ($navigationItems as $item)
                    @php($isActive = request()->routeIs($item['route']))
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($isActive) aria-current="page" @endif
                            @class([
                                'flex h-14 items-center border-b border-line text-base font-semibold tracking-[0.08em] uppercase',
                                'text-ink' => $isActive,
                                'text-charcoal/70' => ! $isActive,
                            ])
                        >{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>

            <x-button :href="route('contact')" class="w-full">Get a quote</x-button>

            <div class="flex flex-col gap-1 text-base">
                @foreach (config('site.phones') as $phone)
                    <a href="{{ $phone['href'] }}" class="py-2 font-semibold text-ink">{{ $phone['number'] }}</a>
                @endforeach
                <a href="mailto:{{ config('site.email') }}" class="py-2 text-charcoal/70">{{ config('site.email') }}</a>
            </div>
        </div>
    </nav>
</header>
