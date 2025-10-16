<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'birth_date',
        'gender',
        'contact_number',
        'email',
        'address',
        'civil_status',
        'occupation',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];
}
