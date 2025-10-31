<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Sashalenz\NhtsaApi\Clients\NhtsaApiClient;
use Sashalenz\NhtsaApi\Data\Requests\DecodeVinRequestData;
use Sashalenz\NhtsaApi\Data\Requests\DecodeWmiRequestData;
use Sashalenz\NhtsaApi\Exceptions\NhtsaApiRequestException;

it('decodes VIN variables', function (): void {
    Http::fake([
        'https://example.test/api/vehicles/DecodeVin/*' => Http::response([
            'Count' => 1,
            'Message' => 'Results returned successfully',
            'SearchCriteria' => 'VIN:5UXWX7C5BA, ModelYear:2011',
            'Results' => [
                [
                    'Value' => 'BMW',
                    'ValueId' => null,
                    'Variable' => 'Make',
                    'VariableId' => 26,
                ],
            ],
        ]),
    ]);

    $client = app(NhtsaApiClient::class);

    $response = $client->decodeVin(DecodeVinRequestData::from([
        'vin' => '5UXWX7C5BA',
        'modelYear' => 2011,
    ]));

    expect($response->count)->toBe(1)
        ->and($response->variables()->first()->variable)->toBe('Make');
});

it('decodes VIN variables extended', function (): void {
    Http::fake([
        'https://example.test/api/vehicles/DecodeVinExtended/*' => Http::response([
            'Count' => 1,
            'Message' => 'Results returned successfully',
            'SearchCriteria' => 'VIN:5UXWX7C5BA, ModelYear:2011',
            'Results' => [
                [
                    'Value' => 'Safety Equipment',
                    'ValueId' => '1',
                    'Variable' => 'Other Restraint System Info',
                    'VariableId' => 120,
                ],
            ],
        ]),
    ]);

    $client = app(NhtsaApiClient::class);

    $response = $client->decodeVinExtended(DecodeVinRequestData::from([
        'vin' => '5UXWX7C5BA',
        'modelYear' => 2011,
    ]));

    expect($response->variables()->first()->value)->toBe('Safety Equipment');
});

it('decodes VIN values flat', function (): void {
    Http::fake([
        'https://example.test/api/vehicles/DecodeVinValues/*' => Http::response([
            'Count' => 1,
            'Message' => 'Results returned successfully',
            'SearchCriteria' => 'VIN:5UXWX7C5BA, ModelYear:2011',
            'Results' => [
                [
                    'Make' => 'BMW',
                    'Model' => 'X3',
                ],
            ],
        ]),
    ]);

    $client = app(NhtsaApiClient::class);

    $response = $client->decodeVinValues(DecodeVinRequestData::from([
        'vin' => '5UXWX7C5BA',
        'modelYear' => 2011,
    ]));

    expect($response->firstResult()?->get('Model'))->toBe('X3');
});

it('decodes VIN values flat extended', function (): void {
    Http::fake([
        'https://example.test/api/vehicles/DecodeVinValuesExtended/*' => Http::response([
            'Count' => 1,
            'Message' => 'Results returned successfully',
            'SearchCriteria' => 'VIN:5UXWX7C5BA, ModelYear:2011',
            'Results' => [
                [
                    'Battery Type' => 'Lithium-Ion',
                ],
            ],
        ]),
    ]);

    $client = app(NhtsaApiClient::class);

    $response = $client->decodeVinValuesExtended(DecodeVinRequestData::from([
        'vin' => '5UXWX7C5BA',
        'modelYear' => 2011,
    ]));

    expect($response->firstResult()?->get('Battery Type'))->toBe('Lithium-Ion');
});

it('decodes WMI record', function (): void {
    Http::fake([
        'https://example.test/api/vehicles/DecodeWMI/*' => Http::response([
            'Count' => 1,
            'Message' => 'Results returned successfully',
            'SearchCriteria' => 'WMI:5YJ',
            'Results' => [
                [
                    'Id' => 979,
                    'Name' => 'TESLA, INC.',
                    'Country' => 'UNITED STATES (USA)',
                    'WMI' => '5YJ',
                ],
            ],
        ]),
    ]);

    $client = app(NhtsaApiClient::class);

    $response = $client->decodeWmi(DecodeWmiRequestData::from([
        'wmi' => '5YJ',
    ]));

    expect($response->records()->first()?->name)->toBe('TESLA, INC.');
});

it('passes query parameters to the request', function (): void {
    $asserted = false;

    Http::fake(function (Request $request) use (&$asserted) {
        $asserted = true;
        expect($request->url())->toContain('modelyear=2011');

        return Http::response([
            'Count' => 0,
            'Message' => 'No results',
            'SearchCriteria' => 'VIN:5UXWX7C5BA, ModelYear:2011',
            'Results' => [],
        ]);
    });

    $client = app(NhtsaApiClient::class);

    $client->decodeVin(DecodeVinRequestData::from([
        'vin' => '5UXWX7C5BA',
        'modelYear' => 2011,
    ]));

    expect($asserted)->toBeTrue();
});

it('throws exception on failed request', function (): void {
    Http::fake([
        'https://example.test/api/vehicles/DecodeVin/*' => Http::response([
            'Message' => 'Rate limit exceeded',
        ], 429),
    ]);

    $client = app(NhtsaApiClient::class);

    $client->decodeVin(DecodeVinRequestData::from([
        'vin' => '5UXWX7C5BA',
    ]));
})->expectException(NhtsaApiRequestException::class);
