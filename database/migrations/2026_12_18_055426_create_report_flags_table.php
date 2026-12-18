<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_flags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->string('reason')->default('inaccurate');
            $table->string('flagger_hash');
            $table->timestamps();

            $table->unique(['report_id', 'flagger_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_flags');
    }
};
