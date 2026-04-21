<?php

declare(strict_types=1);

namespace Afea\Cms\Files\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum FileType: string implements HasColor, HasIcon, HasLabel
{
    case Upload = 'upload';
    case Link = 'link';

    public function getLabel(): ?string
    {
        return __('afea-files::type.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Upload => 'success',
            self::Link => 'info',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Upload => Heroicon::OutlinedArrowUpTray->value,
            self::Link => Heroicon::OutlinedLink->value,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [$case->value => (string) $case->getLabel()])
            ->all();
    }
}
