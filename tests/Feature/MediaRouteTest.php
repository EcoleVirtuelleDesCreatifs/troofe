<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaRouteTest extends TestCase
{
    public function test_media_route_serves_uploaded_file(): void
    {
        Storage::disk('public')->put('avatars/_t.txt', 'hello');

        $this->get('/media/avatars/_t.txt')->assertOk();
        $this->get('/media/../secret')->assertNotFound();
        $this->get('/media/missing.txt')->assertNotFound();
    }
}
