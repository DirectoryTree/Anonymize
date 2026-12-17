<?php

namespace DirectoryTree\Anonymize;

use Faker\Factory;
use Faker\Generator;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use Laravel\Octane\Events\RequestReceived;
use Laravel\Octane\Events\TaskReceived;
use Laravel\Octane\Events\TickReceived;

class AnonymizeServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(AnonymizeManager::class, static fn (Application $app): AnonymizeManager => (
            new AnonymizeManager($app->bound(Generator::class) ? $app->make(Generator::class) : Factory::create())
        ));
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        $this->registerOctaneListeners();
    }

    /**
     * Give each Octane operation its own copy of the manager resolved during boot.
     */
    protected function registerOctaneListeners(): void
    {
        $this->app['events']->listen(
            [RequestReceived::class, TaskReceived::class, TickReceived::class],
            static function (RequestReceived|TaskReceived|TickReceived $event): void {
                if ($event->app->resolved(AnonymizeManager::class)) {
                    $event->sandbox->instance(AnonymizeManager::class, clone $event->app->make(AnonymizeManager::class));
                }
            }
        );
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [AnonymizeManager::class];
    }
}
