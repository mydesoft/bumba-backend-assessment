<?php
namespace App\Modules\Cashback\Enums;

enum CashbackStatusEnum: string{
    case PAID = 'paid';
    case UNPAID = 'unpaid';
    case PENDING = 'pending';
}