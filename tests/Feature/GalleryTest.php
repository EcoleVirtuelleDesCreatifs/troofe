<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\GalleryPhotoResource\Pages\ManageGalleryPhotos;
use App\Models\GalleryPhoto;
use App\Models\User;
use App\Support\PhotoLibrary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // La base de test n'est migrée qu'une fois : on réimporte les photos sur un disque factice propre
        Storage::fake('public');
        GalleryPhoto::query()->delete();
        PhotoLibrary::importFestivalGallery();
    }

    public function test_migration_imports_the_festival_photos_into_the_managed_gallery(): void
    {
        $photos = GalleryPhoto::published()->get();
        $this->assertCount(11, $photos);
        foreach ($photos as $photo) {
            Storage::disk('public')->assertExists($photo->image);
            $this->assertArrayHasKey($photo->category, GalleryPhoto::CATEGORIES);
            $this->assertSame([$photo->width, $photo->height], array_slice(getimagesize(Storage::disk('public')->path($photo->image)), 0, 2));
        }
        $this->assertSame('Danse masquée sur la grande scène du festival', $photos->first()->caption);
    }

    public function test_page_shows_published_photos_in_order_and_in_both_languages(): void
    {
        $first = GalleryPhoto::published()->first();
        $hidden = GalleryPhoto::published()->skip(1)->first();
        $hidden->update(['is_published' => false]);

        $this->get('/galerie')->assertRedirect();
        $this->get('/fr/galerie')->assertOk()
            ->assertSee('data-gallery', false)
            ->assertSee($first->url(), false)
            ->assertSee($first->caption)
            ->assertDontSee($hidden->caption);
        $this->get('/en/galerie')->assertOk()->assertSee('Photo gallery')->assertSee($first->caption_en);
    }

    public function test_empty_gallery_shows_a_message(): void
    {
        GalleryPhoto::query()->delete();
        $this->get('/fr/galerie')->assertOk()->assertSee('La galerie arrive bientôt.')->assertDontSee('data-gallery', false);
    }

    public function test_admin_adds_and_removes_a_photo(): void
    {
        $admin = User::factory()->create(['roles' => ['admin']]);
        $this->actingAs($admin)->get('/admin/gallery-photos')->assertOk()->assertSee('Danse masquée');

        Livewire::test(ManageGalleryPhotos::class)
            ->callAction('create', ['image' => [UploadedFile::fake()->image('concert.jpg', 1280, 720)], 'caption' => 'Concert de clôture', 'category' => 'scene', 'is_published' => true])
            ->assertHasNoActionErrors();

        $photo = GalleryPhoto::where('caption', 'Concert de clôture')->firstOrFail();
        Storage::disk('public')->assertExists($photo->image);
        $this->assertSame([1280, 720], [$photo->width, $photo->height]);
        $this->assertSame(12, $photo->sort_order);
        $this->get('/fr/galerie')->assertSee('Concert de clôture');

        $photo->delete();
        Storage::disk('public')->assertMissing($photo->image);
    }

    public function test_visitors_cannot_manage_the_gallery(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/gallery-photos')->assertForbidden();
    }
}
