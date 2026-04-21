<?php

declare(strict_types=1);

use Afea\Cms\Files\Enums\FileType;

it('exposes two cases', function (): void {
    expect(FileType::cases())->toHaveCount(2);
});

it('maps each case to a color and an icon', function (): void {
    expect(FileType::Upload->getColor())->toBe('success')
        ->and(FileType::Link->getColor())->toBe('info')
        ->and(FileType::Upload->getIcon())->toBeString()
        ->and(FileType::Link->getIcon())->toBeString();
});

it('returns a value=>label option map', function (): void {
    $options = FileType::options();

    expect($options)->toHaveCount(2)
        ->and(array_keys($options))->toBe(['upload', 'link']);
});
