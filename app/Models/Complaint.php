<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    protected $fillable = [
        'order_id', 'item_id', 'description', 'status', 'resolution', 'photo_path',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
