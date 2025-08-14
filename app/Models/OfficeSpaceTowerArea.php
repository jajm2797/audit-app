<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeSpaceTowerArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'office_space_tower_id',
        'key',
        'name',
        'polygon_points',
        'tooltip_title',
        'tooltip_text',
        'link_url',
        'fill_color',
        'stroke_color',
        'availability_override',
        'sort_order',
    ];

    protected $casts = [
        'polygon_points' => 'array',
        'availability_override' => 'integer',
        'sort_order' => 'integer',
    ];

    public function tower()
    {
        return $this->belongsTo(OfficeSpaceTower::class, 'office_space_tower_id');
    }
}