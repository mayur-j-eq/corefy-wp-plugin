<?php

declare(strict_types=1);

namespace CorefyApiClient;

use InvalidArgumentException;

class Config
{
    private string $baseUrl;
    private string $accountId;
    private string $apiKey;

    public function __construct(string $baseUrl, string $acountId, string $apiKey)
    {
        $this->setBaseUrl($baseUrl);
        $this->accountId = $acountId;
        $this->apiKey = $apiKey;
    }

    private function setBaseUrl(string $baseUrl): void
    {
        if (!filter_var($baseUrl, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('Invalid base URL provided.');
        }

        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    public function getAuthorizationHeader(): string
    {
        return 'Basic ' . base64_encode(sprintf('%s:%s', $this->getAccountId(), $this->getApiKey()));
    }
}