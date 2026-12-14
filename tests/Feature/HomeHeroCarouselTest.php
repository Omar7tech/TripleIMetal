<?php

dataset('hero concepts', [
    'picker' => ['/'],
    'sliding gate' => ['/?hero=gate'],
    'expanding panels' => ['/?hero=panels'],
    'card deck' => ['/?hero=deck'],
]);

test('the home hero lists every slide title and text in order', function (string $url) {
    $this->get($url)
        ->assertOk()
        ->assertSeeInOrder([
            'Where Strength Meets Transparency',
            'Elevating Spaces with Timeless Elegance',
            'The Art of Combining Materials',
            'Beyond Protection, Architectural Beauty',
            'Turning Vision into Reality',
            'Your Trusted Metalwork Specialists',
        ])
        ->assertSee('We specialize in balcony railings, metal fencing, automated gates, and access control systems.');
})->with('hero concepts');

test('every hero concept is a labelled carousel with a pause control', function (string $url) {
    $this->get($url)
        ->assertOk()
        ->assertSee('aria-roledescription="carousel"', escape: false)
        ->assertSee('aria-label="Pause slideshow"', escape: false);
})->with('hero concepts');

test('the default home hero is the picker with one photograph, copy and thumbnail per project', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toMatch('/<h1[^>]*>/')
        ->and(substr_count($html, 'data-picker-image'))->toBe(6)
        ->and(substr_count($html, 'data-picker-copy'))->toBe(6)
        ->and(substr_count($html, 'data-picker-thumb'))->toBe(6)
        ->and($html)->toMatch('/data-picker-thumb\s+aria-current="true"\s+aria-label="Show project 1: Glass and steel"/');
});

test('the sliding gate hero is still available for comparison', function () {
    $html = $this->get('/?hero=gate')->assertOk()->getContent();

    expect($html)
        ->toContain('data-hero-gate')
        ->toMatch('/<h1[^>]*>\s*Custom steel, stainless and glass, built and installed in Houston\.\s*<\/h1>/')
        ->and(substr_count($html, 'data-gate-image'))->toBe(6)
        ->and(substr_count($html, 'data-gate-row'))->toBe(6)
        ->and($html)->toMatch('/data-gate-row\s+aria-current="true"\s+aria-label="Show project 1: Glass and steel"/');
});

test('the expanding panels hero is still available for comparison', function () {
    $html = $this->get('/?hero=panels')->assertOk()->getContent();

    expect(substr_count($html, 'data-hero-panel'))->toBe(7)
        ->and($html)->toMatch('/data-hero-panel\s+aria-current="true"\s+aria-label="Show Glass and steel"/');
});

test('the card deck hero is still available for comparison', function () {
    $html = $this->get('/?hero=deck')->assertOk()->getContent();

    expect(substr_count($html, 'aria-roledescription="slide"'))->toBe(6)
        ->and(substr_count($html, 'data-hero-dot'))->toBe(6);
});

test('every hero slide image exists in the public folder', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    preg_match_all('#src="[^"]*/(images/hero/[a-z-]+\.webp)"#', $html, $matches);

    $imagePaths = array_unique($matches[1]);

    expect($imagePaths)->toHaveCount(6);

    foreach ($imagePaths as $imagePath) {
        expect(public_path($imagePath))->toBeFile();
    }
});
