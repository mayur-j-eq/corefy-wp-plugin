<?php

declare(strict_types=1);

namespace Corefy\WordPress;

use JsonException;
use WC_Order;
use WP_REST_Request;
use WP_REST_Response;

class CallbackHandler
{
    private Config $config;

    public function __construct(Config $config)
    {
        $this->config = $config;

        $this->registerCallbackRoute();
    }

    public function registerCallbackRoute(): void
    {
        add_action('rest_api_init', [$this, 'registerRoute']);
    }

    public function registerRoute(): void
    {
        register_rest_route(
            $this->config->id,
            '/callback',
            [
                'methods' => 'POST',
                'callback' => [$this, 'handleCallback'],
                'permission_callback' => '__return_true',
            ]
        );
    }

    public function handleCallback(WP_REST_Request $request): WP_REST_Response
    {
        $body = $request->get_body();
        error_log('Callback body: ' . $body);

        if (!$this->isValidRequest($request)) {
            return $this->createErrorResponse('Invalid signature', 403);
        }

        $callbackData = $this->decodeCallbackData($body);
        if (!$callbackData) {
            return $this->createErrorResponse('Invalid JSON', 400);
        }

        $orderId = $callbackData['data']['attributes']['metadata']['order_id'] ?? null;
        if (!$orderId) {
            return $this->createErrorResponse('Order ID not found in callback data', 400);
        }

        $order = wc_get_order($orderId);
        if (!$order) {
            return $this->createErrorResponse('Order not found', 404);
        }

        return $this->processOrderCallback($order, $callbackData);
    }

    private function decodeCallbackData(string $body): ?array
    {
        try {
            return json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            error_log('JSON decoding error: ' . $e->getMessage());

            return null;
        }
    }

    private function createErrorResponse(string $message, int $statusCode): WP_REST_Response
    {
        return new WP_REST_Response(['error' => $message], $statusCode);
    }

    private function isValidRequest(WP_REST_Request $request): bool
    {
        $body = $request->get_body();
        $receivedSignature = (string) $request->get_header('X-Signature');

        return hash_equals($this->generateSignature($body), $receivedSignature);
    }

    private function generateSignature(string $body): string
    {
        $secret = $this->config->getPrivateKey();
        $data = sprintf('%s%s%s', $secret, $body, $secret);
        $hash = hash('sha1', $data, true);

        return base64_encode($hash);
    }

    private function processOrderCallback(WC_Order $order, array $callbackData): WP_REST_Response
    {
        $paymentStatus = $callbackData['data']['attributes']['status'] ?? null;
        $resolution = $callbackData['data']['attributes']['resolution'] ?? null;

        return match ($paymentStatus) {
            'process_pending' => new WP_REST_Response('Process pending status received', 200),
            'processed' => $this->handleProcessedPayment($order),
            'process_failed' => $this->handleFailedPayment($order, $resolution),
            default => new WP_REST_Response('Unhandled status', 200),
        };
    }

    private function handleProcessedPayment(WC_Order $order): WP_REST_Response
    {
        $order->payment_complete();

        return new WP_REST_Response('Payment successful', 200);
    }

    private function handleFailedPayment(WC_Order $order, ?string $resolution): WP_REST_Response
    {
        $resolutionText = $resolution ?? __('No resolution provided', 'woocommerce');
        $note = sprintf('%s. Reason: "%s"', __('Payment failed', 'woocommerce'), $resolutionText);

        $failedStatus = 'failed';
        if ($order->get_status() !== $failedStatus) {
            $order->update_status($failedStatus, $note);
        } else {
            $order->add_order_note(sprintf('Callback resolution: "%s"', $resolutionText));
        }

        return new WP_REST_Response('Payment failed', 200);
    }
}