<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response\PaymentServices;

use JMS\Serializer\Annotation as Serializer;

class MetaDto
{
    #[Serializer\Type("int")]
    private int $total;

    #[Serializer\Type("int")]
    private int $pages;

    #[Serializer\Type("int")]
    private int $page;

    public function getTotal(): int
    {
        return $this->total;
    }

    public function getPages(): int
    {
        return $this->pages;
    }

    public function getPage(): int
    {
        return $this->page;
    }
}