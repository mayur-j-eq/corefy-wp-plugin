<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Request;

use JMS\Serializer\Annotation as Serializer;

class GatewayOptionsDto
{
    #[Serializer\Type(CardGateOptionsDto::class)]
    private CardGateOptionsDto $cardgate;

    public function getCardgate(): CardGateOptionsDto
    {
        return $this->cardgate;
    }

    public function setCardgate(CardGateOptionsDto $cardgate): self
    {
        $this->cardgate = $cardgate;

        return $this;
    }
}