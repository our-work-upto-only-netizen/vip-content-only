<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VideoStreamController extends Controller
{
    public function stream($path)
    {
        $disk = Storage::disk('wasabi');
        
        if (!$disk->exists($path)) {
            abort(404);
        }

        $mimeType = $disk->mimeType($path);
        $size = $disk->size($path);
        $stream = $disk->readStream($path);

        return new StreamedResponse(
            function () use ($stream) {
                fpassthru($stream);
            },
            200,
            [
                'Content-Type' => $mimeType,
                'Content-Length' => $size,
                'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
                'Accept-Ranges' => 'bytes',
            ]
        );
    }
}