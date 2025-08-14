<?php

namespace App\Http\Controllers;

use App\Models\OfficeSpaceTower;
use App\Services\Availability\AvailabilityService;
use Illuminate\Http\JsonResponse;

class OfficeSpaceTowerController extends Controller
{
    public function interactive(AvailabilityService $availabilityService): JsonResponse
    {
        $tower = OfficeSpaceTower::query()
            ->with(['areas' => function ($q) { $q->orderBy('sort_order'); }])
            ->where('is_active', true)
            ->latest('id')
            ->first();

        if (!$tower) {
            return response()->json([
                'title' => null,
                'background' => null,
                'image' => null,
                'areas' => [],
            ]);
        }

        $title = mb_strimwidth((string) $tower->title, 0, 40, '');

        $areas = [];
        foreach ($tower->areas as $area) {
            $availability = $availabilityService->getAvailableOfficesForArea($area);
            $areas[] = [
                'id' => $area->key,
                'name' => $area->name,
                'shape' => 'polygon',
                'coords' => $area->polygon_points ?? [],
                'fillColor' => $area->fill_color,
                'strokeColor' => $area->stroke_color,
                'link' => $area->link_url,
                'tooltip' => [
                    'title' => $area->tooltip_title ?: $area->name,
                    'content' => $area->tooltip_text,
                    'availabilityLabel' => 'Disponibilidad',
                    'availability' => $availability,
                ],
            ];
        }

        return response()->json([
            'title' => $title,
            'background' => $tower->background,
            'image' => $tower->image_url,
            'imageNaturalWidth' => $tower->image_width,
            'imageNaturalHeight' => $tower->image_height,
            'areas' => $areas,
        ]);
    }
}