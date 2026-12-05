<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'service_category_id',
        'code',
        'name',
        'unit',
        'base_price',
        'minimum_quantity',
        'quantity_step',
        'estimated_hours',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'minimum_quantity' => 'decimal:2',
            'quantity_step' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function branchPrices(): HasMany
    {
        return $this->hasMany(BranchServicePrice::class);
    }

    // Cari layanan berdasarkan kode atau nama
    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($inner) use ($term) {
                $inner->where('name', 'like', "%{$term}%")
                      ->orWhere('code', 'like', "%{$term}%");
            });
        });
    }
}
