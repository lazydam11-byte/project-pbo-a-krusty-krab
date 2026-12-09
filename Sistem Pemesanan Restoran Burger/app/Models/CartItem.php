<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CartItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['cart_id', 'menu_id', 'quantity', 'unit_price'];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
        ];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class)->withTrashed();
    }

    public function removedIngredients(): BelongsToMany
    {
        return $this->belongsToMany(
            Ingredient::class,
            'cart_item_removed_ingredients',
            'cart_item_id',
            'ingredient_id'
        );
    }
}
