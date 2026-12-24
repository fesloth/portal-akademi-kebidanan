<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Modul khusus: kegiatan pengabdian masyarakat AKBIS.
     * Status publikasi: draft atau published.
     */
    public function up(): void
    {
        Schema::create('community_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 100);
            $table->text('description');
            $table->string('location');
            $table->date('event_date');
            $table->string('organizer');
            $table->string('image')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamps();

            $table->index('title');
            $table->index('category');
            $table->index('status');
            $table->index(['status', 'event_date']);
            $table->index('event_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_services');
    }
};
