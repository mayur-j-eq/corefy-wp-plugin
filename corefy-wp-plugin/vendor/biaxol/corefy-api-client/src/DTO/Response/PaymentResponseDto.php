<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response;

use JMS\Serializer\Annotation as Serializer;

class PaymentResponseDto implements ServiceResponseInterface
{
    #[Serializer\Type(PaymentInvoiceDto::class)]
    private PaymentInvoiceDto $data;

    public function getData(): PaymentInvoiceDto
    {
        return $this->data;
    }
}