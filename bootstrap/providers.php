<?php

use App\Modules\Achievement\Providers\AchievementServiceProvider;
use App\Modules\Badge\Providers\BadgeServiceProvider;
use App\Modules\Cashback\Providers\CashbackServiceProvider;
use App\Modules\Payment\Providers\PaymentServiceProvider;
use App\Modules\Purchase\Providers\PurchaseServiceProvider;
use App\Modules\User\Providers\UserServiceProvider;
use App\Modules\Webhook\Providers\WebhookServiceProvider;
use App\Providers\AppServiceProvider;

return [
    UserServiceProvider::class,
    AppServiceProvider::class,
    AchievementServiceProvider::class,
    BadgeServiceProvider::class,
    PaymentServiceProvider::class,
    PurchaseServiceProvider::class,
    UserServiceProvider::class,
    WebhookServiceProvider::class,
    CashbackServiceProvider::class
];
