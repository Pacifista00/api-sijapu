<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Place extends Model
{
    use HasUuids, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'name',
        'description',
        'category_id',
        'address',
        'latitude',
        'longitude',
        'image',
        'gallery',
        'phone',
        'website',
        'is_active',
    ];

    protected $casts = [
        'geojson' => 'array',
        'gallery' => 'array',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
