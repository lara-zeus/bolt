<?php

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Facades\Route;
use LaraZeus\Bolt\BoltPlugin;
use LaraZeus\Bolt\Models\Form;

afterEach(function () {
    Filament::setCurrentPanel(null);
    BoltPlugin::get()->routePrefix(null);
});

it('returns the unprefixed form URL when called outside a panel', function () {
    $form = Form::factory()->create();

    Filament::setCurrentPanel(null);

    expect($form->getUrl())->toBe(route('bolt.form.show', ['slug' => $form->slug]));

    BoltPlugin::get()->routePrefix('tenant.');

    expect($form->getUrl())->toBe(route('bolt.form.show', ['slug' => $form->slug]));
});

it('returns the unprefixed form URL on a panel without the bolt plugin', function () {
    $form = Form::factory()->create();

    $panel = Panel::make()->id('plain');
    Filament::setCurrentPanel($panel);

    expect($form->getUrl())->toBe(route('bolt.form.show', ['slug' => $form->slug]));
});

it('returns the unprefixed form URL on a panel when no route prefix is configured', function () {
    $form = Form::factory()->create();

    Filament::setCurrentPanel(Filament::getDefaultPanel());

    expect($form->getUrl())->toBe(route('bolt.form.show', ['slug' => $form->slug]));
});

it('prepends the plugin route name prefix on a panel', function () {
    Route::get('/tenant/{slug}', fn () => 'ok')->name('tenant.bolt.form.show');
    Route::getRoutes()->refreshNameLookups();

    $form = Form::factory()->create();

    $panel = Panel::make()
        ->id('tenant')
        ->plugins([
            BoltPlugin::make()->routePrefix('tenant.'),
        ]);
    Filament::setCurrentPanel($panel);

    expect($form->getUrl())->toBe(route('tenant.bolt.form.show', ['slug' => $form->slug]))
        ->and($form->slug_url)->toBe(route('tenant.bolt.form.show', ['slug' => $form->slug]));
});

it('evaluates a closure route name prefix on a panel', function () {
    Route::get('/tenant-closure/{slug}', fn () => 'ok')->name('tenant.bolt.form.show');
    Route::getRoutes()->refreshNameLookups();

    $form = Form::factory()->create();

    $panel = Panel::make()
        ->id('tenant-closure')
        ->plugins([
            BoltPlugin::make()->routePrefix(fn (): string => 'tenant.'),
        ]);
    Filament::setCurrentPanel($panel);

    expect($form->getUrl())->toBe(route('tenant.bolt.form.show', ['slug' => $form->slug]));
});
