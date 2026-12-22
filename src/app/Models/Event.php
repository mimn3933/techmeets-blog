<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'starts_at'];

    protected $casts = ['starts_at' => 'datetime'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}