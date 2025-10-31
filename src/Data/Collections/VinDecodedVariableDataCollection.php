<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Collections;

use Sashalenz\NhtsaApi\Data\Responses\Vin\VinDecodedVariableData;
use Spatie\LaravelData\DataCollection;

/**
 * Class VinDecodedVariableDataCollection
 *
 * @extends DataCollection<int, VinDecodedVariableData>
 */
class VinDecodedVariableDataCollection extends DataCollection
{
    public function __construct(iterable $items)
    {
        parent::__construct(VinDecodedVariableData::class, $items);
    }
}
