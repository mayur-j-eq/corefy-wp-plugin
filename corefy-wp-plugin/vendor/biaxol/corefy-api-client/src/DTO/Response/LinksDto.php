<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response;

use JMS\Serializer\Annotation as Serializer;

class LinksDto
{
    #[Serializer\Type("string")]
    private string $self;

    public function getSelf(): string
    {
        return $this->self;
    }
}