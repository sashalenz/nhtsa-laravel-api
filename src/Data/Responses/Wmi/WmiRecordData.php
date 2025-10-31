<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Responses\Wmi;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

/**
 * Class WmiRecordData
 */
class WmiRecordData extends Data
{
    public function __construct(
        #[MapInputName('Id')]
        public ?int $id,
        #[MapInputName('Name')]
        public ?string $name,
        #[MapInputName('Country')]
        public ?string $country,
        #[MapInputName('CreatedOn')]
        public ?string $createdOn,
        #[MapInputName('UpdatedOn')]
        public ?string $updatedOn,
        #[MapInputName('DateAvailableToPublic')]
        public ?string $dateAvailableToPublic,
        #[MapInputName('VehicleType')]
        public ?string $vehicleType,
        #[MapInputName('WMI')]
        public ?string $wmi,
    ) {}
}
