<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'umkm_id',
        'title',
        'description',
        'rank_required',
        'discount_percentage',
        'discount_amount',
        'minimum_purchase',
        'usage_limit',
        'valid_from',
        'valid_until',
        'is_active',
        'voucher_code'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'discount_amount' => 'decimal:2',
        'minimum_purchase' => 'decimal:2',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }

    public function userVouchers(): HasMany
    {
        return $this->hasMany(UserVoucher::class);
    }
}
