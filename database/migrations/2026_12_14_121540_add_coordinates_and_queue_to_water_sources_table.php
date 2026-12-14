<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('water_sources', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('landmark');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('queue_info')->nullable()->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('water_sources', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'queue_info']);
        });
    }
};
