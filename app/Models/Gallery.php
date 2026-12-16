<?php

namespace App\Models;

use App\Models\Concerns\OrderedActive;
use Database\Factories\GalleryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'category', 'description', 'image', 'is_active', 'sort_order'])]
class Gallery extends Model
{
    /** @use HasFactory<GalleryFactory> */
    use HasFactory, OrderedActive;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
