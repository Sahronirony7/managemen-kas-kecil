<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashRequest extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'purpose',
        'status',
        'approved_by_bendahara',
        'approved_by_ketua',
    ];

   public function user()
{
    return $this->belongsTo(User::class);
}

public function approvedByBendahara()
{
    return $this->belongsTo(User::class, 'approved_by_bendahara');
}

public function approvedByKetua()
{
    return $this->belongsTo(User::class, 'approved_by_ketua');
}

}
