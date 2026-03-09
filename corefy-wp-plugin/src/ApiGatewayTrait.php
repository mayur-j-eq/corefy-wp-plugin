<?php

declare(strict_types=1);

namespace Corefy\WordPress;

use CorefyApiClient\Config as ApiConfig;
use CorefyApiClient\Gateway as ApiGateway;

trait ApiGatewayTrait
{
    private function createApiGateway(Config $config): ApiGateway
    {
        $apiConfig = new ApiConfig(
            $config->getGatewayUrl(),
            $config->getAccountId(),
            $config->getApiKey(),
            $config->isTestMode()
        );

        return new ApiGateway($apiConfig);
    }
}