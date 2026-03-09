<?php

declare(strict_types=1);

namespace Corefy\WordPress;

use WC_Settings_API;

class Config extends WC_Settings_API
{
    private const OPTION_TITLE = 'title';
    private const OPTION_TEST_MODE = 'test_mode';
    private const OPTION_PUBLIC_KEY = 'public';
    private const OPTION_PRIVATE_KEY = 'private';
    private const OPTION_TEST_ENV = 'test';
    private const OPTION_LIVE_ENV = 'live';
    private const OPTION_ACCOUNT_ID = 'account_id';
    private const OPTION_API_KEY = 'api_key';
    private const OPTION_GATEWAY_URL = 'gateway_url';

    public $id;
    public string $title;
    public string $methodTitle;
    public string $description;
    public string $callbackEndpoint = '/callback';

    public AdminOptions $adminOptions;
    public CallbackHandler $callbackHandler;

    public function __construct()
    {
        $this->id = 'corefy';
        $this->title = $this->get_option(self::OPTION_TITLE);
        $this->methodTitle = 'Corefy';
        $this->description = 'Corefy payment gateway';
        $this->adminOptions = new AdminOptions();
        $this->callbackHandler = new CallbackHandler($this);
    }

    public function isTestMode(): bool
    {
        return $this->get_option(self::OPTION_TEST_MODE) === 'yes';
    }

    public function getPublicKey(): string
    {
        return $this->getKey(self::OPTION_PUBLIC_KEY);
    }

    public function getPrivateKey(): string
    {
        return $this->getKey(self::OPTION_PRIVATE_KEY);
    }

    private function getKey(string $type): string
    {
        $keyType = $this->isTestMode() ? self::OPTION_TEST_ENV : self::OPTION_LIVE_ENV;

        return $this->get_option(sprintf('%s_%s_key', $keyType, $type));
    }

    public function getAccountId(): string
    {
        return $this->get_option(self::OPTION_ACCOUNT_ID);
    }

    public function getApiKey(): string
    {
        return $this->get_option(self::OPTION_API_KEY);
    }

    public function getGatewayUrl(): string
    {
        return $this->get_option(self::OPTION_GATEWAY_URL);
    }

    public function getCallbackUrl(): string
    {
        return get_rest_url(false, $this->id . $this->callbackEndpoint);
    }

    public function isConfigured(): bool
    {
        return $this->getAccountId() && $this->getApiKey() && $this->getGatewayUrl();
    }
}