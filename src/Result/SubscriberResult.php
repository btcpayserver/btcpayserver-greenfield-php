<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class SubscriberResult extends AbstractResult
{
    public function getCreated(): int
    {
        return $this->getData()['created'];
    }

    public function getCustomer(): CustomerResult
    {
        return new CustomerResult($this->getData()['customer']);
    }

    public function getOffering(): OfferingResult
    {
        return new OfferingResult($this->getData()['offering']);
    }

    public function getPlan(): OfferingPlanResult
    {
        return new OfferingPlanResult($this->getData()['plan']);
    }

    public function getPeriodEnd(): ?int
    {
        return $this->getData()['periodEnd'] ?? null;
    }

    public function getTrialEnd(): ?int
    {
        return $this->getData()['trialEnd'] ?? null;
    }

    public function getGracePeriodEnd(): ?int
    {
        return $this->getData()['gracePeriodEnd'] ?? null;
    }

    public function isActive(): bool
    {
        return $this->getData()['isActive'];
    }

    public function isSuspended(): bool
    {
        return $this->getData()['isSuspended'];
    }

    public function getSuspensionReason(): ?string
    {
        return $this->getData()['suspensionReason'] ?? null;
    }

    public function isAutoRenew(): bool
    {
        return $this->getData()['autoRenew'];
    }

    public function getMetadata(): ?array
    {
        return $this->getData()['metadata'] ?? null;
    }

    public function getProcessingInvoiceId(): ?string
    {
        return $this->getData()['processingInvoiceId'] ?? null;
    }

    public function getNextPlan(): ?OfferingPlanResult
    {
        return isset($this->getData()['nextPlan']) ? new OfferingPlanResult($this->getData()['nextPlan']) : null;
    }

    public function getScheduledPlan(): ?OfferingPlanResult
    {
        return isset($this->getData()['scheduledPlan']) ? new OfferingPlanResult($this->getData()['scheduledPlan']) : null;
    }

    public function getScheduledPlanActivatesAt(): ?int
    {
        return $this->getData()['scheduledPlanActivatesAt'] ?? null;
    }

    public function getPhase(): string
    {
        return $this->getData()['phase'];
    }
}
