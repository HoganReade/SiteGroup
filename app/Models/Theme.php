<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'theme_key',
        'type',
        'preview_image',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeEnabled($query)
    {
        return $query->where('status', true);
    }
}
