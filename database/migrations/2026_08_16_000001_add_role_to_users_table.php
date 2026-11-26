<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * AUDIT: tabel `users` diasumsikan sudah ada dari instalasi Laravel default.
     * Migration ini HANYA menambah kolom `role` — tidak membuat tabel baru,
     * sesuai instruksi "gunakan struktur database existing jika masih sesuai".
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['owner', 'project_manager', 'admin'])
                  ->default('admin')
                  ->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
