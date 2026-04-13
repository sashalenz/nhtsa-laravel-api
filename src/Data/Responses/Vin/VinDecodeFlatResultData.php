<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Responses\Vin;

use Spatie\LaravelData\Data;

/**
 * Class VinDecodeFlatResultData
 */
class VinDecodeFlatResultData extends Data
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function __construct(
        public array $attributes,
    ) {}

    public static function from(mixed ...$payloads): static
    {
        $properties = $payloads[0] ?? [];

        return new static(is_array($properties) ? $properties : []);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->attributes[$key] ?? $default;
    }
}
