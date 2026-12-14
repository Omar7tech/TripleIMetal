@php
    $heroSlides = [
        [
            'label' => 'Glass and steel',
            'title' => 'Where Strength Meets Transparency',
            'text' => 'Precision-crafted stainless steel and glass solutions that elevate modern architecture.',
            'image' => 'images/hero/glass-walkway.webp',
            'alt' => 'Arched stainless steel and glass walkway over a glass staircase',
            'width' => 1079,
            'height' => 606,
        ],
        [
            'label' => 'Staircases',
            'title' => 'Elevating Spaces with Timeless Elegance',
            'text' => 'Custom steel staircases and black glass railings that bring sophistication to Houston’s modern architecture.',
            'image' => 'images/hero/steel-staircase.webp',
            'alt' => 'White steel staircase with black glass railings in a bright lobby',
            'width' => 1079,
            'height' => 598,
        ],
        [
            'label' => 'Mixed materials',
            'title' => 'The Art of Combining Materials',
            'text' => 'Steel, wood, glass, and stainless steel in perfect harmony, crafted with elegance and precision.',
            'image' => 'images/hero/wood-glass-stairs.webp',
            'alt' => 'Wooden stair treads on a steel frame with glass panels and stainless handrails',
            'width' => 1079,
            'height' => 605,
        ],
        [
            'label' => 'Metal canopies',
            'title' => 'Beyond Protection, Architectural Beauty',
            'text' => 'Custom metal canopies designed to enhance the beauty and character of modern buildings.',
            'image' => 'images/hero/metal-canopy.webp',
            'alt' => 'Black metal canopy running along a brick and stucco storefront',
            'width' => 1280,
            'height' => 720,
        ],
        [
            'label' => 'Glass canopies',
            'title' => 'Turning Vision into Reality',
            'text' => 'Innovative steel and glass canopies that transform architectural imagination into reality.',
            'image' => 'images/hero/glass-canopy.webp',
            'alt' => 'Sculptural canopy of round stainless steel rings holding glass discs',
            'width' => 1079,
            'height' => 605,
        ],
        [
            'label' => 'Railings and gates',
            'title' => 'Your Trusted Metalwork Specialists',
            'text' => 'We specialize in balcony railings, metal fencing, automated gates, and access control systems.',
            'image' => 'images/hero/railings-gates.webp',
            'alt' => 'Automated sliding metal gate, a black balcony railing and a black metal fence',
            'width' => 1079,
            'height' => 524,
        ],
    ];
@endphp

<x-layouts.app title="Home">
    {{-- Hero concepts: the picker by default; /?hero=gate, /?hero=panels and /?hero=deck keep the earlier ones for comparison --}}
    @switch (request()->query('hero'))
        @case('deck')
            <x-hero-carousel :slides="$heroSlides" />
            @break
        @case('panels')
            <x-hero-panels :slides="$heroSlides" />
            @break
        @case('gate')
            <x-hero-gate :slides="$heroSlides" />
            @break
        @default
            <x-hero-picker :slides="$heroSlides" />
    @endswitch
</x-layouts.app>
