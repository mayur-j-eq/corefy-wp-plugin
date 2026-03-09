<?php

declare(strict_types=1);

namespace CorefyApiClient\DTO\Request;

use JMS\Serializer\Annotation as Serializer;

class CustomerDto
{
    #[Serializer\Type("string")]
    #[Serializer\SerializedName("reference_id")]
    private string $referenceId;

    #[Serializer\Type("string")]
    private string $email;

    #[Serializer\Type("string")]
    private string $name;

    #[Serializer\Type("string")]
    private string $phone;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("date_of_birth")]
    private string $dateOfBirth;

    #[Serializer\Type(AddressDto::class)]
    private AddressDto $address;

    #[Serializer\Type("array<string, string>")]
    private array $metadata;

    public function getReferenceId(): string
    {
        return $this->referenceId;
    }

    public function setReferenceId(string $referenceId): self
    {
        $this->referenceId = $referenceId;

        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }

    public function setDateOfBirth(string $dateOfBirth): self
    {
        $this->dateOfBirth = $dateOfBirth;

        return $this;
    }

    public function getAddress(): AddressDto
    {
        return $this->address;
    }

    public function setAddress(AddressDto $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }

    public function setMetadata(array $metadata): self
    {
        $this->metadata = $metadata;

        return $this;
    }
}