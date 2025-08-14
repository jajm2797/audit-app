<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('office_space_towers', function (Blueprint $table) {
            $table->id();
            $table->string('title', 40);
            $table->string('background', 32)->nullable();
            $table->string('tower_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('image_width')->nullable();
            $table->unsignedInteger('image_height')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('office_space_towers');
    }
};