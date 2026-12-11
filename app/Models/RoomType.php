<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = ['name', 'base_rate', 'capacity', 'description'];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}