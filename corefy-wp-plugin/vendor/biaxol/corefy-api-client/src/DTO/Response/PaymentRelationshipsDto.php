<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response;

use JMS\Serializer\Annotation as Serializer;


class PaymentRelationshipsDto
{
    #[Serializer\Type(RelationshipWrapperDto::class)]
    #[Serializer\SerializedName("payment-service")]
    private RelationshipWrapperDto $paymentService;

    #[Serializer\Type(RelationshipWrapperDto::class)]
    #[Serializer\SerializedName("payment-method")]
    private RelationshipWrapperDto $paymentMethod;

    #[Serializer\Type(RelationshipWrapperDto::class)]
    private RelationshipWrapperDto $customer;

    #[Serializer\Type(RelationshipWrapperDto::class)]
    #[Serializer\SerializedName("active-payment")]
    private RelationshipWrapperDto $activePayment;

    public function getPaymentService(): RelationshipWrapperDto
    {
        return $this->paymentService;
    }

    public function getPaymentMethod(): RelationshipWrapperDto
    {
        return $this->paymentMethod;
    }

    public function getCustomer(): RelationshipWrapperDto
    {
        return $this->customer;
    }

    public function getActivePayment(): RelationshipWrapperDto
    {
        return $this->activePayment;
    }
}