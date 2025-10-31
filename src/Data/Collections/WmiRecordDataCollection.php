<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Collections;

use Sashalenz\NhtsaApi\Data\Responses\Wmi\WmiRecordData;
use Spatie\LaravelData\DataCollection;

/**
 * Class WmiRecordDataCollection
 *
 * @extends DataCollection<int, WmiRecordData>
 */
class WmiRecordDataCollection extends DataCollection
{
    public function __construct(iterable $items)
    {
        parent::__construct(WmiRecordData::class, $items);
    }
}
