<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignUuid('photo_id')->nullable()->after('reporter_name')->constrained('photos')->nullOnDelete();
            $table->string('edit_token_hash')->nullable()->after('photo_id');
            $table->timestamp('edit_expires_at')->nullable()->after('edit_token_hash');
            $table->string('idempotency_key')->nullable()->unique()->after('edit_expires_at');
            $table->timestamp('client_reported_at')->nullable()->after('idempotency_key');
            $table->unsignedInteger('flags_count')->default(0)->after('client_reported_at');
            $table->boolean('is_hidden')->default(false)->after('flags_count');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropUnique(['idempotency_key']);
            $table->dropConstrainedForeignId('photo_id');
            $table->dropColumn([
                'edit_token_hash', 'edit_expires_at', 'idempotency_key',
                'client_reported_at', 'flags_count', 'is_hidden',
            ]);
        });
    }
};
