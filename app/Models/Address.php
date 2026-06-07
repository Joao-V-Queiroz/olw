<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Address extends Model
{
    protected $fillable = [
        'city',
        'state',
    ];

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }
}
