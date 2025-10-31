<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Responses\Vin;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

/**
 * Class VinDecodedVariableData
 */
class VinDecodedVariableData extends Data
{
    public function __construct(
        #[MapInputName('Value')]
        public ?string $value,
        #[MapInputName('ValueId')]
        public ?string $valueId,
        #[MapInputName('Variable')]
        public ?string $variable,
        #[MapInputName('VariableId')]
        public ?int $variableId,
    ) {}
}
