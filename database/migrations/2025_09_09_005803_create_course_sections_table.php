<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('course_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('section_name');
            $table->foreignId('faculty_id')->constrained()->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->enum('time_slot', ['slot1', 'slot2', 'slot3', 'slot4']);
            $table->json('days'); // Store days as JSON array
            $table->integer('max_students')->default(30);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('course_sections');
    }
};