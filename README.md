# afea/filament-files

File manager module for the Afea Filament CMS package ecosystem.

Ships:

- `File` model — unified listing of uploaded files (Spatie media) and external URLs
- `FileType` enum (`Upload` / `Link`) with label + color + icon
- Reorderable Filament v4 `FileResource` with a type-aware form (upload OR link, never both)
- `FilesPlugin` + `afea:install:files`

## Installation

```bash
composer require afea/filament-files
php artisan afea:install:files
```

Register in `AdminPanelProvider`:

```php
->plugin(\Afea\Cms\Files\Filament\FilesPlugin::make())
```

## Three common scenarios

### 1. Render a group of files on a Blade page

```php
use Afea\Cms\Files\Models\File;

$brochures = File::query()->active()->inGroup('brochures')->ordered()->get();

// each file resolves to either a media URL or an external link
foreach ($brochures as $file) {
    $file->url(); // string|null
}
```

### 2. Store uploads on a private disk

```env
AFEA_FILES_DISK=s3
```

The `$file->url()` helper keeps working — Spatie returns the disk's public URL. For signed/temporary URLs, call `$file->getFirstMedia('file')?->getTemporaryUrl(...)`.

### 3. Group arbitrary external links alongside uploads

Create `File` records with `type = link` pointing at external PDFs or Google Drive sharing links — they'll appear in the same group alongside uploaded files.
