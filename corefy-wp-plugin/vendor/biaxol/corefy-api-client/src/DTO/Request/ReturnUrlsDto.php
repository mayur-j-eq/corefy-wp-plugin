<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Request;

use JMS\Serializer\Annotation as Serializer;

class ReturnUrlsDto
{
    #[Serializer\Type("string")]
    private string $success;

    #[Serializer\Type("string")]
    private string $pending;

    #[Serializer\Type("string")]
    private string $fail;

    public function __construct(string $success, string $pending, string $fail)
    {
        $this->setSuccess($success)
            ->setPending($pending)
            ->setFail($fail);
    }
    public function getSuccess(): string
    {
        return $this->success;
    }

    public function setSuccess(string $success): self
    {
        $this->success = $success;

        return $this;
    }

    public function getPending(): string
    {
        return $this->pending;
    }

    public function setPending(string $pending): self
    {
        $this->pending = $pending;

        return $this;
    }

    public function getFail(): string
    {
        return $this->fail;
    }

    public function setFail(string $fail): self
    {
        $this->fail = $fail;

        return $this;
    }
}  