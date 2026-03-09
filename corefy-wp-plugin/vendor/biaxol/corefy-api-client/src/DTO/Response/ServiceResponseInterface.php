<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response;

interface ServiceResponseInterface
{
    public function getData(): PaymentInvoiceDto|array|null;
}