<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('course_user') && !Schema::hasColumn('course_user', 'expires_at')) {
            Schema::table('course_user', function (Blueprint $table) {
                $table->timestamp('expires_at')->nullable()->after('ends_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('course_user') && Schema::hasColumn('course_user', 'expires_at')) {
            Schema::table('course_user', function (Blueprint $table) {
                $table->dropColumn('expires_at');
            });
        }
    }
};
