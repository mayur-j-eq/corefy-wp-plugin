<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Request;

use JMS\Serializer\Annotation as Serializer;

class CardGateOptionsDto
{
    #[Serializer\Type("bool")]
    private bool $tokenize;

    public function isTokenize(): bool
    {
        return $this->tokenize;
    }

    public function setTokenize(bool $tokenize): self
    {
        $this->tokenize = $tokenize;

        return $this;
    }
}