<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Request;

use JMS\Serializer\Annotation as Serializer;

class PaymentDataDto
{
    #[Serializer\Type("string")]
    private string $type = 'payment-invoices';

    #[Serializer\Type(PaymentAttributesDto::class)]
    #[Serializer\SerializedName("attributes")]
    private PaymentAttributesDto $attributes;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getAttributes(): PaymentAttributesDto
    {
        return $this->attributes;
    }

    public function setAttributes(PaymentAttributesDto $attributes): self
    {
        $this->attributes = $attributes;

        return $this;
    }
}