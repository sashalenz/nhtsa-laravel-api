<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi;

use Illuminate\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Client\Factory as HttpFactory;
use Sashalenz\NhtsaApi\Clients\NhtsaApiClient;
use Sashalenz\NhtsaApi\Models\NhtsaApiRequest;
use Sashalenz\NhtsaApi\Services\NhtsaApiService;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

/**
 * Class NhtsaApiServiceProvider
 */
class NhtsaApiServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('nhtsa-api')
            ->hasConfigFile()
            ->hasMigration('create_nhtsa_api_requests_table');
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(NhtsaApiClient::class, static function (Application $app): NhtsaApiClient {
            /** @var Repository $config */
            $config = $app->make('config');
            $options = $config->get('nhtsa-api');

            $retry = (array) ($options['retry'] ?? []);

            return new NhtsaApiClient(
                $app->make(HttpFactory::class),
                (string) ($options['base_url'] ?? 'https://vpic.nhtsa.dot.gov/api/'),
                (float) ($options['timeout'] ?? 10.0),
                (int) ($retry['times'] ?? 0),
                (int) ($retry['sleep'] ?? 0),
                (string) ($options['format'] ?? 'json'),
                $options['proxy'] ?? null,
            );
        });

        $this->app->alias(NhtsaApiClient::class, 'nhtsa-api-client');

        $this->app->singleton(NhtsaApiService::class, static function (Application $app): NhtsaApiService {
            return new NhtsaApiService(
                $app->make(NhtsaApiClient::class),
                $app->make(NhtsaApiRequest::class)
            );
        });

        $this->app->alias(NhtsaApiService::class, 'nhtsa-api-service');
    }
}
