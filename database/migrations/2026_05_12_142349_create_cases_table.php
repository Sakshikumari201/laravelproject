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
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->unique();
            $table->string('title');
            $table->string('type'); // Civil, Criminal, Family, etc.
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'active', 'closed', 'archived'])->default('pending');
            $table->foreignId('judge_id')->nullable()->constrained('users');
            $table->foreignId('registered_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
