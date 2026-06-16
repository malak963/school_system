<?php

use Illuminate\Support\Facades\Route;

it('uses valid routes in the navigation config', function () {
    $navigation = config('nav');

    expect($navigation['brand']['name'])->toBe('School Management')
        ->and($navigation['sidebar']['items'])->not->toBeEmpty()
        ->and($navigation['user_menu'])->not->toBeEmpty();

    foreach ($navigation['sidebar']['items'] as $item) {
        expect(Route::has($item['route']))->toBeTrue("Missing sidebar route [{$item['route']}].");
        expect($item)->toHaveKeys([
            'label',
            'description',
            'route',
            'active',
            'icon',
        ]);
    }

    foreach ($navigation['user_menu'] as $item) {
        expect(Route::has($item['route']))->toBeTrue("Missing user menu route [{$item['route']}].");
    }
});
