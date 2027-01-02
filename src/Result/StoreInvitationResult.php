<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class StoreInvitationResult extends AbstractResult
{
    public function getToken(): string
    {
        return $this->getData()['token'];
    }

    public function getLink(): string
    {
        return $this->getData()['link'];
    }
}
