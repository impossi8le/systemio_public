<?php

namespace App\Service;

use Systemeio\TestForCandidates\PaymentProcessor\PaypalPaymentProcessor;
use Systemeio\TestForCandidates\PaymentProcessor\StripePaymentProcessor;

class PaymentService
{
    public function __construct(
        private PaymentProcessorFactory $processorFactory
    ) {
    }

    public function processPayment(string $processorType, float $amount): void
    {
        $processor = $this->processorFactory->create($processorType);

        if ($processor instanceof PaypalPaymentProcessor) {
            $processor->pay((int) ($amount * 100)); // Convert to cents
        } elseif ($processor instanceof StripePaymentProcessor) {
            $processor->processPayment($amount);
        }
    }
}

