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
        Schema::create('hearings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained()->onDelete('cascade');
            $table->date('hearing_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('hearing_type'); // PTC, Mention, Trial, etc.
            $table->string('meeting_link')->nullable(); // For video integration
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled', 'in-progress', 'completed', 'adjourned', 'cancelled'])->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hearings');
    }
};
