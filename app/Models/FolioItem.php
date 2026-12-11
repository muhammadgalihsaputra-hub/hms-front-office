<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FolioItem extends Model
{
    protected $fillable = ['reservation_id', 'description', 'type', 'payment_method', 'amount'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}