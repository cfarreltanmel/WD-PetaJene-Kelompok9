<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('water_source_id')->constrained()->cascadeOnDelete();
            $table->string('status');                           // aktif|jernih|keruh|menipis|mengering|habis
            $table->string('note')->nullable();                 // catatan singkat (opsional)
            $table->string('reporter_name')->default('Warga');  // identitas pelapor (opsional di form)
            $table->timestamps();

            $table->index(['water_source_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
