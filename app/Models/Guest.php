<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = ['full_name', 'id_number', 'phone', 'email', 'preferences'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}