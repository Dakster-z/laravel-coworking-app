<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'capacity', 'photo_url', 'description'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function equipments()
    {
        return $this->belongsToMany(Equipment::class, 'equipment_room');
    }
}
