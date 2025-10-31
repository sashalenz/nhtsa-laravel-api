<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Sashalenz\NhtsaApi\Data\Requests\DecodeVinRequestData;
use Sashalenz\NhtsaApi\Models\NhtsaApiRequest;
use Sashalenz\NhtsaApi\Services\NhtsaApiService;

it('persists request history and returns make', function (): void {
    Http::fake([
        'https://example.test/api/vehicles/DecodeVinValues/*' => Http::response([
            'Count' => 1,
            'Message' => 'Results returned successfully',
            'SearchCriteria' => 'VIN:WP0AA2A7GL, ModelYear:2016',
            'Results' => [
                [
                    'VehicleDescriptor' => 'WP0AA2A7*GL',
                    'Make' => 'PORSCHE',
                    'Model' => 'Panamera',
                    'ModelYear' => '2016',
                ],
            ],
        ]),
    ]);

    $service = app(NhtsaApiService::class);

    $request = DecodeVinRequestData::from([
        'vin' => 'WP0AA2A7GL',
        'modelYear' => 2016,
    ]);

    $make = $service->determineMake($request);

    expect($make)->toBe('PORSCHE');

    /** @var NhtsaApiRequest $record */
    $record = NhtsaApiRequest::query()->firstOrFail();

    expect($record->vehicle_descriptor)->toBe('WP0AA2A7*GL')
        ->and($record->make)->toBe('PORSCHE')
        ->and($record->model)->toBe('Panamera')
        ->and($record->model_year)->toBe(2016)
        ->and($record->values)->toBe([
            'VehicleDescriptor' => 'WP0AA2A7*GL',
            'Make' => 'PORSCHE',
            'Model' => 'Panamera',
            'ModelYear' => '2016',
        ]);
});

it('associates request with initiator morph and counts vin requests', function (): void {
    Http::fake([
        'https://example.test/api/vehicles/DecodeVinValues/*' => Http::response([
            'Count' => 1,
            'Message' => 'Results returned successfully',
            'SearchCriteria' => 'VIN:WP0AA2A7GL',
            'Results' => [
                [
                    'VehicleDescriptor' => 'WP0AA2A7*GL',
                    'Make' => 'PORSCHE',
                    'Model' => 'Panamera',
                    'ModelYear' => '2016',
                ],
            ],
        ]),
    ]);

    $service = app(NhtsaApiService::class);

    $initiator = TestInitiator::query()->create(['name' => 'Bot']);

    $request = DecodeVinRequestData::from([
        'vin' => 'WP0AA2A7GL',
    ]);

    $service->decodeVinWithHistory($request, $initiator);
    $service->decodeVinWithHistory($request, $initiator);

    $count = $service->getVinRequestCount('WP0AA2A7GL');

    /** @var NhtsaApiRequest $latest */
    $latest = NhtsaApiRequest::query()->latest()->firstOrFail();

    expect($count)->toBe(2)
        ->and($latest->requestable_type)->toBe($initiator->getMorphClass())
        ->and($latest->requestable_id)->toBe($initiator->getKey());
});

/**
 * Class TestInitiator
 */
class TestInitiator extends Model
{
    protected $table = 'test_initiators';

    protected $guarded = [];
}

