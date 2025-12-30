<?php

namespace App\Validator;

use App\Validator\Constraint\TaxNumber;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class TaxNumberValidator extends ConstraintValidator
{
    private const PATTERNS = [
        'DE' => '/^DE\d{9}$/',  // DEXXXXXXXXX
        'IT' => '/^IT\d{11}$/', // ITXXXXXXXXXXX
        'GR' => '/^GR\d{9}$/',  // GRXXXXXXXXX
        'FR' => '/^FR[A-Z]{2}\d{9}$/', // FRYYXXXXXXXXX
    ];

    public function validate($value, Constraint $constraint): void
    {
        if (!$constraint instanceof TaxNumber) {
            throw new UnexpectedTypeException($constraint, TaxNumber::class);
        }

        if (null === $value || '' === $value) {
            return;
        }

        $value = (string) $value;
        $countryCode = substr($value, 0, 2);

        if (!isset(self::PATTERNS[$countryCode])) {
            $this->context->buildViolation($constraint->message)
                ->addViolation();
            return;
        }

        if (!preg_match(self::PATTERNS[$countryCode], $value)) {
            $this->context->buildViolation($constraint->message)
                ->addViolation();
        }
    }

    public static function getCountryCode(string $taxNumber): ?string
    {
        $countryCode = substr($taxNumber, 0, 2);
        return isset(self::PATTERNS[$countryCode]) ? $countryCode : null;
    }

    public static function getTaxRate(string $taxNumber): ?float
    {
        $countryCode = self::getCountryCode($taxNumber);
        
        return match ($countryCode) {
            'DE' => 19.0,
            'IT' => 22.0,
            'FR' => 20.0,
            'GR' => 24.0,
            default => null,
        };
    }
}

