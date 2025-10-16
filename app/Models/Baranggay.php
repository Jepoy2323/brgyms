<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Baranggay extends Model
{
    protected $fillable = [
        'name',
        'description',
        'captain_name',
        'contact_number',
        'email',
        'address',
        'population',
        'area',
    ];

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }
}
