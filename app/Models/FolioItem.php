<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FolioItem extends Model
{
    use \App\Models\Concerns\HasAppModeScope;

    protected $fillable = ['reservation_id', 'description', 'type', 'payment_method', 'amount'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}