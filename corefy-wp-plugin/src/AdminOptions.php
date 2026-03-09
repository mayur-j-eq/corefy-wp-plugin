<?php

declare(strict_types=1);

namespace Corefy\WordPress;

class AdminOptions
{
    use ApiGatewayTrait;

    private array $adminOptions = [
        'enabled' => [
            'title' => 'Enable/Disable',
            'type' => 'checkbox',
            'label' => 'Enable payment',
            'default' => 'yes',
        ],
        'title' => [
            'title' => 'Title',
            'type' => 'text',
            'default' => 'Corefy payment',
        ],
        'information' => [
            'type' => 'title',
            'description' => 'Find settings in <a href="https://dashboard.paycore.io/commerce/accounts" target="_blank">Corefy dashboard</a>. Select the corresponding commerce account and click the "Integration" tab.',
        ],
        'test_mode' => [
            'title' => 'Test Mode',
            'type' => 'checkbox',
            'label' => 'Enable test mode',
        ],
        'account_data' => [
            'title' => 'Account Information',
            'type' => 'title',
        ],
        'account_id' => [
            'title' => 'Account ID',
            'type' => 'text',
        ],
        'api_key' => [
            'title' => 'API Key',
            'type' => 'text',
        ],
        'gateway_url' => [
            'title' => 'Commerce API URL',
            'type' => 'text',
        ],
        'live_keys' => [
            'title' => 'Live Keys',
            'type' => 'title',
        ],
        'live_public_key' => [
            'title' => 'Live Public Key',
            'type' => 'text',
        ],
        'live_private_key' => [
            'title' => 'Live Private Key',
            'type' => 'text',
        ],
        'test_keys' => [
            'title' => 'Test Keys',
            'type' => 'title',
            'description' => 'These keys will be used if test mode is enabled.',
        ],
        'test_public_key' => [
            'title' => 'Test Public Key',
            'type' => 'text',
        ],
        'test_private_key' => [
            'title' => 'Test Private Key',
            'type' => 'text',
        ],
    ];

    public function getAdminOptionsArray(): array
    {
        return $this->adminOptions;
    }
}