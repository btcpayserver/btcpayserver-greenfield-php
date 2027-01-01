<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class AddStoreUserResult extends AbstractResult
{
    public function getStoreInvitation(): ?StoreInvitationResult
    {
        $invitation = $this->getData()['storeInvitation'] ?? null;
        return $invitation === null ? null : new StoreInvitationResult($invitation);
    }
}
