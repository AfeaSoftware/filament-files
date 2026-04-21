<?php

declare(strict_types=1);

namespace Afea\Cms\Files\Filament\Resources\Files\Pages;

use Afea\Cms\Files\Filament\Resources\Files\FileResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFiles extends ListRecords
{
    protected static string $resource = FileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
