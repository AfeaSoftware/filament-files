<?php

declare(strict_types=1);

use Afea\Cms\Files\Models\File;

return [

    /*
    |--------------------------------------------------------------------------
    | Models
    |--------------------------------------------------------------------------
    */

    'models' => [
        'file' => File::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Media
    |--------------------------------------------------------------------------
    |
    | Single-file collection per record. Set `disk` to whichever filesystem
    | is appropriate — public for downloadable attachments, s3/private for
    | gated documents.
    |
    */

    'media' => [
        'disk' => env('AFEA_FILES_DISK', null),
        'collection' => 'file',
        'preserve_filenames' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Filament
    |--------------------------------------------------------------------------
    */

    'filament' => [
        'navigation_group' => 'Media',
        'navigation_sort' => 10,
    ],

];
