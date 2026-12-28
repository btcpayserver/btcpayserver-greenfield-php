<?php

declare(strict_types=1);

namespace BTCPayServer\Exception;

use BTCPayServer\Http\ResponseInterface;

class RequestException extends BTCPayException
{
    public function __construct(
        string $method,
        #[\SensitiveParameter] string $url,
        ResponseInterface $response
    ) {
        $message = 'Error during ' . $method . ' to ' . self::redactUrl($url) . '. Got response (' . $response->getStatus() . '): ' . $response->getBody();
        parent::__construct($message, $response->getStatus());
    }

    /**
     * Mask API key path segments (e.g. /api-keys/{apiKey}) in request URLs so
     * they do not leak into exception messages/logs.
     */
    private static function redactUrl(string $url): string
    {
        $redacted = preg_replace('#(/api-keys/(?!current(?:[/?]|$)))[^/?]+#', '$1***', $url);

        return $redacted ?? $url;
    }
}
