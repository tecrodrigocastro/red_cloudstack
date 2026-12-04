<?php

declare(strict_types=1);

namespace Modules\Control\Providers;

use Cloudstack\Client\Client;
use Illuminate\Support\ServiceProvider;
use Modules\Control\Contracts\CloudstackGateway;
use Modules\Control\Gateways\SdkCloudstackGateway;

class ControlServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(base_path('config/cloudstack.php'), 'cloudstack');

        $this->app->singleton(Client::class, fn (): Client => new Client(
            apiUrl: (string) config('cloudstack.api_url'),
            apiKey: (string) config('cloudstack.api_key'),
            secretKey: (string) config('cloudstack.secret_key'),
        ));

        $this->app->bind(CloudstackGateway::class, SdkCloudstackGateway::class);
    }

    public function boot(): void {}
}
