<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->integer('duration_minutes')->default(60);
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            
            // Parameter Algoritma MCRNG (Disimpan di DB)
            $table->bigInteger('mcrng_a')->default(1664525);
            $table->bigInteger('mcrng_c')->default(1013904223);
            $table->bigInteger('mcrng_m')->default(4294967296);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quizzes');
    }
};