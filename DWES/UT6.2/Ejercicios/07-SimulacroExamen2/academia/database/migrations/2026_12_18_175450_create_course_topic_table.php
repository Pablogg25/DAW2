<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('course_topic', function (Blueprint $table) {
            $table->unsignedBigInteger('course_referencia');
            $table->unsignedBigInteger('topic_id');

            $table->primary(['course_referencia', 'topic_id']);

            $table
                ->foreign('course_referencia')
                ->references('referencia')
                ->on('courses')
                ->cascadeOnDelete();

            $table
                ->foreign('topic_id')
                ->references('id')
                ->on('temas')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_topic');
    }
};
