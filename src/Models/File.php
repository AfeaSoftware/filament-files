<?php

declare(strict_types=1);

namespace Afea\Cms\Files\Models;

use Afea\Cms\Files\Enums\FileType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class File extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'group',
        'type',
        'link',
        'is_active',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'type' => FileType::class,
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    public function registerMediaCollections(): void
    {
        $collection = (string) config('afea-files.media.collection', 'file');
        $media = $this->addMediaCollection($collection)->singleFile();

        if ($disk = config('afea-files.media.disk')) {
            $media->useDisk((string) $disk);
        }
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        if ($media !== null && in_array($media->mime_type, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
            $this->addMediaConversion('webp')
                ->format('webp')
                ->nonQueued();
        }
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }

    public function scopeInGroup(Builder $query, string $group): Builder
    {
        return $query->where('group', $group);
    }

    /**
     * Resolves to the uploaded file URL for `Upload` records, or the external
     * link for `Link` records. Returns null when no source is present.
     */
    public function url(): ?string
    {
        if ($this->type === FileType::Link) {
            return $this->link;
        }

        $url = $this->getFirstMediaUrl(
            (string) config('afea-files.media.collection', 'file')
        );

        return $url !== '' ? $url : null;
    }
}
