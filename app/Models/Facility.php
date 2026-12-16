<?php

namespace App\Models;

use App\Models\Concerns\OrderedActive;
use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'description', 'image', 'is_active', 'sort_order'])]
class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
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
