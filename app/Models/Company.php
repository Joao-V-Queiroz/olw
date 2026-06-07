<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(CompanyFactory::class)]
class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'comssion_rate',
        'name',
    ];
}
