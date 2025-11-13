<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_create_siswas_table.php

    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id(); // Kolom ID (Primary Key, Auto Increment)
            $table->string('nis')->unique(); // Nomor Induk Siswa, harus unik
            $table->string('nama_lengkap');
            $table->text('alamat');
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
