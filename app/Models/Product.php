<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'description', 'price', 'stock_quantity', 'unit', 'is_active'])]
class Product extends Model
{
    public function quotationItems(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }
}
