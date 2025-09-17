<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCardUsage extends Model
{
    protected $fillable = ['gift_card_id', 'user_id', 'amount', 'used_at'];

    public $timestamps = false;

    protected $dates = ['used_at'];

    // Relationships
    public function giftCard()
    {
        return $this->belongsTo(GiftCard::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
