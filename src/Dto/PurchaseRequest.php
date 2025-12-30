<?php

namespace App\Dto;

use App\Validator\Constraint\TaxNumber;
use Symfony\Component\Validator\Constraints as Assert;

class PurchaseRequest
{
    #[Assert\NotBlank]
    #[Assert\Type('integer')]
    #[Assert\Positive]
    public ?int $product = null;

    #[Assert\NotBlank]
    #[TaxNumber]
    public ?string $taxNumber = null;

    #[Assert\Type('string')]
    public ?string $couponCode = null;

    #[Assert\NotBlank]
    #[Assert\Choice(choices: ['paypal', 'stripe'])]
    public ?string $paymentProcessor = null;
}

