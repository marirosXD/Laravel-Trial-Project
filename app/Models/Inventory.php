<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Inventory extends Model
{
    protected $fillable = ['item_name', 'stock_quantity', 'unit', 'reorder_level'];

    public function appointments(): BelongsToMany
    {
        return $this->belongsToMany(Appointment::class)
                    ->withPivot('quantity_used')
                    ->withTimestamps();
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->reorder_level;
    }

    public function deductStock(int $quantity): bool
    {
        if ($this->stock_quantity >= $quantity) {
            $this->decrement('stock_quantity', $quantity);
            return true;
        }
        return false;
    }
}