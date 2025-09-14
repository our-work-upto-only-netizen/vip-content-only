<?php

use Illuminate\Support\Facades\Storage;


if (!function_exists('storj_url')) {
    function storj_url($path, $minutes = 180)
    {
        return $path ? Storage::disk('storj')->temporaryUrl($path, now()->addMinutes($minutes)) : null;
    }
}