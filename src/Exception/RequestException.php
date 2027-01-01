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
        // Canonical user API-key path: /api-keys/users/{idOrEmail}/{apiKeyId}
        $redacted = preg_replace('#(/api-keys/users/[^/?]+)/[^/?]+#', '$1/***', $url);
        $redacted = preg_replace(
            '#(/api-keys/(?!current(?:[/?]|$)|users(?:[/?]|$)))[^/?]+#',
            '$1***',
            $redacted ?? $url
        );

        return $redacted ?? $url;
    }
}
