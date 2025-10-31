<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Sashalenz\NhtsaApi\Clients\NhtsaApiClient;
use Sashalenz\NhtsaApi\Data\Requests\DecodeVinRequestData;
use Sashalenz\NhtsaApi\Data\Responses\Vin\VinDecodeFlatResponseData;
use Sashalenz\NhtsaApi\Models\NhtsaApiRequest;

/**
 * Class NhtsaApiService
 */
class NhtsaApiService
{
    public function __construct(
        private readonly NhtsaApiClient $client,
        private readonly NhtsaApiRequest $requestModel,
    ) {
    }

    public function determineMake(DecodeVinRequestData $request, ?Model $initiator = null): ?string
    {
        $flatResponse = $this->client->decodeVinValues($request);

        $attributes = $this->extractAttributes($flatResponse);

        $this->storeRequestHistory($request, $attributes, $initiator);

        return $attributes['Make'] ?? null;
    }

    public function decodeVinWithHistory(DecodeVinRequestData $request, ?Model $initiator = null): VinDecodeFlatResponseData
    {
        $flatResponse = $this->client->decodeVinValues($request);

        $attributes = $this->extractAttributes($flatResponse);

        $this->storeRequestHistory($request, $attributes, $initiator);

        return $flatResponse;
    }

    public function getVinRequestCount(string $vin): int
    {
        return $this->requestModel->newQuery()->where('vin', $vin)->count();
    }

    /**
     * @param array<string, mixed> $attributes
     */
    protected function storeRequestHistory(DecodeVinRequestData $request, array $attributes, ?Model $initiator = null): void
    {
        $payload = [
            'vin' => $request->vin,
            'vehicle_descriptor' => Arr::get($attributes, 'VehicleDescriptor'),
            'make' => Arr::get($attributes, 'Make'),
            'model' => Arr::get($attributes, 'Model'),
            'model_year' => $this->normalizeYear(Arr::get($attributes, 'ModelYear')),
            'values' => $attributes,
        ];

        if ($initiator !== null) {
            $payload['requestable_type'] = $initiator->getMorphClass();
            $payload['requestable_id'] = $initiator->getKey();
        }

        $this->requestModel->newQuery()->create($payload);
    }

    protected function normalizeYear(mixed $value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }

    /**
     * @return array<string, mixed>
     */
    protected function extractAttributes(VinDecodeFlatResponseData $flatResponse): array
    {
        $result = $flatResponse->firstResult();

        return $result?->attributes ?? [];
    }
}

