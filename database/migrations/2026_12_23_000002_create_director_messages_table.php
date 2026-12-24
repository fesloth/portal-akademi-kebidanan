<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sambutan direktur yang ditampilkan pada halaman profil.
     */
    public function up(): void
    {
        Schema::create('director_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->string('title');
            $table->longText('body');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('director_messages');
    }
};
