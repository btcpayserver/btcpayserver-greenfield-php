<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class LanguageCodeListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\LanguageCodeResult[]
     */
    public function all(): array
    {
        $languageCodes = [];
        foreach ($this->getData() as $languageCode) {
            $languageCodes[] = new \BTCPayServer\Result\LanguageCodeResult($languageCode);
        }
        return $languageCodes;
    }
}
