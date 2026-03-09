<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response;

use JMS\Serializer\Annotation as Serializer;

class FlowDataDto
{
    #[Serializer\Type("string")]
    private string $action;

    #[Serializer\Type("string")]
    private string $method;

    #[Serializer\Type("array")]
    private array $params;

    #[Serializer\Type("array<string, string>")]
    private array $metadata;

    public function getAction(): string
    {
        return $this->action;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getParams(): array
    {
        return $this->params;
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }
}
