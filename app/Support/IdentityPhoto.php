<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Throwable;

class IdentityPhoto
{
    private const MIME_TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
    ];

    /**
     * Read an identity photo from the "public" disk (local or S3) and return
     * it as a data URI, so DomPDF can embed it without a local file path.
     * Returns null for an empty path or a file that cannot be read.
     */
    public static function dataUri(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        try {
            $disk = Storage::disk('public');

            if (! $disk->exists($path)) {
                return null;
            }

            $contents = $disk->get($path);
        } catch (Throwable) {
            return null;
        }

        if ($contents === null) {
            return null;
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = self::MIME_TYPES[$extension] ?? 'application/octet-stream';

        return 'data:'.$mime.';base64,'.base64_encode($contents);
    }
}
