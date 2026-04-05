<?php
namespace App\Models;

use App\Enums\PaymentType;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $guarded = [
        'id',
        'uuid',
    ];

    protected $casts = [
        'payment_type' => PaymentType::class,
    ];
}
