<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Class NhtsaApiRequest
 */
class NhtsaApiRequest extends Model
{
    protected $table = 'nhtsa_api_requests';

    protected $guarded = [];

    protected $casts = [
        'values' => 'array',
        'model_year' => 'integer',
    ];

    public function requestable(): MorphTo
    {
        return $this->morphTo();
    }
}

