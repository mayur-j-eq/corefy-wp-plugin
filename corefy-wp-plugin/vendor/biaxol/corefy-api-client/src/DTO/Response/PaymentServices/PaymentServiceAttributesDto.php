<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response\PaymentServices;

use JMS\Serializer\Annotation as Serializer;

class PaymentServiceAttributesDto
{
    #[Serializer\Type("string")]
    private string $service;

    #[Serializer\Type("string")]
    private string $serviceMethod;

    #[Serializer\Type("string")]
    private string $serviceCurrency;

    #[Serializer\Type("bool")]
    private bool $active;

    #[Serializer\Type("bool")]
    private bool $enabled;

    #[Serializer\Type("float")]
    private float $amountMin;

    #[Serializer\Type("float")]
    private float $amountMax;

    #[Serializer\Type("float")]
    private float $feeMin;

    #[Serializer\Type("float")]
    private float $feeMax;

    #[Serializer\Type("float")]
    private float $feeRate;

    #[Serializer\Type("float")]
    private float $feeFix;

    #[Serializer\Type("float")]
    private float $chargebackFeeMin;

    #[Serializer\Type("float")]
    private float $chargebackFeeMax;

    #[Serializer\Type("float")]
    private float $chargebackFeeRate;

    #[Serializer\Type("float")]
    private float $chargebackFeeFixed;

    #[Serializer\Type("float")]
    private float $refundFeeMin;

    #[Serializer\Type("float")]
    private float $refundFeeMax;

    #[Serializer\Type("float")]
    private float $refundFeeRate;

    #[Serializer\Type("float")]
    private float $refundFeeFixed;

    #[Serializer\Type("int")]
    private int $reserveLifetime;

    #[Serializer\Type("array")]
    private array $reserveOptions;

    #[Serializer\Type("float")]
    private float $reserveRate;

    #[Serializer\Type("string")]
    private string $currency;

    #[Serializer\Type("bool")]
    private bool $testMode;

    public function getService(): string
    {
        return $this->service;
    }

    public function getServiceMethod(): string
    {
        return $this->serviceMethod;
    }

    public function getServiceCurrency(): string
    {
        return $this->serviceCurrency;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function getAmountMin(): float
    {
        return $this->amountMin;
    }

    public function getAmountMax(): float
    {
        return $this->amountMax;
    }

    public function getFeeMin(): float
    {
        return $this->feeMin;
    }

    public function getFeeMax(): float
    {
        return $this->feeMax;
    }

    public function getFeeRate(): float
    {
        return $this->feeRate;
    }

    public function getFeeFix(): float
    {
        return $this->feeFix;
    }

    public function getChargebackFeeMin(): float
    {
        return $this->chargebackFeeMin;
    }

    public function getChargebackFeeMax(): float
    {
        return $this->chargebackFeeMax;
    }

    public function getChargebackFeeRate(): float
    {
        return $this->chargebackFeeRate;
    }

    public function getChargebackFeeFixed(): float
    {
        return $this->chargebackFeeFixed;
    }

    public function getRefundFeeMin(): float
    {
        return $this->refundFeeMin;
    }

    public function getRefundFeeMax(): float
    {
        return $this->refundFeeMax;
    }

    public function getRefundFeeRate(): float
    {
        return $this->refundFeeRate;
    }

    public function getRefundFeeFixed(): float
    {
        return $this->refundFeeFixed;
    }

    public function getReserveLifetime(): int
    {
        return $this->reserveLifetime;
    }

    public function getReserveOptions(): array
    {
        return $this->reserveOptions;
    }

    public function getReserveRate(): float
    {
        return $this->reserveRate;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function isTestMode(): bool
    {
        return $this->testMode;
    }
}