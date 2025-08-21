<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('category', ['prints-for-fans', 'limited-editions', 'originals']);
            $table->decimal('base_price', 10, 2);
            $table->decimal('min_price', 10, 2)->nullable();
            $table->enum('status', ['available', 'sold'])->default('available');
            $table->json('images');
            $table->json('sizes')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('artworks');
    }
};