<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

/**
 * @implements \ArrayAccess<array-key, mixed>
 */
abstract class AbstractResult implements \ArrayAccess
{
    public function __construct(private readonly array $data)
    {
    }

    public function getData(): array
    {
        return $this->data;
    }

    #[\Override]
    public function offsetExists(mixed $offset): bool
    {
        $data = $this->getData();
        return array_key_exists($offset, $data);
    }

    #[\Override]
    public function offsetGet(mixed $offset): mixed
    {
        $data = $this->getData();
        return $data[$offset] ?? null;
    }

    #[\Override]
    public function offsetSet(mixed $offset, mixed $value): void
    {
        throw new \RuntimeException('You should not change the data in a result.');
    }

    #[\Override]
    public function offsetUnset(mixed $offset): void
    {
        throw new \RuntimeException('You should not change the data in a result.');
    }
}
