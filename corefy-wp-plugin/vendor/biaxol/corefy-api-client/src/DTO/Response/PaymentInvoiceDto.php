<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response;

use JMS\Serializer\Annotation as Serializer;


class PaymentInvoiceDto
{
    #[Serializer\Type("string")]
    private string $type;

    #[Serializer\Type("string")]
    private string $id;

    #[Serializer\Type(PaymentAttributesDto::class)]
    private PaymentAttributesDto $attributes;

    #[Serializer\Type(PaymentRelationshipsDto::class)]
    private PaymentRelationshipsDto $relationships;

    #[Serializer\Type(LinksDto::class)]
    private LinksDto $links;

    public function getType(): string
    {
        return $this->type;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getAttributes(): PaymentAttributesDto
    {
        return $this->attributes;
    }

    public function getRelationships(): PaymentRelationshipsDto
    {
        return $this->relationships;
    }

    public function getLinks(): LinksDto
    {
        return $this->links;
    }
}