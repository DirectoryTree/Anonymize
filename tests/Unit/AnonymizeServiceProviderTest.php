<?php

use DirectoryTree\Anonymize\AnonymizeManager;
use DirectoryTree\Anonymize\AnonymizeServiceProvider;
use Illuminate\Contracts\Foundation\Application;

it('limits anonymization to the current scope', function () {
    app(AnonymizeManager::class)->enable();

    expect(app(AnonymizeManager::class)->isEnabled())->toBeTrue();

    app()->forgetScopedInstances();

    expect(app(AnonymizeManager::class)->isEnabled())->toBeFalse();
});

it('provides the anonymize manager service', function () {
    expect((new AnonymizeServiceProvider(mock(Application::class)))->provides())->toContain(AnonymizeManager::class);
});

it('applies the default anonymization setting in each scope', function () {
    app()->resolving(AnonymizeManager::class, function (AnonymizeManager $manager) {
        $manager->enable();
    });

    app(AnonymizeManager::class)->disable();

    expect(app(AnonymizeManager::class)->isEnabled())->toBeFalse();

    app()->forgetScopedInstances();

    expect(app(AnonymizeManager::class)->isEnabled())->toBeTrue();
});
