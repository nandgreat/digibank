<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLevelReferral extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'the_order',
        'bounty'
    ];
}
