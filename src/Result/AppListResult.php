<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class AppListResult extends AbstractListResult
{
    /**
     * @return AppResult[]
     */
    public function all(): array
    {
        $apps = [];
        foreach ($this->getData() as $app) {
            $apps[] = new AppResult($app);
        }

        return $apps;
    }
}
