<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class StoreUserListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\StoreUserResult[]
     */
    public function all(): array
    {
        $storeUsers = [];
        foreach ($this->getData() as $userData) {
            $storeUsers[] = new StoreUserResult($userData);
        }
        return $storeUsers;
    }
}
