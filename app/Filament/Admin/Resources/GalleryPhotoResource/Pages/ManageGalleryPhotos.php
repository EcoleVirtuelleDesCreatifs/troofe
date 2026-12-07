<?php

namespace App\Filament\Admin\Resources\GalleryPhotoResource\Pages;

use App\Filament\Admin\Resources\GalleryPhotoResource;
use Filament\Resources\Pages\ManageRecords;

class ManageGalleryPhotos extends ManageRecords
{
    protected static string $resource = GalleryPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()->label(__('Ajouter une photo'))];
    }
}
