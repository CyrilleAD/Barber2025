<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avaibilities extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'is_booked',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservations::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
