<?php

use App\modules\Achievement\Providers\AchievementServiceProvider;
use App\modules\Badge\Providers\BadgeServiceProvider;
use App\Modules\Cashback\Providers\CashbackServiceProvider;
use App\modules\Payment\Providers\PaymentServiceProvider;
use App\modules\Purchase\Providers\PurchaseServiceProvider;
use App\modules\User\Providers\UserServiceProvider;
use App\modules\Webhook\Providers\WebhookServiceProvider;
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
