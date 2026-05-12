<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('location'); // Amhara, Oromia, SNNPR, Tigray
            $table->string('symptom'); // diarrhea, fever, vomiting, rash, cough
            $table->integer('cases');
            $table->text('notes')->nullable();
            $table->string('chw_name');
            $table->string('image_path')->nullable(); // For uploaded images
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};
