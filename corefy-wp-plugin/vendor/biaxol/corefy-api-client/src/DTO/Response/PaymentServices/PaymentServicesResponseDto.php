<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response\PaymentServices;

use CorefyApiClient\DTO\Response\ServiceResponseInterface;
use JMS\Serializer\Annotation as Serializer;

class PaymentServicesResponseDto implements ServiceResponseInterface
{
    #[Serializer\Type(MetaDto::class)]
    private MetaDto $meta;

    #[Serializer\Type(LinksDto::class)]
    private LinksDto $links;

    #[Serializer\Type("array<CorefyApiClient\DTO\Response\PaymentServices\PaymentServiceDto>")]
    private array $data;

    public function getMeta(): MetaDto
    {
        return $this->meta;
    }

    public function getLinks(): LinksDto
    {
        return $this->links;
    }

    public function getData(): array
    {
        return $this->data;
    }
}