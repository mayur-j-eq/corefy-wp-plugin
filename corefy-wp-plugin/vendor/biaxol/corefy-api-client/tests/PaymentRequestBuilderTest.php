<?php

declare(strict_types=1);

namespace CorefyApiClient\Tests;

use CorefyApiClient\DTO\Request\PaymentAttributesDto;
use CorefyApiClient\PaymentRequestBuilder;
use Faker\Factory;
use Faker\Generator;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionException;

class PaymentRequestBuilderTest extends TestCase
{
    private static Generator $faker;

    public static function setUpBeforeClass(): void
    {
        self::$faker = Factory::create('de_DE');
    }

    public function testBuild(): void
    {
        $id = self::$faker->randomNumber();
        $total = self::$faker->randomFloat(2, 1, 1000);
        $currency = self::$faker->currencyCode();
        $service = self::$faker->word();
        $returnUrl = self::$faker->url();
        $callbackUrl = self::$faker->url();
        $customerId = self::$faker->uuid();
        $email = self::$faker->email();
        $phone = self::$faker->e164PhoneNumber();
        $country = self::$faker->countryCode();
        $metadata = ['vip' => self::$faker->boolean()];

        $orderData = [
            'id' => $id,
            'total' => $total,
            'currency' => $currency,
            'service' => $service,
            'return_url' => $returnUrl,
            'callback_url' => $callbackUrl,
            'customer' => [
                'id' => $customerId,
                'email' => $email,
                'name' => 'Jörn Schumacher B.Sc.',
                'phone' => $phone,
                'address' => [
                    'full_address' => 'Beckring 27
36030 Völklingen',
                    'country' => $country,
                    'region' => 'Àddrêss Nâmê 66',
                    'city' => 'ßeRlîn',
                    'street' => 'straße 120',
                    'post_code' => 'äöü 345',
                ],
                'metadata' => $metadata,
            ],
        ];

        $paymentRequestDto = PaymentRequestBuilder::build($orderData);

        $attributes = $paymentRequestDto->getData()->getAttributes();
        self::assertSame(sprintf('order-%s-%d', $id, time()), $attributes->getReferenceId());
        self::assertSame($total, $attributes->getAmount());
        self::assertSame($currency, $attributes->getCurrency());
        self::assertSame($service, $attributes->getService());
        self::assertSame($returnUrl, $attributes->getReturnUrl());
        self::assertSame($callbackUrl, $attributes->getCallbackUrl());

        $customer = $attributes->getCustomer();
        self::assertSame($customerId, $customer->getReferenceId());
        self::assertSame($email, $customer->getEmail());
        self::assertSame('Jorn Schumacher B Sc', $customer->getName());
        self::assertSame($phone, $customer->getPhone());

        $address = $customer->getAddress();
        self::assertSame('Beckring 27 36030 Volklingen', $address->getFullAddress());
        self::assertSame($country, $address->getCountry());
        self::assertSame('Address Name 66', $address->getRegion());
        self::assertSame('Sserlin', $address->getCity());
        self::assertSame('Strasse 120', $address->getStreet());
        self::assertSame('Aou 345', $address->getPostCode());
    }

    /**
     * @throws ReflectionException
     */
    public function testGenerateReferenceId(): void
    {
        $id = self::$faker->randomNumber();
        $orderData = ['id' => $id];
        $referenceId = (new ReflectionClass(PaymentRequestBuilder::class))
            ->getMethod('generateReferenceId')
            ->invoke(null, $orderData);

        self::assertMatchesRegularExpression(sprintf('/^order-%s-\d+$/', $id), $referenceId);
    }

    public function testBuildAttributes(): void
    {
        $id = self::$faker->randomNumber();
        $total = self::$faker->randomFloat(2, 1, 1000);
        $currency = self::$faker->currencyCode();
        $service = self::$faker->word();
        $returnUrl = self::$faker->url();
        $callbackUrl = self::$faker->url();

        $orderData = [
            'id' => $id,
            'total' => $total,
            'currency' => $currency,
            'service' => $service,
            'return_url' => $returnUrl,
            'callback_url' => $callbackUrl,
        ];

        $attributes = (new ReflectionClass(PaymentRequestBuilder::class))
            ->getMethod('buildAttributes')
            ->invoke(null, $orderData);

        self::assertInstanceOf(PaymentAttributesDto::class, $attributes);
        self::assertSame(sprintf('order-%s-%d', $id, time()), $attributes->getReferenceId());
        self::assertSame($total, $attributes->getAmount());
        self::assertSame($currency, $attributes->getCurrency());
        self::assertSame($service, $attributes->getService());
        self::assertSame($returnUrl, $attributes->getReturnUrl());
        self::assertSame($callbackUrl, $attributes->getCallbackUrl());
    }
}