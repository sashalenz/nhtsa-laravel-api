<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Responses\Vin;

use Sashalenz\NhtsaApi\Data\Collections\VinDecodedVariableDataCollection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

/**
 * Class AbstractVinDecodeResponseData
 */
abstract class AbstractVinDecodeResponseData extends Data
{
    public function __construct(
        #[MapInputName('Count')]
        public int $count,
        #[MapInputName('Message')]
        public string $message,
        #[MapInputName('SearchCriteria')]
        public ?string $searchCriteria,
        #[MapInputName('Results')]
        #[DataCollectionOf(VinDecodedVariableData::class)]
        public DataCollection $results,
    ) {}

    public function variables(): VinDecodedVariableDataCollection
    {
        return new VinDecodedVariableDataCollection($this->results);
    }
}
