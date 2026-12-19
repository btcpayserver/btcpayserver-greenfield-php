<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class InvoiceListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\InvoiceResult[]
     */
    public function all(): array
    {
        $invoices = [];
        foreach ($this->getData() as $invoice) {
            $invoices[] = new \BTCPayServer\Result\InvoiceResult($invoice);
        }
        return $invoices;
    }

    /**
     * @return \BTCPayServer\Result\InvoiceResult[]
     */
    public function getInvoicesByStatus(string $status): array
    {
        $r = array_filter(
            $this->all(),
            function (\BTCPayServer\Result\InvoiceResult $invoice) use ($status) {
                return $invoice->getStatus() === $status;
            }
        );

        // Renumber results
        return array_values($r);
    }
}
