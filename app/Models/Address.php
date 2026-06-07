<?php

namespace App\Models;

use Database\Factories\AddressFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UseFactory(AddressFactory::class)]
class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'city',
        'state',
    ];

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }
}
