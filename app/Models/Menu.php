<?php

namespace App\Models;

use App\Enums\MenuCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'price', 'category', 'stock', 'is_available'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'category' => MenuCategory::class,
            'stock' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class)->withPivot('is_removable');
    }
}
