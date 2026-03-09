<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response\PaymentServices;

use JMS\Serializer\Annotation as Serializer;

class LinksDto
{
    #[Serializer\Type("string")]
    private string $first;

    #[Serializer\Type("string")]
    private string $last;

    public function getFirst(): string
    {
        return $this->first;
    }

    public function getLast(): string
    {
        return $this->last;
    }
}