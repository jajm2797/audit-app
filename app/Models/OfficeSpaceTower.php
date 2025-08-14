<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class OfficeSpaceTower extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'background',
        'tower_image',
        'is_active',
        'image_width',
        'image_height',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'image_width' => 'integer',
        'image_height' => 'integer',
    ];

    public function areas()
    {
        return $this->hasMany(OfficeSpaceTowerArea::class);
    }

    public function getImageUrlAttribute()
    {
        $path = $this->tower_image;
        if (!$path) {
            return null;
        }
        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }
        return asset($path);
    }
}