<?php

use DirectoryTree\Anonymize\AnonymizeManager;
use DirectoryTree\Anonymize\AnonymizeServiceProvider;
use Illuminate\Contracts\Foundation\Application;

it('registers the anonymize manager service as a singleton', function () {
    $app = mock(Application::class);
    $app->shouldReceive('singleton')
        ->once()
        ->with(AnonymizeManager::class, Mockery::type(Closure::class));

    (new AnonymizeServiceProvider($app))->register();
});

it('provides the anonymize manager service', function () {
    expect((new AnonymizeServiceProvider(mock(Application::class)))->provides())->toContain(AnonymizeManager::class);
});

it('keeps the initial anonymization setting when the application is cloned', function () {
    app(AnonymizeManager::class)->enable();

    $first = clone app();
    $first->instance('app', $first);
    $first->make(AnonymizeManager::class)->disable();

    $second = clone app();
    $second->instance('app', $second);

    expect($first->make(AnonymizeManager::class)->isEnabled())->toBeFalse()
        ->and($second->make(AnonymizeManager::class)->isEnabled())->toBeTrue();
});
