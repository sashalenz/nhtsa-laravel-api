<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Responses\Wmi;

use Sashalenz\NhtsaApi\Data\Collections\WmiRecordDataCollection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

/**
 * Class DecodeWmiResponseData
 */
class DecodeWmiResponseData extends Data
{
    public function __construct(
        #[MapInputName('Count')]
        public int $count,
        #[MapInputName('Message')]
        public string $message,
        #[MapInputName('SearchCriteria')]
        public ?string $searchCriteria,
        #[MapInputName('Results')]
        #[DataCollectionOf(WmiRecordData::class)]
        public DataCollection $results,
    ) {}

    public function records(): WmiRecordDataCollection
    {
        return new WmiRecordDataCollection($this->results);
    }
}
