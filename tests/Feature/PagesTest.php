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

test('the header shows the company contact details', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(config('site.email'))
        ->assertSee(config('site.phones')[0]['number']);
});
