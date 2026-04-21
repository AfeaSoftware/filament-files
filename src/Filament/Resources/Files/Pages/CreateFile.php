<?php

declare(strict_types=1);

namespace Afea\Cms\Files\Filament\Resources\Files\Pages;

use Afea\Cms\Files\Filament\Resources\Files\FileResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFile extends CreateRecord
{
    protected static string $resource = FileResource::class;
}
