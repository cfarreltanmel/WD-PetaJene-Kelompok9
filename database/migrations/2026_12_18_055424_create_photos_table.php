<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('path');
            $table->string('thumb_path');
            $table->string('mime_type');
            $table->unsignedInteger('original_size_kb');
            $table->unsignedInteger('compressed_size_kb');
            $table->unsignedInteger('thumb_size_kb');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
