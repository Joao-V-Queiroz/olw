<?php

namespace App\Models;

use App\Enums\Status;
use Database\Factories\SaleFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UseFactory(SaleFactory::class)]
class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        "client_id",
        "seller_id",
        "sold_at",
        "status",
        "total_amount",
    ];

    protected function casts(): array
    {
        return [
            'status' => Status::class,
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
