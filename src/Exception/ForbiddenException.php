<?php

declare(strict_types=1);

namespace BTCPayServer\Exception;

class ForbiddenException extends RequestException
{
    public const int STATUS = 403;
}
