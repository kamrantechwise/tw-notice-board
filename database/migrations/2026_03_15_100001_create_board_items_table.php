<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('board_items', function (Blueprint $table) {
            $table->id();
            $table->string('section_key');
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('body')->nullable();
            $table->json('meta')->nullable();
            $table->string('image_path')->nullable();
            $table->date('item_date')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->unsignedTinyInteger('percent')->nullable();
            $table->string('status')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['section_key', 'is_active']);
            $table->foreign('section_key')->references('key')->on('board_sections')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('board_items');
    }
};
