<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response\PaymentServices;

use JMS\Serializer\Annotation as Serializer;

class PaymentServiceRelationshipsDto
{
    #[Serializer\Type(RelationshipWrapperDto::class)]
    #[Serializer\SerializedName("payment-method")]
    private RelationshipWrapperDto $paymentMethod;

    #[Serializer\Type(RelationshipWrapperDto::class)]
    #[Serializer\SerializedName("payment-service")]
    private RelationshipWrapperDto $paymentService;

    public function getPaymentMethod(): RelationshipWrapperDto
    {
        return $this->paymentMethod;
    }

    public function getPaymentService(): RelationshipWrapperDto
    {
        return $this->paymentService;
    }
}