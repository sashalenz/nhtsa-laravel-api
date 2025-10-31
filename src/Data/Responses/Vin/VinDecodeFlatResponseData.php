<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Responses\Vin;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

/**
 * Class VinDecodeFlatResponseData
 */
class VinDecodeFlatResponseData extends Data
{
    public function __construct(
        #[MapInputName('Count')]
        public int $count,
        #[MapInputName('Message')]
        public string $message,
        #[MapInputName('SearchCriteria')]
        public ?string $searchCriteria,
        #[MapInputName('Results')]
        #[DataCollectionOf(VinDecodeFlatResultData::class)]
        public DataCollection $results,
    ) {}

    public function firstResult(): ?VinDecodeFlatResultData
    {
        /** @var VinDecodeFlatResultData|null $result */
        $result = $this->results->first();

        return $result;
    }
}
