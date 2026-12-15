<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use \App\Models\Concerns\HasAppModeScope;

    protected $fillable = ['full_name', 'id_number', 'phone', 'email', 'preferences'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}