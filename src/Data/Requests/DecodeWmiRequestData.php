<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Requests;

use Spatie\LaravelData\Data;

/**
 * Class DecodeWmiRequestData
 */
class DecodeWmiRequestData extends Data
{
    public function __construct(
        public string $wmi,
    ) {}
}
