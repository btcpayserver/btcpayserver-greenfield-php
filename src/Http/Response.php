<?php

declare(strict_types=1);

namespace BTCPayServer\Http;

class Response implements ResponseInterface
{
    public function __construct(
        private readonly int $status,
        private readonly string $body,
        private readonly array $headers
    ) {
    }

    #[\Override]
    public function getStatus(): int
    {
        return $this->status;
    }

    #[\Override]
    public function getBody(): string
    {
        return $this->body;
    }

    #[\Override]
    public function getHeaders(): array
    {
        return $this->headers;
    }
}
