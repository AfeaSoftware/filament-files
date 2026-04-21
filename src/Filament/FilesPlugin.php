<?php

declare(strict_types=1);

namespace Afea\Cms\Files\Filament;

use Afea\Cms\Core\Filament\Plugins\BaseCmsPlugin;
use Afea\Cms\Files\Filament\Resources\Files\FileResource;
use Filament\Panel;

final class FilesPlugin extends BaseCmsPlugin
{
    public function id(): string
    {
        return 'files';
    }

    public function label(): string
    {
        return 'Files';
    }

    public function installCommand(): string
    {
        return 'afea:install:files';
    }

    public function register(Panel $panel): void
    {
        $this->resources = [
            FileResource::class,
        ];

        parent::register($panel);
    }
}
