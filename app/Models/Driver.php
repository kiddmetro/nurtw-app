<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'user_id', 'nin', 'license_number', 'state_id', 'lga_id', 'park_id', 'state',
        'lga','park','chapter','chapter_id', 'car_make', 'car_type', 'car_year', 'car_brand',
        'agent_id', 'unique_driver_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function account()
    {
        return $this->hasOne(Account::class);
    }


    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    
}

