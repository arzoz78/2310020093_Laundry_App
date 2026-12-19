<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashSession extends Model
{
    protected $table = 'cash_sessions';

    protected $fillable = [
        'branch_id', 'kasir_id', 'buka', 'tutup', 'kas_awal',
        'kas_sistem', 'kas_fisik', 'selisih', 'status',
    ];

    protected $casts = [
        'buka' => 'datetime',
        'tutup' => 'datetime',
        'kas_awal' => 'decimal:2',
        'kas_sistem' => 'decimal:2',
        'kas_fisik' => 'decimal:2',
        'selisih' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }
}
