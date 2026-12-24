<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Visi, daftar misi, dan nilai-nilai institusi.
     * missions dan core_values disimpan sebagai JSON agar kompatibel
     * dengan MySQL maupun PostgreSQL tanpa tabel turunan tambahan.
     */
    public function up(): void
    {
        Schema::create('vision_missions', function (Blueprint $table) {
            $table->id();
            $table->text('vision');
            $table->json('missions')->nullable();
            $table->json('core_values')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vision_missions');
    }
};
