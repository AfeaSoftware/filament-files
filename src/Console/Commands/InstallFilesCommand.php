<?php

declare(strict_types=1);

namespace Afea\Cms\Files\Console\Commands;

use Illuminate\Console\Command;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\info;
use function Laravel\Prompts\warning;

final class InstallFilesCommand extends Command
{
    protected $signature = 'afea:install:files
                            {--force : Overwrite existing configuration files}
                            {--no-migrate : Skip running database migrations}';

    protected $description = 'Publish and install the Afea Filament Files module.';

    public function handle(): int
    {
        info('Installing afea/filament-files...');

        $this->publishConfig();
        $this->publishTranslations();

        if (! $this->option('no-migrate')) {
            $this->runMigrations();
        }

        $this->announceNextSteps();

        info('Files module installed.');

        return self::SUCCESS;
    }

    private function publishConfig(): void
    {
        $configPath = config_path('afea-files.php');
        $force = (bool) $this->option('force');

        if (file_exists($configPath) && ! $force) {
            warning('config/afea-files.php already exists — skipped. Use --force to overwrite.');

            return;
        }

        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-files-config',
            '--force' => $force,
        ]);

        info('Published config/afea-files.php.');
    }

    private function publishTranslations(): void
    {
        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-files-translations',
            '--force' => (bool) $this->option('force'),
        ]);

        info('Published translations.');
    }

    private function runMigrations(): void
    {
        if (! confirm('Run files migrations now?', default: true)) {
            warning('Skipped migrations. Run `php artisan migrate` later.');

            return;
        }

        $this->call('migrate', ['--force' => true]);
    }

    private function announceNextSteps(): void
    {
        $this->newLine();
        $this->line('  Next steps:');
        $this->line('    1. Register the plugin in your Filament panel:');
        $this->line('       ->plugin(\\Afea\\Cms\\Files\\Filament\\FilesPlugin::make())');
        $this->line('    2. Query files by group on the front-end:');
        $this->line('       File::active()->inGroup(\'brochures\')->ordered()->get();');
        $this->newLine();
    }
}
