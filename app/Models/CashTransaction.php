<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashTransaction extends Model
{
    protected $fillable = [
        'type',
        'amount',
        'description',
        'proof',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

