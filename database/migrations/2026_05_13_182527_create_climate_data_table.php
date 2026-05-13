<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('climate_data', function (Blueprint $table) {
            $table->id();
            $table->string('region'); // Amhara, Oromia, SNNPR, Tigray
            $table->float('rainfall'); // mm
            $table->float('temperature'); // celsius
            $table->boolean('flooding')->default(false);
            $table->date('recorded_at');
            $table->timestamps();

            // Index for faster queries
            $table->index(['region', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('climate_data');
    }
};
