<?php

dataset('pages', [
    'home' => ['home', '/', 'Home'],
    'about' => ['about', '/about', 'About'],
    'services' => ['services', '/services', 'Services'],
    'projects' => ['projects', '/projects', 'Projects'],
    'contact' => ['contact', '/contact', 'Contact'],
]);

test('each page route resolves to its url', function (string $routeName, string $path) {
    expect(route($routeName, absolute: false))->toBe($path);
})->with('pages');

test('each page renders with the main navigation', function (string $routeName, string $path, string $label) {
    $response = $this->get(route($routeName));

    $response->assertOk()
        ->assertSeeInOrder(['Home', 'About', 'Services', 'Projects', 'Contact'])
        ->assertSee($label.' | '.config('app.name'), escape: false);
})->with('pages');

test('the current page link is marked as active', function (string $routeName, string $path, string $label) {
    $response = $this->get(route($routeName));

    $html = $response->getContent();
    $activeLinkPattern = '/href="'.preg_quote(route($routeName), '/').'"\s+aria-current="page"/';

    expect(preg_match_all($activeLinkPattern, $html))->toBe(2)
        ->and(substr_count($html, 'aria-current="page"'))->toBe(2);
})->with('pages');

test('the header shows the phone number and a quote button linking to contact', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee(config('site.phones')[0]['number'])
        ->assertSee('Get a quote');

    expect($response->getContent())
        ->toMatch('/<a\s+href="'.preg_quote(route('contact'), '/').'"[^>]*data-quote-button/');
});

test('every page starts with a skip link to the main content', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertSeeInOrder(['href="#main"', 'Skip to content', '<header', 'id="main"'], escape: false);
})->with('pages');

test('every page has a floating whatsapp button', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertSee(config('site.whatsapp').'?text=', escape: false)
        ->assertSee('Chat with us on WhatsApp');
})->with('pages');
