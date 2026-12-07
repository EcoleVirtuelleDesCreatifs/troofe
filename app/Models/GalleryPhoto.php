<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryPhoto extends Model
{
    use Translatable;

    /** Thèmes proposés pour filtrer la galerie (clé => libellé français) */
    public const CATEGORIES = [
        'scene' => 'Scène & spectacles',
        'gastronomie' => 'Gastronomie',
        'village' => 'Village & rencontres',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'width' => 'integer', 'height' => 'integer', 'sort_order' => 'integer'];
    }

    protected static function booted(): void
    {
        // Dimensions relevées à l'enregistrement : la page réserve la place de chaque photo
        static::saving(function (self $photo) {
            if ($photo->isDirty('image') && $photo->image) {
                $disk = Storage::disk('public');
                $size = $disk->exists($photo->image) ? @getimagesize($disk->path($photo->image)) : false;
                [$photo->width, $photo->height] = $size ? [$size[0], $size[1]] : [null, null];
            }
            if ($photo->exists && $photo->isDirty('image') && $photo->getOriginal('image')) {
                static::forgetFile($photo->getOriginal('image'), $photo->id);
            }
            if (! $photo->exists && ! $photo->sort_order) {
                $photo->sort_order = (int) static::max('sort_order') + 1;
            }
        });
        static::deleted(fn (self $photo) => static::forgetFile($photo->image));
    }

    /** Supprime le fichier d'une photo retirée, s'il n'est plus utilisé ailleurs dans la galerie */
    private static function forgetFile(string $path, ?int $exceptId = null): void
    {
        if (str_starts_with($path, 'galerie/') && ! static::where('image', $path)->when($exceptId, fn ($q) => $q->whereKeyNot($exceptId))->exists()) {
            Storage::disk('public')->delete($path);
        }
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    public function url(): string
    {
        return upload_url($this->image);
    }

    public function categoryLabel(): string
    {
        return __(self::CATEGORIES[$this->category] ?? $this->category);
    }
}
