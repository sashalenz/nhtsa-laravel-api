<?php

declare(strict_types=1);

namespace Sashalenz\NhtsaApi\Exceptions;

use Illuminate\Http\Client\Response;

/**
 * Class NhtsaApiRequestException
 */
class NhtsaApiRequestException extends NhtsaApiException
{
    public static function fromResponse(Response $response): self
    {
        $status = $response->status();
        $message = sprintf('NHTSA API request failed with status %d.', $status);

        if ($response->json('Message')) {
            $message .= ' '.$response->json('Message');
        }

        return new self($message, $status);
    }
}
