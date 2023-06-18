<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\AdditionalInformation;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Financial;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Loan;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;
use App\Lenders\Integrations\FinanceOne\Enum\ProductType;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Commercial extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitApplication\uploadedDocuments string|null */
    public ?string $uploadedDocuments;

    public ProductType $productTypeId;

    public Loan $loan;

    public Financial $financial;

    public Security $security;

    public AdditionalInformation $additionalInformation;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'productTypeId' => ProductType::from($parameters['productTypeId']),
        ]));
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'productTypeId' => (string) $this->productTypeId,
        ]);
    }

    public function withDocumentId(string $documentId): static
    {
        $this->uploadedDocuments = $documentId;

        return $this;
    }
}
