<?php

namespace CorefyApiClient;

use CorefyApiClient\DTO\Request\PaymentRequestDto;
use CorefyApiClient\DTO\Response\PaymentResponseDto;
use CorefyApiClient\Exception\ValidationException;

class PaymentProcessor
{
    public function __construct(
        private Gateway $gateway
    ) {
    }

    /**
     * Creates a payment.
     *
     * @throws ValidationException
     */
    public function createPayment(PaymentRequestDto $dto): PaymentResponseDto
    {
        $this->validateRequest($dto);

        return $this->gateway->createPayment($dto);
    }

    /**
     * Validates the payment request DTO.
     *
     * @throws ValidationException
     */
    private function validateRequest(PaymentRequestDto $dto): void
    {
        $attributes = $dto->getData()->getAttributes();

        if ($attributes->getAmount() <= 0) {
            throw new ValidationException('Amount must be greater than zero.');
        }

        if (empty($attributes->getCurrency())) {
            throw new ValidationException('Currency is required.');
        }
    }
}