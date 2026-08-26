<?php

use App\Modules\Achievement\Providers\AchievementServiceProvider;
use App\Modules\Badge\Providers\BadgeServiceProvider;
use App\Modules\Cashback\Providers\CashbackServiceProvider;
use App\Modules\Payment\Providers\PaymentServiceProvider;
use App\Modules\Payment\Providers\ZojapayServiceProvider;
use App\Modules\Purchase\Providers\PurchaseServiceProvider;
use App\Modules\User\Providers\UserServiceProvider;
use App\Providers\AppServiceProvider;

return [
    UserServiceProvider::class,
    AppServiceProvider::class,
    AchievementServiceProvider::class,
    BadgeServiceProvider::class,
    PaymentServiceProvider::class,
    PurchaseServiceProvider::class,
    UserServiceProvider::class,
    CashbackServiceProvider::class,
    ZojapayServiceProvider::class
];
