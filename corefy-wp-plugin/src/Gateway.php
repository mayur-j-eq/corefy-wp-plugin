<?php

declare(strict_types=1);

namespace Corefy\WordPress;

use CorefyApiClient\Exception\ValidationException;
use WC_Payment_Gateway_CC;

class Gateway extends WC_Payment_Gateway_CC
{
    private PaymentProcessor $paymentProcessor;

    private static ?self $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function __construct()
    {
        $config = new Config();
        $this->paymentProcessor = new PaymentProcessor($config);

        $this->id = $config->id;
        $this->title = $config->title ?? 'Corefy Payment Gateway';
        $this->method_title = $config->methodTitle ?? 'Corefy';
        $this->method_description =$config->description ?? 'Corefy payment gateway integration';

        $this->init_form_fields();
        $this->init_settings();

        add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
    }

    public function init_form_fields(): void
    {
        $adminOptions = new AdminOptions();
        $this->form_fields = $adminOptions->getAdminOptionsArray();
    }

    /**
     * @throws ValidationException
     */
    public function process_payment($order_id): array|false
    {
        $order = wc_get_order($order_id);

        return $this->paymentProcessor->processPayment($order);
    }
}