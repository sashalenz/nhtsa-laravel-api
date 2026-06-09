<?php

declare(strict_types=1);

use Sashalenz\NhtsaApi\Data\Responses\Vin\VinDecodeFlatResponseData;

it('hydrates the flat response and exposes result attributes by key', function (): void {
    $response = VinDecodeFlatResponseData::from([
        'Count' => 1,
        'Message' => 'Results returned successfully',
        'SearchCriteria' => 'VIN:58ADA1C18MU003613',
        'Results' => [
            ['Make' => 'LEXUS', 'Model' => 'ES', 'BodyClass' => 'Sedan/Saloon'],
        ],
    ]);

    $first = $response->firstResult();

    expect($first)->not->toBeNull()
        ->and($first->get('Make'))->toBe('LEXUS')
        ->and($first->get('Model'))->toBe('ES')
        ->and($first->get('BodyClass'))->toBe('Sedan/Saloon')
        ->and($first->get('Missing', 'fallback'))->toBe('fallback')
        ->and($response->results())->toHaveCount(1);
});

it('returns a null first result when there are no results', function (): void {
    $response = VinDecodeFlatResponseData::from([
        'Count' => 0,
        'Message' => 'No results found',
        'SearchCriteria' => null,
        'Results' => [],
    ]);

    expect($response->firstResult())->toBeNull()
        ->and($response->results())->toBe([]);
});
