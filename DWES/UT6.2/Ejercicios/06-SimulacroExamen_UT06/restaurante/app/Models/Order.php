<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['dish_codigo', 'client_name', 'ordered_at'])]
class Order extends Model
{
    public $timestamps = false;

    public function dish(): BelongsTo
    {
        return $this->belongsTo(Dish::class);
    }
}
