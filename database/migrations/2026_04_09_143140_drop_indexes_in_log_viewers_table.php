<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('log_viewers', function (Blueprint $table) {
            $table->dropIndex(['log_hash']);
            $table->dropIndex(['level_name']);
            $table->dropIndex(['solved']);
            $table->dropIndex(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('log_viewers', function (Blueprint $table) {
            $table->index('log_hash');
            $table->index('level_name');
            $table->index('solved');
            $table->index('created_at');
        });
    }
};
