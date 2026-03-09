<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response;

use JMS\Serializer\Annotation as Serializer;

class ReturnUrlsDto
{
    #[Serializer\Type("string")]
    private string $fail;

    #[Serializer\Type("string")]
    private string $pending;

    #[Serializer\Type("string")]
    private string $success;

    public function getFail(): string
    {
        return $this->fail;
    }

    public function getPending(): string
    {
        return $this->pending;
    }

    public function getSuccess(): string
    {
        return $this->success;
    }
}
