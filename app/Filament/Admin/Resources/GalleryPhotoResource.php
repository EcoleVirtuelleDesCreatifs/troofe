<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\GalleryPhotoResource\Pages;
use App\Models\GalleryPhoto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryPhotoResource extends Resource
{
    protected static ?string $model = GalleryPhoto::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?int $navigationSort = 6;

    public static function getNavigationGroup(): ?string { return __('Contenus'); }

    public static function getModelLabel(): string { return __('photo'); }

    public static function getPluralModelLabel(): string { return __('Galerie photo'); }

    public static function categoryOptions(): array
    {
        return array_map(fn ($label) => __($label), GalleryPhoto::CATEGORIES);
    }

    public static function form(Form $form): Form
    {
        return $form->columns(2)->schema([
            FileUpload::make('image')->label(__('Photo'))->image()->imageEditor()->directory('galerie')->maxSize(4096)
                // Aperçu servi par /media : l'hébergeur bloque le lien symbolique /storage
                ->getUploadedFileUsing(fn ($component, string $file) => $component->getDisk()->exists($file) ? [
                    'name' => basename($file), 'size' => $component->getDisk()->size($file),
                    'type' => $component->getDisk()->mimeType($file), 'url' => upload_url($file),
                ] : null)
                ->required()->helperText(__('JPG, PNG ou WebP, 4 Mo maximum. Format conseillé : 1280 px de large.'))->columnSpanFull(),
            TextInput::make('caption')->label(__('Légende (FR)'))->required()->maxLength(255),
            TextInput::make('caption_en')->label(__('Légende (EN)'))->maxLength(255)->helperText(__('Facultatif : la légende française est utilisée à défaut.')),
            Select::make('category')->label(__('Thème'))->options(self::categoryOptions())->required()->native(false),
            Toggle::make('is_published')->label(__('Publiée'))->default(true)->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort_order')->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label(__('Photo'))->getStateUsing(fn (GalleryPhoto $record) => $record->url())->height(64),
                Tables\Columns\TextColumn::make('caption')->label(__('Légende'))->searchable()->wrap(),
                Tables\Columns\TextColumn::make('category')->label(__('Thème'))->badge()->formatStateUsing(fn ($state) => self::categoryOptions()[$state] ?? $state),
                Tables\Columns\ToggleColumn::make('is_published')->label(__('Publiée')),
            ])
            ->filters([Tables\Filters\SelectFilter::make('category')->label(__('Thème'))->options(self::categoryOptions())])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageGalleryPhotos::route('/')];
    }
}
