<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Data\Responses\Vin;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

/**
 * Class VinDecodeFlatResponseData
 *
 * The flat ("Values") endpoints return result objects whose keys are the decoded
 * variable names (Make, Model, BodyClass, ...). spatie/laravel-data cannot
 * hydrate those arbitrary, dynamic keys into a typed DTO through a
 * DataCollection — it would demand an `attributes` constructor key and throw
 * CannotCreateData. So Results is kept as the raw payload and wrapped lazily
 * into VinDecodeFlatResultData by {@see firstResult()} / {@see results()}.
 */
class VinDecodeFlatResponseData extends Data
{
    /**
     * @param  array<int, array<string, mixed>>  $results
     */
    public function __construct(
        #[MapInputName('Count')]
        public int $count,
        #[MapInputName('Message')]
        public string $message,
        #[MapInputName('SearchCriteria')]
        public ?string $searchCriteria,
        #[MapInputName('Results')]
        public array $results,
    ) {}

    public function firstResult(): ?VinDecodeFlatResultData
    {
        $first = $this->results[0] ?? null;

        return is_array($first) ? VinDecodeFlatResultData::from($first) : null;
    }

    /**
     * @return array<int, VinDecodeFlatResultData>
     */
    public function results(): array
    {
        return array_map(
            static fn (array $result): VinDecodeFlatResultData => VinDecodeFlatResultData::from($result),
            array_values(array_filter($this->results, 'is_array')),
        );
    }
}
