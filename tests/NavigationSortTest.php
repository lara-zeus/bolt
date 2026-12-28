<?php

use LaraZeus\Bolt\BoltPlugin;
use LaraZeus\Bolt\Filament\Resources\CategoryResource;
use LaraZeus\Bolt\Filament\Resources\CollectionResource;
use LaraZeus\Bolt\Filament\Resources\FormResource;

it('preserves default navigation sort values for resources', function () {
    expect(FormResource::getNavigationSort())->toBe(1)
        ->and(CollectionResource::getNavigationSort())->toBe(3)
        ->and(CategoryResource::getNavigationSort())->toBe(4);
});

it('supports overriding navigation sort per resource via plugin', function () {
    BoltPlugin::get()->navigationSort([
        FormResource::class => 10,
        CollectionResource::class => fn (): int => 20,
        CategoryResource::class => null,
    ]);

    expect(FormResource::getNavigationSort())->toBe(10)
        ->and(CollectionResource::getNavigationSort())->toBe(20)
        ->and(CategoryResource::getNavigationSort())->toBeNull();
});

it('supports overriding navigation sort globally with an integer or closure', function () {
    BoltPlugin::get()->navigationSort(99);

    expect(FormResource::getNavigationSort())->toBe(99)
        ->and(CollectionResource::getNavigationSort())->toBe(99)
        ->and(CategoryResource::getNavigationSort())->toBe(99);

    BoltPlugin::get()->navigationSort(fn (?string $resource): int => match ($resource) {
        FormResource::class => 5,
        default => 15,
    });

    expect(FormResource::getNavigationSort())->toBe(5)
        ->and(CollectionResource::getNavigationSort())->toBe(15)
        ->and(CategoryResource::getNavigationSort())->toBe(15);
});
