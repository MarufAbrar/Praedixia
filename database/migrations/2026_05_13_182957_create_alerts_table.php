<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('location');
            $table->string('disease'); // cholera, malaria, dengue
            $table->enum('risk_level', ['high', 'medium', 'low'])->default('low');
            $table->enum('status', ['pending', 'verified', 'dismissed'])->default('pending');
            $table->json('triggering_reports')->nullable(); // Store report IDs that triggered this alert
            $table->text('ai_reasoning')->nullable(); // Explanation of why alert was generated
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            // Indexes for faster queries
            $table->index(['location', 'status']);
            $table->index('risk_level');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
