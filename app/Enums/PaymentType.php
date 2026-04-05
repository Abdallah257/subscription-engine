<?php
namespace App\Enums;

enum PaymentType: string {
    case MONTHLY = 'monthly';
    case YEARLY  = 'yearly';
}
