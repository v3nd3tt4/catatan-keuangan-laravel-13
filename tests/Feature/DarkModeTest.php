<?php

use App\Models\User;

test('login page includes dark mode initialization and toggle', function () {
    $html = $this->get(route('login'))->assertOk()->getContent();

    expect($html)
        ->toContain("localStorage.getItem('theme')")
        ->toContain('$store.theme.toggle()')
        ->toContain('dark:bg-gray-950')
        ->toContain('dark:bg-gray-900');
});

test('welcome page includes dark mode initialization and toggle', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)
        ->toContain("localStorage.getItem('theme')")
        ->toContain('$store.theme.toggle()')
        ->toContain('dark:bg-gray-950');
});

test('authenticated app layout includes dark mode initialization and toggle', function () {
    $user = User::factory()->create();

    $html = $this->actingAs($user)->get(route('dashboard'))->assertOk()->getContent();

    expect($html)
        ->toContain("localStorage.getItem('theme')")
        ->toContain('$store.theme.toggle()')
        ->toContain('dark:bg-gray-950')
        ->toContain('dark:bg-gray-900');
});
