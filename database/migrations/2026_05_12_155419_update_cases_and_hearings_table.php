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
        Schema::table('cases', function (Blueprint $table) {
            $table->string('priority')->default('normal')->after('type'); // normal, urgent, priority
            $table->string('category')->nullable()->after('priority');
            $table->timestamp('last_activity_at')->nullable();
        });

        Schema::table('hearings', function (Blueprint $table) {
            $table->integer('adjourned_count')->default(0)->after('status');
            $table->boolean('attendance_logged')->default(false);
            $table->string('recording_link')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->dropColumn(['priority', 'category', 'last_activity_at']);
        });

        Schema::table('hearings', function (Blueprint $table) {
            $table->dropColumn(['adjourned_count', 'attendance_logged', 'recording_link']);
        });
    }
};
