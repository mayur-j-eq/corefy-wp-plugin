<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Request;

use JMS\Serializer\Annotation as Serializer;

class PaymentAttributesDto
{
    #[Serializer\Type("string")]
    #[Serializer\SerializedName("reference_id")]
    private string $referenceId;

    #[Serializer\Type("float")]
    private float $amount;

    #[Serializer\Type("string")]
    private string $currency;

    #[Serializer\Type("string")]
    private string $service;

    #[Serializer\Type("string")]
    private string $flow = 'charge';

    #[Serializer\Type("bool")]
    #[Serializer\SerializedName("test_mode")]
    private bool $testMode = true;

    #[Serializer\Type("string")]
    // private string $description;
    private ?string $description = null;

    #[Serializer\Type(GatewayOptionsDto::class)]
    #[Serializer\SerializedName("gateway_options")]
    private GatewayOptionsDto $gatewayOptions;

    #[Serializer\Type(CustomerDto::class)]
    private CustomerDto $customer;

    #[Serializer\Type("array<string, string>")]
    private array $metadata;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("return_url")]
    private string $returnUrl;

    #[Serializer\Type(ReturnUrlsDto::class)]
    #[Serializer\SerializedName("return_urls")]
    private ReturnUrlsDto $returnUrls;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("callback_url")]
    private string $callbackUrl;

    public function getReferenceId(): string
    {
        return $this->referenceId;
    }

    public function setReferenceId(string $referenceId): self
    {
        $this->referenceId = $referenceId;

        return $this;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function setAmount(float $amount): self
    {
        $this->amount = $amount;

        return $this;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    public function getService(): string
    {
        return $this->service;
    }

    public function setService(string $service): self
    {
        $this->service = $service;

        return $this;
    }

    public function getFlow(): string
    {
        return $this->flow;
    }

    public function setFlow(string $flow): self
    {
        $this->flow = $flow;

        return $this;
    }

    public function isTestMode(): bool
    {
        return $this->testMode;
    }

    public function setTestMode(bool $testMode): self
    {
        $this->testMode = $testMode;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getGatewayOptions(): GatewayOptionsDto
    {
        return $this->gatewayOptions;
    }

    public function setGatewayOptions(GatewayOptionsDto $gatewayOptions): self
    {
        $this->gatewayOptions = $gatewayOptions;

        return $this;
    }

    public function getCustomer(): CustomerDto
    {
        return $this->customer;
    }

    public function setCustomer(CustomerDto $customer): self
    {
        $this->customer = $customer;

        return $this;
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }

    public function setMetadata(array $metadata): self
    {
        $this->metadata = $metadata;

        return $this;
    }

    public function getReturnUrl(): string
    {
        return $this->returnUrl;
    }

    public function setReturnUrl(string $returnUrl): self
    {
        $this->returnUrl = $returnUrl;

        return $this;
    }

    public function getReturnUrls(): ReturnUrlsDto
    {
        return $this->returnUrls;
    }

    public function setReturnUrls(ReturnUrlsDto $returnUrls): self
    {
        $this->returnUrls = $returnUrls;

        return $this;
    }

    public function getCallbackUrl(): string
    {
        return $this->callbackUrl;
    }

    public function setCallbackUrl(string $callbackUrl): self
    {
        $this->callbackUrl = $callbackUrl;

        return $this;
    }
}
