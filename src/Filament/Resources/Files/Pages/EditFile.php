<?php

declare(strict_types=1);

namespace Afea\Cms\Files\Filament\Resources\Files\Pages;

use Afea\Cms\Files\Filament\Resources\Files\FileResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFile extends EditRecord
{
    protected static string $resource = FileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
