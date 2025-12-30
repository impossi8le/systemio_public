<?php

namespace App\Validator\Constraint;

use App\Validator\TaxNumberValidator;
use Symfony\Component\Validator\Constraint;

#[\Attribute]
class TaxNumber extends Constraint
{
    public string $message = 'Invalid tax number format.';

    public function validatedBy(): string
    {
        return TaxNumberValidator::class;
    }
}

