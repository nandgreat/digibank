<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Casts\Attribute;


class GiftCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'currency_id',
        'value',
        'max_uses',
        'times_used',
        'code_length',
        'character_type',
        'batch_id',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];


    public function isExpired()
    {
        if (!$this->expires_at) {
            return false; // No expiry set
        }

        return Carbon::now()->greaterThan($this->expires_at);
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->isExpired() || $this->status === 'expired') {
            return '<div class="site-badge danger">Expired</div>';
        }

        return match ($this->status) {
            'used'     => '<div class="site-badge warning">Used</div>',
            'disabled' => '<div class="site-badge danger">Disabled</div>',
            default    => '<div class="site-badge success">Active</div>',
        };
    }

    // helper formatted attribute
    public function getFormattedExpiryAttribute()
    {
        $dt = $this->expires_at;
        if (!$dt) {
            return null;
        }
        $date = Carbon::parse($dt);


        Log::info("When we are here");
        Log::info($date);


        // use any format you like:
        return $date->format('j, M, Y'); // 5, Sep, 2025
    }

    public function usages()
    {
        return $this->hasMany(GiftCardUsage::class);
    }

    /**
     * Get the currency associated with this gift card.
     */
    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }
}
