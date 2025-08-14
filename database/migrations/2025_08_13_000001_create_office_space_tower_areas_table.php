<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('office_space_tower_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('office_space_tower_id')->constrained('office_space_towers')->cascadeOnDelete();
            $table->string('key', 64); // e.g., tower_1, tower_2
            $table->string('name', 120);
            $table->json('polygon_points'); // [[x,y], [x,y], ...] normalized 0..1 or absolute px
            $table->string('tooltip_title', 120)->nullable();
            $table->text('tooltip_text')->nullable();
            $table->string('link_url', 255)->nullable();
            $table->string('fill_color', 32)->nullable();
            $table->string('stroke_color', 32)->nullable();
            $table->unsignedInteger('availability_override')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['office_space_tower_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('office_space_tower_areas');
    }
};