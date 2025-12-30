<?php

namespace App\Service;

use App\Repository\CouponRepository;
use App\Repository\ProductRepository;
use App\Validator\TaxNumberValidator;

class PriceCalculatorService
{
    public function __construct(
        private ProductRepository $productRepository,
        private CouponRepository $couponRepository
    ) {
    }

    public function calculate(int $productId, string $taxNumber, ?string $couponCode = null): float
    {
        $product = $this->productRepository->find($productId);
        if (!$product) {
            throw new \InvalidArgumentException('Product not found');
        }

        $basePrice = (float) $product->getPrice();
        
        // Apply coupon discount if provided
        if ($couponCode) {
            $coupon = $this->couponRepository->findOneBy(['code' => $couponCode]);
            if (!$coupon) {
                throw new \InvalidArgumentException('Coupon not found');
            }

            if ($coupon->isFixed()) {
                $basePrice = max(0, $basePrice - (float) $coupon->getValue());
            } elseif ($coupon->isPercent()) {
                $discount = $basePrice * ((float) $coupon->getValue() / 100);
                $basePrice = $basePrice - $discount;
            }
        }

        // Apply tax
        $taxRate = TaxNumberValidator::getTaxRate($taxNumber);
        if ($taxRate === null) {
            throw new \InvalidArgumentException('Invalid tax number');
        }

        $finalPrice = $basePrice * (1 + $taxRate / 100);

        return round($finalPrice, 2);
    }
}

