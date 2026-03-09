<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response;

use JMS\Serializer\Annotation as Serializer;

class EstimatedFeeSetDto
{
    #[Serializer\Type("string")]
    private string $fixed;

    #[Serializer\Type("string")]
    private string $rate;

    #[Serializer\Type("string")]
    private string $max;

    #[Serializer\Type("string")]
    private string $min;

    public function getFixed(): string
    {
        return $this->fixed;
    }

    public function getRate(): string
    {
        return $this->rate;
    }

    public function getMax(): string
    {
        return $this->max;
    }

    public function getMin(): string
    {
        return $this->min;
    }
}