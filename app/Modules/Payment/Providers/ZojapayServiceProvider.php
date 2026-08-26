<?php

namespace App\Modules\Payment\Providers;

use App\Modules\Payment\Http\Client\ZojapayClient;
use Illuminate\Support\ServiceProvider;

class ZojapayServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $secretKey = config('services.zojapay.secret');

        $this->app->bind(ZojapayClient::class, function () use($secretKey) {
            $client = new ZojapayClient();

            $client->baseUrl(config('services.zojapay.url'))
                ->acceptJson()
                ->timeout((float) config('services.zojapay.timeout'))
                ->withHeaders([
                    'Authorization' => "Bearer $secretKey",
                    'entityKey' =>  config('services.zojapay.key'),
                ]);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
