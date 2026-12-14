@php
    $navigationItems = config('site.navigation');
    $primaryPhone = config('site.phones')[0];
@endphp

{{-- Top bar --}}
<div class="hidden border-b border-line text-xs text-charcoal/70 md:block">
    <div class="mx-auto flex h-10 max-w-7xl items-center justify-between px-6">
        <a href="mailto:{{ config('site.email') }}" class="flex items-center gap-2 transition-colors hover:text-ink">
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            {{ config('site.email') }}
        </a>
        <p class="flex items-center gap-2">
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 1 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
            {{ config('site.address') }}
        </p>
    </div>
</div>

{{-- Main header --}}
<header data-site-header class="sticky top-0 z-50 bg-white transition-shadow duration-500 ease-expo data-scrolled:shadow-[-2px_3px_90px_-20px_rgba(0,0,0,0.25)]">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-8 px-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="{{ config('app.name') }} home">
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
                                'relative block px-4 py-2.5 text-xs font-bold uppercase tracking-[1px] transition-colors',
                                'after:absolute after:inset-x-0 after:bottom-0 after:mx-auto after:h-0.5 after:bg-charcoal after:transition-all after:duration-500 after:ease-expo',
                                'text-ink after:w-5' => $isActive,
                                'text-charcoal/80 after:w-0 hover:text-ink hover:after:w-5' => ! $isActive,
                            ])
                        >{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-4">
            <a href="{{ $primaryPhone['href'] }}" class="hidden text-right lg:block">
                <span class="block text-[10px] font-semibold text-steel">Call for a quote</span>
                <span class="block text-lg leading-tight font-semibold text-ink">{{ $primaryPhone['number'] }}</span>
            </a>

            <button
                type="button"
                data-menu-toggle
                aria-controls="mobile-menu"
                aria-expanded="false"
                class="-mr-2 grid size-11 place-items-center text-ink lg:hidden"
            >
                <span class="sr-only">Toggle menu</span>
                <svg data-menu-icon-open class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg data-menu-icon-close class="hidden size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <nav id="mobile-menu" aria-label="Mobile" hidden class="border-t border-line bg-white lg:hidden">
        <ul class="mx-auto flex max-w-7xl flex-col px-6 py-4">
            @foreach ($navigationItems as $item)
                @php($isActive = request()->routeIs($item['route']))
                <li>
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($isActive) aria-current="page" @endif
                        @class([
                            'block border-b border-line py-4 text-sm font-bold uppercase tracking-[1px]',
                            'text-ink' => $isActive,
                            'text-charcoal/70' => ! $isActive,
                        ])
                    >{{ $item['label'] }}</a>
                </li>
            @endforeach
        </ul>
        <div class="mx-auto flex max-w-7xl flex-col gap-1 px-6 pb-6 text-sm">
            @foreach (config('site.phones') as $phone)
                <a href="{{ $phone['href'] }}" class="font-semibold text-ink">{{ $phone['number'] }}</a>
            @endforeach
            <a href="mailto:{{ config('site.email') }}" class="text-charcoal/70">{{ config('site.email') }}</a>
        </div>
    </nav>
</header>
