<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasBilingualFields;

    protected $fillable = [
        'name',
        'name_en',
        'slug',
        'description',
        'description_en',
        'icon',
        'color',
    ];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
