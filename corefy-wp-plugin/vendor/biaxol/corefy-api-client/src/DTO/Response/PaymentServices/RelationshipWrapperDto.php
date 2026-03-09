<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response\PaymentServices;

use JMS\Serializer\Annotation as Serializer;

class RelationshipWrapperDto
{
    #[Serializer\Type(RelationshipDataDto::class)]
    private RelationshipDataDto $data;

    public function getData(): RelationshipDataDto
    {
        return $this->data;
    }
}