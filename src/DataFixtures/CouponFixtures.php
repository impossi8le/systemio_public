<?php

namespace App\DataFixtures;

use App\Entity\Coupon;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CouponFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $coupons = [
            ['code' => 'D15', 'type' => Coupon::TYPE_FIXED, 'value' => '15.00'],
            ['code' => 'P10', 'type' => Coupon::TYPE_PERCENT, 'value' => '10.00'],
            ['code' => 'P100', 'type' => Coupon::TYPE_PERCENT, 'value' => '100.00'],
        ];

        foreach ($coupons as $couponData) {
            $coupon = new Coupon();
            $coupon->setCode($couponData['code']);
            $coupon->setType($couponData['type']);
            $coupon->setValue($couponData['value']);
            $manager->persist($coupon);
        }

        $manager->flush();
    }
}

