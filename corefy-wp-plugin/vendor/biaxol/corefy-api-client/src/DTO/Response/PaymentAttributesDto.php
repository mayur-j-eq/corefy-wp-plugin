<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Response;

use JMS\Serializer\Annotation as Serializer;


class PaymentAttributesDto
{
    #[Serializer\Type("string")]
    private string $status;

    #[Serializer\Type("string")]
    private string $resolution;

    #[Serializer\Type("bool")]
    #[Serializer\SerializedName("moderation_required")]
    private bool $moderationRequired;

    #[Serializer\Type("float")]
    private float $amount;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("payment_amount")]
    private float $paymentAmount;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("service_amount")]
    private float $serviceAmount;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("payment_service_amount")]
    private float $paymentServiceAmount;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("exchange_rate")]
    private float $exchangeRate;

    #[Serializer\Type("string")]
    private string $currency;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("service_currency")]
    private string $serviceCurrency;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("reference_id")]
    private string $referenceId;

    #[Serializer\Type("bool")]
    #[Serializer\SerializedName("test_mode")]
    private bool $testMode;

    #[Serializer\Type("float")]
    private float $fee;

    #[Serializer\Type("float")]
    private float $deposit;

    #[Serializer\Type("string")]
    private ?string $processed;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("processed_amount")]
    private ?float $processedAmount;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("refunded_amount")]
    private ?float $refundedAmount;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("refunded_fee")]
    private ?float $refundedFee;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("processed_fee")]
    private ?float $processedFee;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("processed_deposit")]
    private ?float $processedDeposit;

    #[Serializer\Type("float")]
    private ?float $failed;

    #[Serializer\Type("array<string, string>")]
    private array $metadata;

    #[Serializer\Type(FlowDataDto::class)]
    #[Serializer\SerializedName("flow_data")]
    private FlowDataDto $flowData;

    #[Serializer\Type("string")]
    private string $flow;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("payment_flow")]
    private string $paymentFlow;

    #[Serializer\Type("int")]
    private int $created;

    #[Serializer\Type("int")]
    private int $updated;

    #[Serializer\Type("string")]
    private ?string $payload;

    #[Serializer\Type("string")]
    private ?string $description = null;

    #[Serializer\Type("string")]
    private ?string $descriptor;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("callback_url")]
    private string $callbackUrl;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("return_url")]
    private string $returnUrl;

    #[Serializer\Type(ReturnUrlsDto::class)]
    #[Serializer\SerializedName("return_urls")]
    private ReturnUrlsDto $returnUrls;

    #[Serializer\Type("string")]
    private string $source;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("hpp_url")]
    private string $hppUrl;

    #[Serializer\Type("array")]
    private array $refunds;

    #[Serializer\Type("array")]
    private array $reserves;

    #[Serializer\Type("array")]
    #[Serializer\SerializedName("callback_logs")]
    private array $callbackLogs;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("charged_back_amount")]
    private ?float $chargedBackAmount;

    #[Serializer\Type("bool")]
    #[Serializer\SerializedName("charged_back")]
    private ?bool $chargedBack;

    #[Serializer\Type("array")]
    #[Serializer\SerializedName("reserve_options")]
    private ?array $reserveOptions;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("estimated_processed_amount")]
    private float $estimatedProcessedAmount;

    #[Serializer\Type("float")]
    #[Serializer\SerializedName("estimated_processed_fee")]
    private float $estimatedProcessedFee;

    #[Serializer\Type(EstimatedFeeSetDto::class)]
    #[Serializer\SerializedName("estimated_fee_set")]
    private EstimatedFeeSetDto $estimatedFeeSet;

    #[Serializer\Type("array<string, mixed>")]
    private ?array $options;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("ledger_payload")]
    private ?string $ledgerPayload;

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getResolution(): string
    {
        return $this->resolution;
    }

    public function isModerationRequired(): bool
    {
        return $this->moderationRequired;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getPaymentAmount(): float
    {
        return $this->paymentAmount;
    }

    public function getServiceAmount(): float
    {
        return $this->serviceAmount;
    }

    public function getPaymentServiceAmount(): float
    {
        return $this->paymentServiceAmount;
    }

    public function getExchangeRate(): float
    {
        return $this->exchangeRate;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getServiceCurrency(): string
    {
        return $this->serviceCurrency;
    }

    public function getReferenceId(): string
    {
        return $this->referenceId;
    }

    public function isTestMode(): bool
    {
        return $this->testMode;
    }

    public function getFee(): float
    {
        return $this->fee;
    }

    public function getDeposit(): float
    {
        return $this->deposit;
    }

    public function getProcessed(): ?string
    {
        return $this->processed;
    }

    public function getProcessedAmount(): ?float
    {
        return $this->processedAmount;
    }

    public function getRefundedAmount(): ?float
    {
        return $this->refundedAmount;
    }

    public function getRefundedFee(): ?float
    {
        return $this->refundedFee;
    }

    public function getProcessedFee(): ?float
    {
        return $this->processedFee;
    }

    public function getProcessedDeposit(): ?float
    {
        return $this->processedDeposit;
    }

    public function getFailed(): ?float
    {
        return $this->failed;
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }

    public function getFlowData(): FlowDataDto
    {
        return $this->flowData;
    }

    public function getFlow(): string
    {
        return $this->flow;
    }

    public function getPaymentFlow(): string
    {
        return $this->paymentFlow;
    }

    public function getCreated(): int
    {
        return $this->created;
    }

    public function getUpdated(): int
    {
        return $this->updated;
    }

    public function getPayload(): ?string
    {
        return $this->payload;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDescriptor(): ?string
    {
        return $this->descriptor;
    }

    public function getCallbackUrl(): string
    {
        return $this->callbackUrl;
    }

    public function getReturnUrl(): string
    {
        return $this->returnUrl;
    }

    public function getReturnUrls(): ReturnUrlsDto
    {
        return $this->returnUrls;
    }

    public function getSource(): string
    {
        return $this->source;
    }

    public function getHppUrl(): string
    {
        return $this->hppUrl;
    }

    public function getRefunds(): array
    {
        return $this->refunds;
    }

    public function getReserves(): array
    {
        return $this->reserves;
    }

    public function getCallbackLogs(): array
    {
        return $this->callbackLogs;
    }

    public function getChargedBackAmount(): ?float
    {
        return $this->chargedBackAmount;
    }

    public function getChargedBack(): ?bool
    {
        return $this->chargedBack;
    }

    public function getReserveOptions(): ?array
    {
        return $this->reserveOptions;
    }

    public function getEstimatedProcessedAmount(): float
    {
        return $this->estimatedProcessedAmount;
    }

    public function getEstimatedProcessedFee(): float
    {
        return $this->estimatedProcessedFee;
    }

    public function getEstimatedFeeSet(): EstimatedFeeSetDto
    {
        return $this->estimatedFeeSet;
    }

    public function getOptions(): ?array
    {
        return $this->options;
    }

    public function getLedgerPayload(): ?string
    {
        return $this->ledgerPayload;
    }
}
