<?php

declare(strict_types=1);

namespace Afea\Cms\Files;

use Afea\Cms\Files\Console\Commands\InstallFilesCommand;
use Illuminate\Support\ServiceProvider;

final class AfeaFilamentFilesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/afea-files.php',
            'afea-files'
        );
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'afea-files');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/afea-files.php' => config_path('afea-files.php'),
            ], 'afea-files-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'afea-files-migrations');

            $this->publishes([
                __DIR__.'/../resources/lang' => $this->app->langPath('vendor/afea-files'),
            ], 'afea-files-translations');

            $this->commands([
                InstallFilesCommand::class,
            ]);
        }
    }
}
