<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OfficeSpaceTower;
use App\Models\OfficeSpaceTowerArea;

class OfficeSpaceTowerSeeder extends Seeder
{
    public function run()
    {
        $tower = OfficeSpaceTower::query()->create([
            'title' => 'Selecciona la torre',
            'background' => '#F5F5F5',
            'tower_image' => 'images/towers/main.png',
            'is_active' => true,
            'image_width' => 1920,
            'image_height' => 1080,
        ]);

        OfficeSpaceTowerArea::query()->create([
            'office_space_tower_id' => $tower->id,
            'key' => 'tower_1',
            'name' => 'Torre 1',
            'polygon_points' => [[120,200],[300,150],[400,500],[180,560]],
            'tooltip_title' => 'Torre 1',
            'tooltip_text' => 'Descripción de la Torre 1',
            'link_url' => '/torres/1',
            'fill_color' => 'rgba(255,0,0,0.25)',
            'stroke_color' => '#FF0000',
            'availability_override' => 12,
            'sort_order' => 1,
        ]);

        OfficeSpaceTowerArea::query()->create([
            'office_space_tower_id' => $tower->id,
            'key' => 'tower_2',
            'name' => 'Torre 2',
            'polygon_points' => [[920,220],[1100,160],[1190,520],[980,580]],
            'tooltip_title' => 'Torre 2',
            'tooltip_text' => 'Descripción de la Torre 2',
            'link_url' => '/torres/2',
            'fill_color' => 'rgba(0,0,255,0.25)',
            'stroke_color' => '#0000FF',
            'availability_override' => 8,
            'sort_order' => 2,
        ]);
    }
}