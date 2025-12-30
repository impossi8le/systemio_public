<?php

namespace App\Controller;

use App\Dto\PurchaseRequest;
use App\Service\PaymentService;
use App\Service\PriceCalculatorService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class PurchaseController extends AbstractController
{
    public function __construct(
        private SerializerInterface $serializer,
        private ValidatorInterface $validator,
        private PriceCalculatorService $priceCalculator,
        private PaymentService $paymentService
    ) {
    }

    #[Route('/purchase', name: 'purchase', methods: ['POST'])]
    public function purchase(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        $dto = $this->serializer->denormalize($data, PurchaseRequest::class);
        
        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }
            return new JsonResponse(['errors' => $errorMessages], Response::HTTP_BAD_REQUEST);
        }

        try {
            $price = $this->priceCalculator->calculate(
                $dto->product,
                $dto->taxNumber,
                $dto->couponCode
            );

            $this->paymentService->processPayment($dto->paymentProcessor, $price);

            return new JsonResponse(['success' => true, 'price' => $price], Response::HTTP_OK);
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => 'Payment processing failed: ' . $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
}

