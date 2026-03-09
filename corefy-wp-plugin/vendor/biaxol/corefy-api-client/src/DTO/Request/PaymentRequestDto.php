<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Request;

use JMS\Serializer\Annotation as Serializer;

class PaymentRequestDto
{
    #[Serializer\Type(PaymentDataDto::class)]
    private PaymentDataDto $data;

    public function getData(): PaymentDataDto
    {
        return $this->data;
    }

    public function setData(PaymentDataDto $data): self
    {
        $this->data = $data;

        return $this;
    }
}