<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // 1. nama layanan
            $table->string('slug')->unique();       // 2. slug
            $table->string('category');             // 3. kategori
            $table->text('description');            // 4. deskripsi
            $table->unsignedBigInteger('price');    // 5. harga mulai dari
            $table->string('duration');             // 6. estimasi pengerjaan
            $table->string('image');                // 7. path gambar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
