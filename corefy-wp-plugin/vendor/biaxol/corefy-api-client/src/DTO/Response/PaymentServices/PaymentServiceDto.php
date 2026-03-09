<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response\PaymentServices;

use JMS\Serializer\Annotation as Serializer;

class PaymentServiceDto
{
    #[Serializer\Type("string")]
    private string $type;

    #[Serializer\Type("string")]
    private string $id;

    #[Serializer\Type(PaymentServiceAttributesDto::class)]
    private PaymentServiceAttributesDto $attributes;

    #[Serializer\Type(PaymentServiceRelationshipsDto::class)]
    private PaymentServiceRelationshipsDto $relationships;

    #[Serializer\Type(ItemLinksDto::class)]
    private ItemLinksDto $links;

    public function getType(): string
    {
        return $this->type;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getAttributes(): PaymentServiceAttributesDto
    {
        return $this->attributes;
    }

    public function getRelationships(): PaymentServiceRelationshipsDto
    {
        return $this->relationships;
    }

    public function getLinks(): ItemLinksDto
    {
        return $this->links;
    }
}