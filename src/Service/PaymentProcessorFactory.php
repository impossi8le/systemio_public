<?php

namespace App\Service;

use Systemeio\TestForCandidates\PaymentProcessor\PaypalPaymentProcessor;
use Systemeio\TestForCandidates\PaymentProcessor\StripePaymentProcessor;

class PaymentProcessorFactory
{
    public function create(string $type): PaypalPaymentProcessor|StripePaymentProcessor
    {
        return match ($type) {
            'paypal' => new PaypalPaymentProcessor(),
            'stripe' => new StripePaymentProcessor(),
            default => throw new \InvalidArgumentException("Unknown payment processor: {$type}"),
        };
    }
}

