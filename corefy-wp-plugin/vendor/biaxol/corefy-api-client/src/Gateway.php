<?php

declare(strict_types=1);

namespace CorefyApiClient;

use CorefyApiClient\DTO\Request\PaymentRequestDto;
use CorefyApiClient\DTO\Response\PaymentResponseDto;
use CorefyApiClient\DTO\Response\PaymentServices\PaymentServicesResponseDto;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use CorefyApiClient\Exception\ApiException;
use JMS\Serializer\SerializerBuilder;
use JMS\Serializer\SerializerInterface;
use Psr\Http\Message\ResponseInterface;
use Throwable;

class Gateway
{
    private ClientInterface $httpClient;
    private SerializerInterface $serializer;

    public const PATH_PAYMENT_INVOICE = 'payment-invoices';
    public const PATH_PAYMENT_SERVICES = 'payment-services';

    public function __construct(
        private readonly Config $config
    ) {
        $this->httpClient = new Client();
        $this->serializer = SerializerBuilder::create()->build();
    }

    /**
     * Sends an HTTP request and handles exceptions.
     */
    private function sendRequest(string $method, string $url, ?string $body = null): ResponseInterface
    {
        $headers = [
            'Authorization' => $this->config->getAuthorizationHeader(),
            'Content-Type' => 'application/json',
        ];

        try {
            return $this->httpClient->request($method, $url, [
                'headers' => $headers,
                'body' => $body,
            ]);
        } catch (Throwable $e) {
            throw new ApiException('API request failed: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Handles sending requests and deserialization of responses.
     */
    private function sendSerializedRequest(string $method, string $endpoint, ?object $dto, string $responseClass): mixed
    {
        $url = $this->buildUrl($endpoint);
        $body = $dto ? $this->serializer->serialize($dto, 'json') : null;

        $response = $this->sendRequest($method, $url, $body);

        return $this->deserializeResponse($response, $responseClass);
    }

    /**
     * Builds the full URL for an API endpoint.
     */
    private function buildUrl(string $endpoint): string
    {
        return sprintf(
            '%s/%s',
            rtrim($this->config->getBaseUrl(), '/'),
            ltrim($endpoint, '/')
        );
    }

    /**
     * Deserializes the response body into the given DTO class.
     */
    private function deserializeResponse(?ResponseInterface $response, string $dtoClass): mixed
    {
        $responseBody = $response?->getBody()?->getContents();

        if (!$responseBody) {
            return null;
        }

        return $this->serializer->deserialize($responseBody, $dtoClass, 'json');
    }

    /**
     * Lists available payment services.
     */
    public function listPaymentServices(): PaymentServicesResponseDto
    {
        return $this->sendSerializedRequest(
            'GET',
            self::PATH_PAYMENT_SERVICES,
            null,
            PaymentServicesResponseDto::class
        );
    }

    /**
     * Creates a new payment.
     */
    public function createPayment(PaymentRequestDto $dto): PaymentResponseDto
    {
        return $this->sendSerializedRequest(
            'POST',
            self::PATH_PAYMENT_INVOICE,
            $dto,
            PaymentResponseDto::class
        );
    }

    /**
     * Retrieves the status of a payment by ID.
     */
    public function getPaymentStatus(string $id): PaymentResponseDto
    {
        $endpoint = sprintf('%s/%s', self::PATH_PAYMENT_INVOICE, $id);

        return $this->sendSerializedRequest(
            'GET',
            $endpoint,
            null,
            PaymentResponseDto::class
        );
    }
}