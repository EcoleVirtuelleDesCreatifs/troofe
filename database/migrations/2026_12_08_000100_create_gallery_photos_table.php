<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Galerie photo gérée depuis l'administration, initialisée avec les photos du Trôofê Festival */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_photos', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('caption');
            $table->string('caption_en')->nullable();
            $table->string('category', 40)->index();
            $table->unsignedSmallInteger('width')->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        \App\Support\PhotoLibrary::importFestivalGallery();
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_photos');
    }
};
