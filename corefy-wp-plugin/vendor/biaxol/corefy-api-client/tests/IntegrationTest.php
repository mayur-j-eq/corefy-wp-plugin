<?php

declare(strict_types=1);

namespace CorefyApiClient\Tests;

use CorefyApiClient\Config;
use CorefyApiClient\DTO\Request\AddressDto;
use CorefyApiClient\DTO\Request\CardGateOptionsDto;
use CorefyApiClient\DTO\Request\CustomerDto;
use CorefyApiClient\DTO\Request\GatewayOptionsDto;
use CorefyApiClient\DTO\Request\PaymentAttributesDto;
use CorefyApiClient\DTO\Request\PaymentDataDto;
use CorefyApiClient\DTO\Request\PaymentRequestDto;
use CorefyApiClient\DTO\Request\ReturnUrlsDto;
use CorefyApiClient\Exception\ApiException;
use CorefyApiClient\Gateway;
use Dotenv\Dotenv;
use Faker\Factory;
use Faker\Generator;
use PHPUnit\Framework\TestCase;

class IntegrationTest extends TestCase
{
    private static Gateway $gateway;
    private static Generator $faker;

    public static function setUpBeforeClass(): void
    {
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();

        self::$faker = Factory::create();
        self::$gateway = self::createGateway();
    }

    private static function createGateway(): Gateway
    {
        $config = new Config(
            $_ENV['COREFY_API_BASE_URL'],
            $_ENV['COREFY_API_CLIENT_KEY'],
            $_ENV['COREFY_API_CLIENT_SECRET'],
        );

        return new Gateway($config);
    }

    public function testCreatePaymentInvoice(): string
    {
        $faker = self::$faker;
        $gateway = self::$gateway;
        $dto = new PaymentRequestDto();
        $paymentData = new PaymentDataDto();
        $attributes = new PaymentAttributesDto();

        $uuid = $faker->uuid;
        $amount = $faker->randomFloat(2, 1, 1000);
        $description = $faker->sentence;
        $currency = 'EUR';
        $serviceCode = 'payment_card_eur_hpp';

        $attributes->setReferenceId($uuid)
            ->setAmount($amount)
            ->setCurrency($currency)
            ->setService($serviceCode)
            ->setTestMode(true);

        $customer = new CustomerDto();
        $address = new AddressDto();

        $fullAddress = $faker->address;
        $country = $faker->countryCode;
        $city = $faker->city;
        $region = $faker->city;
        $street = $faker->streetName;
        $postCode = $faker->postcode;

        $address->setFullAddress($fullAddress)
            ->setCountry($country)
            ->setCity($city)
            ->setRegion($region)
            ->setStreet($street)
            ->setPostCode($postCode);

        $customerMeta1 = $faker->sentence();
        $customerMeta2 = $faker->sentence();

        $customerMetadata = [
            'name_meta1' => $customerMeta1,
            'email_meta2' => $customerMeta2,
        ];

        $customerUuid = $faker->uuid;
        $email = $faker->email;
        $name = $faker->name;
        $phone = $faker->phoneNumber;
        $dateOfBirth = $faker->date();

        $customer->setAddress($address)
            ->setMetadata($customerMetadata)
            ->setReferenceId($customerUuid)
            ->setEmail($email)
            ->setName($name)
            ->setPhone($phone)
            ->setDateOfBirth($dateOfBirth);

        $invoiceMeta1 = $faker->sentence();
        $invoiceMeta2 = $faker->sentence();

        $invoiceMetadata = [
            'invoice_meta1' => $invoiceMeta1,
            'invoice_meta2' => $invoiceMeta2,
        ];

        $gatewayOptions = (new GatewayOptionsDto())->setCardgate((new CardGateOptionsDto())->setTokenize(false));

        $successUrl = $faker->url;
        $cancelUrl = $faker->url;
        $failUrl = $faker->url;
        $returnUrl = $faker->url;
        $callbackUrl = $faker->url;

        $attributes->setCustomer($customer)
            ->setMetadata($invoiceMetadata)
            ->setGatewayOptions($gatewayOptions)
            ->setTestMode(true)
            ->setDescription($description)
            ->setReturnUrl($returnUrl)
            ->setCallbackUrl($callbackUrl)
            ->setReturnUrls(
                new ReturnUrlsDto(
                    $successUrl,
                    $cancelUrl,
                    $failUrl
                )
            );
        $paymentData->setAttributes($attributes);
        $dto->setData($paymentData);

        $response = $gateway->createPayment($dto);

        $data = $response->getData();
        $attrs = $data->getAttributes();

        self::assertSame('payment-invoices', $data->getType());
        self::assertNotEmpty($data->getId(), 'ID is empty');
        self::assertSame('process_pending', $attrs->getStatus(), 'Status does not match');
        self::assertSame('ok', $attrs->getResolution());
        self::assertSame($currency, $attrs->getCurrency());
        self::assertSame($currency, $attrs->getServiceCurrency());

        self::assertSame($uuid, $attrs->getReferenceId(), 'Reference ID does not match');
        self::assertSame($amount, $attrs->getAmount(), 'Amount does not match');
        self::assertSame($amount, $attrs->getPaymentAmount());
        self::assertSame($amount, $attrs->getServiceAmount());
        self::assertSame($amount, $attrs->getPaymentServiceAmount());
        self::assertSame($amount, $attrs->getDeposit());
        self::assertSame($description, $attrs->getDescription(), 'Description does not match');
        self::assertSame($currency, $attrs->getCurrency(), 'Currency does not match');
        self::assertSame(
            $serviceCode,
            $data->getRelationships()->getPaymentService()->getData()->getId(),
            'Service code does not match'
        );
        self::assertTrue($attrs->isTestMode(), 'Test mode should be enabled');

        self::assertSame($invoiceMetadata, $attrs->getMetadata(), 'Invoice metadata does not match');

        $flowData = $attrs->getFlowData();

        self::assertNotEmpty($flowData->getAction());
        self::assertNotEmpty($flowData->getMethod());

        self::assertStringContainsString($flowData->getMetadata()['sid'], $flowData->getAction());

        $returnUrlsResponse = $attrs->getReturnUrls();

        self::assertSame($successUrl, $returnUrlsResponse->getSuccess(), 'Success URL does not match');
        self::assertSame($failUrl, $returnUrlsResponse->getFail(), 'Cancel URL does not match');
        self::assertSame($cancelUrl, $returnUrlsResponse->getPending(), 'Fail URL does not match');

        self::assertSame($returnUrl, $attrs->getReturnUrl(), 'Return URL does not match');
        self::assertSame($callbackUrl, $attrs->getCallbackUrl(), 'Callback URL does not match');

        self::assertSame('hpp', $attrs->getFlow());
        self::assertSame('charge', $attrs->getPaymentFlow());
        self::assertSame($callbackUrl, $attrs->getCallbackUrl());
        self::assertSame($returnUrl, $attrs->getReturnUrl());
        self::assertSame('merchant_api', $attrs->getSource());

        self::assertStringContainsString($data->getId(), $data->getLinks()->getSelf());

        self::assertNotFalse(filter_var($attrs->getHppUrl(), FILTER_VALIDATE_URL));

        return $data->getId();
    }

