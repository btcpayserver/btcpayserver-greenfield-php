<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class StoreUserResult extends AbstractResult
{
    public function getId(): string
    {
        $data = $this->getData();
        return $data['id'];
    }

    public function getEmail(): string
    {
        $data = $this->getData();
        return $data['email'];
    }

    public function getRoleId(): string
    {
        $data = $this->getData();
        return $data['roleId'];
    }
}
