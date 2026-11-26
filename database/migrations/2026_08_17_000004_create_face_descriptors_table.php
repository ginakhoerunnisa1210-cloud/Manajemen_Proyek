<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('face_descriptors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pekerja_id')->constrained('pekerjas')->cascadeOnDelete();
            // Descriptor face-api.js: Float32Array 128 dimensi, disimpan sebagai JSON array of float.
            $table->json('descriptor');
            $table->timestamps();

            $table->index('pekerja_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('face_descriptors');
    }
};
