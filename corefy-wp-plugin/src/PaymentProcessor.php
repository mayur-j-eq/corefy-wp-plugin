<?php

declare(strict_types=1);

namespace Corefy\WordPress;

use CorefyApiClient\PaymentProcessor as ApiPaymentProcessor;
use CorefyApiClient\PaymentRequestBuilder;
use Throwable;
use WC_Order;

class PaymentProcessor
{
    use ApiGatewayTrait;

    private readonly ?ApiPaymentProcessor $apiPaymentProcessor;

    public function __construct(private readonly Config $config)
    {
        $this->apiPaymentProcessor = $this->config->isConfigured()
            ? new ApiPaymentProcessor($this->createApiGateway($this->config))
            : null;
    }

    public function processPayment(WC_Order $order): array|false
    {
        if ($this->apiPaymentProcessor === null) {
            wc_add_notice('Payment configuration is incomplete.', 'error');

            return false;
        }

        try {
            $dto = PaymentRequestBuilder::build($this->buildOrderData($order));
            $responseDto = $this->apiPaymentProcessor->createPayment($dto);

            $attributes = $responseDto->getData()->getAttributes();

            if ($attributes->getStatus() !== 'process_pending' || $attributes->getResolution() !== 'ok') {
                wc_add_notice('Payment failed', 'error');

                return false;
            }

            return [
                'result' => 'success',
                'redirect' => $attributes->getHppUrl(),
            ];
        } catch (Throwable $e) {
            error_log('PaymentProcessor error: ' . $e->getMessage());
            wc_add_notice('An error occurred while processing the payment.', 'error');

            return false;
        }
    }

    private function buildOrderData(WC_Order $order): array
    {
        $customerId = $order->get_customer_id();
        $referenceId = $customerId ?: time();
        $successUrl = $order->get_checkout_order_received_url();

        return [
            'id' => $order->get_id(),
            'total' => $order->get_total(),
            'currency' => $order->get_currency(),
            'return_url' => $successUrl,
            'return_urls' => [
                'success' => $successUrl,
                'pending' => sprintf('%s&status=pending', $successUrl),
                'fail' => sprintf('%s&status=failed', $successUrl),
            ],
            'callback_url' => $this->config->getCallbackUrl(),
            'service' => sprintf('payment_card_%s_hpp', strtolower($order->get_currency())),
            'customer' => [
                'id' => $referenceId,
                'email' => $order->get_billing_email(),
                'name' => sprintf('%s %s', $order->get_billing_first_name(), $order->get_billing_last_name()),
                'address' => [
                    'full_address' => $order->get_formatted_billing_address(),
                    'country' => $order->get_billing_country(),
                    'region' => $order->get_billing_city(),
                    'city' => $order->get_billing_city(),
                    'street' => $order->get_billing_address_1(),
                    'post_code' => $order->get_billing_postcode(),
                ],
            ],
        ];
    }
}