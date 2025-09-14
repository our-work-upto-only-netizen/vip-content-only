<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class StorjHelper
{
    public static function getTemporaryUrl($path)
    {
        if (!$path) return null;

        return Storage::disk('storj')->temporaryUrl(
            $path,
            now()->addHours(3)
        );
    }
}
