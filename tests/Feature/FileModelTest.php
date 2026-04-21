<?php

declare(strict_types=1);

use Afea\Cms\Files\Enums\FileType;
use Afea\Cms\Files\Models\File;

it('creates an upload-type record', function (): void {
    $f = File::create([
        'name' => 'Brochure',
        'group' => 'brochures',
        'type' => FileType::Upload->value,
        'is_active' => true,
        'order' => 1,
    ]);

    expect($f->fresh())
        ->name->toBe('Brochure')
        ->type->toBe(FileType::Upload)
        ->is_active->toBeTrue();
});

it('creates a link-type record with external url', function (): void {
    $f = File::create([
        'name' => 'External doc',
        'group' => 'docs',
        'type' => FileType::Link->value,
        'link' => 'https://example.com/doc.pdf',
    ]);

    expect($f->fresh())
        ->type->toBe(FileType::Link)
        ->link->toBe('https://example.com/doc.pdf');
});

it('exposes active, ordered and group scopes', function (): void {
    File::create(['name' => 'A', 'group' => 'brochures', 'type' => 'link', 'link' => 'https://a.test', 'is_active' => true, 'order' => 3]);
    File::create(['name' => 'B', 'group' => 'brochures', 'type' => 'link', 'link' => 'https://b.test', 'is_active' => true, 'order' => 1]);
    File::create(['name' => 'C', 'group' => 'other', 'type' => 'link', 'link' => 'https://c.test', 'is_active' => true, 'order' => 2]);
    File::create(['name' => 'D', 'group' => 'brochures', 'type' => 'link', 'link' => 'https://d.test', 'is_active' => false, 'order' => 0]);

    expect(File::query()->active()->inGroup('brochures')->ordered()->pluck('name')->all())
        ->toBe(['B', 'A']);
});

it('url() returns the external link for link-type records', function (): void {
    $f = File::create([
        'name' => 'Ext', 'group' => 'g', 'type' => 'link',
        'link' => 'https://example.com/x.pdf',
    ]);

    expect($f->url())->toBe('https://example.com/x.pdf');
});

it('url() returns null for upload records without media', function (): void {
    $f = File::create([
        'name' => 'Empty', 'group' => 'g', 'type' => 'upload',
    ]);

    expect($f->url())->toBeNull();
});

it('registers the configured media collection', function (): void {
    config(['afea-files.media.collection' => 'custom/files']);

    $f = File::create(['name' => 'X', 'group' => 'g', 'type' => 'upload']);

    $names = collect($f->getRegisteredMediaCollections())->pluck('name')->all();

    expect($names)->toContain('custom/files');
});
