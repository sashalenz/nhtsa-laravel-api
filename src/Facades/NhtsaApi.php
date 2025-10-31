<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Class NhtsaApi
 *
 * @method static array get(string $endpoint, array $query = [])
 * @method static \Sashalenz\NhtsaApi\Data\Responses\Vin\DecodeVinResponseData decodeVin(\Sashalenz\NhtsaApi\Data\Requests\DecodeVinRequestData $request)
 * @method static \Sashalenz\NhtsaApi\Data\Responses\Vin\DecodeVinExtendedResponseData decodeVinExtended(\Sashalenz\NhtsaApi\Data\Requests\DecodeVinRequestData $request)
 * @method static \Sashalenz\NhtsaApi\Data\Responses\Vin\VinDecodeFlatResponseData decodeVinValues(\Sashalenz\NhtsaApi\Data\Requests\DecodeVinRequestData $request)
 * @method static \Sashalenz\NhtsaApi\Data\Responses\Vin\VinDecodeFlatResponseData decodeVinValuesExtended(\Sashalenz\NhtsaApi\Data\Requests\DecodeVinRequestData $request)
 * @method static \Sashalenz\NhtsaApi\Data\Responses\Wmi\DecodeWmiResponseData decodeWmi(\Sashalenz\NhtsaApi\Data\Requests\DecodeWmiRequestData $request)
 */
class NhtsaApi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'nhtsa-api-client';
    }
}
