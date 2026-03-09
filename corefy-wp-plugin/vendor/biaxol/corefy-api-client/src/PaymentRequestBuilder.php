<?php

declare(strict_types=1);

namespace CorefyApiClient;

use CorefyApiClient\DTO\Request\PaymentAttributesDto;
use CorefyApiClient\DTO\Request\CustomerDto;
use CorefyApiClient\DTO\Request\AddressDto;
use CorefyApiClient\DTO\Request\PaymentDataDto;
use CorefyApiClient\DTO\Request\PaymentRequestDto;
use Behat\Transliterator\Transliterator;

class PaymentRequestBuilder
{
    private const DEFAULT_CURRENCY = 'USD';

    public static function build(array $orderData): PaymentRequestDto
    {
        $attributesDto = self::buildAttributes($orderData);
        $paymentDataDto = new PaymentDataDto();
        $paymentDataDto->setAttributes($attributesDto);

        $paymentRequestDto = new PaymentRequestDto();
        $paymentRequestDto->setData($paymentDataDto);

        return $paymentRequestDto;
    }

    private static function buildAttributes(array $orderData): PaymentAttributesDto
    {
        $attributes = new PaymentAttributesDto();

        $testMode = (bool) ($_ENV['COREFY_TEST_MODE'] ?? false);

        $attributes->setReferenceId(self::generateReferenceId($orderData))
            ->setAmount((float) ($orderData['total'] ?? 0.0))
            ->setCurrency($orderData['currency'] ?? self::DEFAULT_CURRENCY)
            ->setService($orderData['service'] ?? 'default')
            ->setFlow('charge')
            ->setTestMode($testMode)
            ->setReturnUrl($orderData['return_url'] ?? '')
            ->setCallbackUrl($orderData['callback_url'] ?? '')
            ->setMetadata(['order_id' => $orderData['id'] ?? null])
            ->setCustomer(self::buildCustomer($orderData['customer'] ?? []));

        return $attributes;
    }

    private static function generateReferenceId(array $orderData): string
    {
        return sprintf('order-%s-%d', $orderData['id'] ?? 'unknown', time());
    }


    private static function buildCustomer(array $customerData): CustomerDto
    {
        $customer = new CustomerDto();

        $customer
            ->setReferenceId((string) ($customerData['id'] ?? 'unknown'))
            ->setEmail($customerData['email'] ?? '')
            ->setName(self::transliterate($customerData['name'] ?? ''))
            ->setPhone($customerData['phone'] ?? '')
            ->setAddress(self::buildAddress($customerData['address'] ?? []))
            ->setMetadata($customerData['metadata'] ?? []);

        return $customer;
    }


    private static function buildAddress(array $addressData): AddressDto
    {
        $address = new AddressDto();

        $address
            ->setFullAddress(self::transliterate($addressData['full_address'] ?? ''))
            ->setCountry($addressData['country'] ?? '')
            ->setRegion(self::transliterate($addressData['region'] ?? ''))
            ->setCity(self::transliterate($addressData['city'] ?? ''))
            ->setStreet(self::transliterate($addressData['street'] ?? ''))
            ->setPostCode(self::transliterate($addressData['post_code'] ?? ''));

        return $address;
    }

    private static function transliterate(string $value): string
    {
        $transliterated =  Transliterator::transliterate($value, ' ');

        return mb_convert_case($transliterated, MB_CASE_TITLE, 'UTF-8');
    }
}