<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Program studi yang ditawarkan AKBIS.
     */
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('level', 50);
            $table->string('degree', 50);
            $table->string('duration', 100);
            $table->string('accreditation', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();

            $table->index('name');
            $table->index('level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