    public function testListPaymentServices(): void
    {
        $gateway = self::$gateway;

        $response = $gateway->listPaymentServices();

        $meta = $response->getMeta();
        self::assertNotNull($meta, 'Meta is null');
        self::assertGreaterThan(0, $meta->getTotal(), 'Total services must be greater than 0');
        self::assertGreaterThan(0, $meta->getPages(), 'Pages must be greater than 0');
        self::assertGreaterThanOrEqual(1, $meta->getPage(), 'Page number must be >= 1');

        $links = $response->getLinks();
        self::assertNotNull($links, 'Links are null');
        self::assertStringContainsString('page[number]=1', $links->getFirst(), 'First link does not match');
        self::assertStringContainsString('page[size]=20', $links->getLast(), 'Last link does not match');

        $data = $response->getData();
        self::assertNotEmpty($data, 'Data is empty');

        foreach ($data as $service) {
            self::assertSame('payment-services', $service->getType(), 'Type does not match');
            self::assertNotEmpty($service->getId(), 'Service ID is empty');

            $attributes = $service->getAttributes();
            self::assertNotNull($attributes, 'Attributes are null');
            self::assertNotEmpty($attributes->getService(), 'Service name is empty');
            self::assertNotEmpty($attributes->getServiceMethod(), 'Service method is empty');
            self::assertNotEmpty($attributes->getServiceCurrency(), 'Service currency is empty');
            self::assertIsBool($attributes->isActive(), 'Active flag is not boolean');
            self::assertIsBool($attributes->isEnabled(), 'Enabled flag is not boolean');
            self::assertGreaterThan(0, $attributes->getAmountMin(), 'Amount minimum must be greater than 0');
            self::assertGreaterThan(0, $attributes->getAmountMax(), 'Amount maximum must be greater than 0');
            self::assertIsFloat($attributes->getFeeMin(), 'Fee minimum is not float');
            self::assertIsFloat($attributes->getFeeMax(), 'Fee maximum is not float');
            self::assertIsFloat($attributes->getFeeRate(), 'Fee rate is not float');
            self::assertIsFloat($attributes->getFeeFix(), 'Fixed fee is not float');
            self::assertIsString($attributes->getCurrency(), 'Currency is not a string');
            self::assertIsBool($attributes->isTestMode(), 'Test mode flag is not boolean');

            $relationships = $service->getRelationships();
            self::assertNotNull($relationships, 'Relationships are null');
            self::assertSame(
                'payment-methods',
                $relationships->getPaymentMethod()->getData()->getType(),
                'Payment method type does not match'
            );
            self::assertNotEmpty($relationships->getPaymentMethod()->getData()->getId(), 'Payment method ID is empty');
            self::assertSame(
                'payment-services',
                $relationships->getPaymentService()->getData()->getType(),
                'Payment service type does not match'
            );
            self::assertNotEmpty(
                $relationships->getPaymentService()->getData()->getId(),
                'Payment service ID is empty'
            );

            $links = $service->getLinks();
            self::assertNotNull($links, 'Links are null');
            self::assertStringContainsString('/api/payment-services', $links->getSelf(), 'Self link does not match');
        }
    }

    /**
     * @depends testCreatePaymentInvoice
     */
    public function testGetPaymentStatus(string $id): void
    {
        $gateway = self::$gateway;
        $response = $gateway->getPaymentStatus($id);

        self::assertNotEmpty($response->getData(), 'Data is empty');
        self::assertSame($id, $response->getData()->getId(), $id);
    }

    public function testGetPaymentStatusForFakeId(): void
    {
        $id = self::$faker->uuid;
        $gateway = self::$gateway;

        $this->expectException(ApiException::class);
        $gateway->getPaymentStatus($id);
    }
}