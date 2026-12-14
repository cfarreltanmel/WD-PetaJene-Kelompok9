<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('water_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type');
            $table->string('dusun');
            $table->string('desa');
            $table->string('kabupaten');
            $table->unsignedInteger('distance_m');
            $table->string('landmark');
            $table->string('status')->default('aktif');
            $table->timestamp('status_updated_at')->useCurrent();
            $table->timestamps();

            $table->unique(['name', 'dusun']);
            $table->index(['desa', 'kabupaten']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('water_sources');
    }
};
