<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response\PaymentServices;

use JMS\Serializer\Annotation as Serializer;

class RelationshipDataDto
{
    #[Serializer\Type("string")]
    private string $type;

    #[Serializer\Type("string")]
    private string $id;

    public function getType(): string
    {
        return $this->type;
    }

    public function getId(): string
    {
        return $this->id;
    }
}