<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

/** Sert les fichiers du disque public quand l'hébergeur bloque les liens symboliques */
class MediaController extends Controller
{
    public function show(string $path)
    {
        if (str_contains($path, '..') || str_contains($path, '\\') || str_starts_with($path, '/')) {
            abort(404);
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            abort(404);
        }

        return response()->file($disk->path($path), [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
