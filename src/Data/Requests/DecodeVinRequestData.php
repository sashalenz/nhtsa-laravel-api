<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Requests;

use Spatie\LaravelData\Data;

/**
 * Class DecodeVinRequestData
 */
class DecodeVinRequestData extends Data
{
    public function __construct(
        public string $vin,
        public ?int $modelYear = null,
    ) {}

    /**
     * @return array<string, int|null>
     */
    public function toQuery(): array
    {
        return [
            'modelyear' => $this->modelYear,
        ];
    }
}
