<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Allocation;

class Room extends Model
{
    //
    protected $fillable = [
        'room_number',
        'type',
        'capacity',
        'available_beds',
        'price_per_semester',
    ];


    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }
}
