<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
    'driver_id',
    'account_number',
    'bank_name',
    ];


    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
