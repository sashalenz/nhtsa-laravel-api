<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Clients;

use Closure;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Sashalenz\NhtsaApi\Data\Requests\DecodeVinRequestData;
use Sashalenz\NhtsaApi\Data\Requests\DecodeWmiRequestData;
use Sashalenz\NhtsaApi\Data\Responses\Vin\DecodeVinExtendedResponseData;
use Sashalenz\NhtsaApi\Data\Responses\Vin\DecodeVinResponseData;
use Sashalenz\NhtsaApi\Data\Responses\Vin\VinDecodeFlatResponseData;
use Sashalenz\NhtsaApi\Data\Responses\Wmi\DecodeWmiResponseData;
use Sashalenz\NhtsaApi\Exceptions\NhtsaApiRequestException;

use function rawurlencode;

/**
 * Class NhtsaApiClient
 */
class NhtsaApiClient
{
    public function __construct(
        private readonly HttpFactory $httpFactory,
        private readonly string $baseUrl,
        private readonly float $timeout,
        private readonly int $retryTimes,
        private readonly int $retrySleep,
        private readonly string $format,
        private readonly string|Closure|null $proxy = null,
    ) {}

    public function decodeVin(DecodeVinRequestData $request): DecodeVinResponseData
    {
        $payload = $this->get(
            sprintf('vehicles/DecodeVin/%s', rawurlencode($request->vin)),
            $request->toQuery()
        );

        return DecodeVinResponseData::from($payload);
    }

    public function decodeVinExtended(DecodeVinRequestData $request): DecodeVinExtendedResponseData
    {
        $payload = $this->get(
            sprintf('vehicles/DecodeVinExtended/%s', rawurlencode($request->vin)),
            $request->toQuery()
        );

        return DecodeVinExtendedResponseData::from($payload);
    }

    public function decodeVinValues(DecodeVinRequestData $request): VinDecodeFlatResponseData
    {
        $payload = $this->get(
            sprintf('vehicles/DecodeVinValues/%s', rawurlencode($request->vin)),
            $request->toQuery()
        );

        return VinDecodeFlatResponseData::from($payload);
    }

    public function decodeVinValuesExtended(DecodeVinRequestData $request): VinDecodeFlatResponseData
    {
        $payload = $this->get(
            sprintf('vehicles/DecodeVinValuesExtended/%s', rawurlencode($request->vin)),
            $request->toQuery()
        );

        return VinDecodeFlatResponseData::from($payload);
    }

    public function decodeWmi(DecodeWmiRequestData $request): DecodeWmiResponseData
    {
        $payload = $this->get(
            sprintf('vehicles/DecodeWMI/%s', rawurlencode($request->wmi))
        );

        return DecodeWmiResponseData::from($payload);
    }

    protected function request(): PendingRequest
    {
        $request = $this->httpFactory
            ->baseUrl($this->baseUrl)
            ->acceptJson()
            ->timeout((int) $this->timeout)
            ->connectTimeout((int) $this->timeout)
            ->withHeaders([
                'User-Agent' => 'sashalenz/nhtsa-api (Laravel package)',
            ]);

        if ($this->retryTimes > 0) {
            // throw: false — once the retries are exhausted, return the failed
            // response so parseResponse() can raise the package's own
            // NhtsaApiRequestException, rather than Laravel's generic
            // RequestException short-circuiting the contract.
            $request->retry($this->retryTimes, $this->retrySleep, throw: false);
        }

        $proxy = $this->proxy instanceof Closure
            ? ($this->proxy)()
            : $this->proxy;

        if (is_string($proxy) && $proxy !== '') {
            $request->withOptions(['proxy' => $proxy]);
        }

        return $request;
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    public function get(string $endpoint, array $query = []): array
    {
        $query = Arr::where(array_merge(['format' => $this->format], $query), static fn ($value) => $value !== null);

        $response = $this->request()->get($this->buildEndpoint($endpoint), $query);

        return $this->parseResponse($response);
    }

    protected function parseResponse(Response $response): array
    {
        if ($response->failed()) {
            throw NhtsaApiRequestException::fromResponse($response);
        }

        return $response->json();
    }

    protected function buildEndpoint(string $endpoint): string
    {
        $trimmed = Str::start($endpoint, '/');

        return $trimmed;
    }
}
