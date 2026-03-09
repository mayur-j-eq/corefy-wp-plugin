<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response\PaymentServices;

use JMS\Serializer\Annotation as Serializer;

class ItemLinksDto
{
    #[Serializer\Type("string")]
    private string $self;

    public function getSelf(): string
    {
        return $this->self;
    }
}