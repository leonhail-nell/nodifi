<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Lenders\Integrations\FinanceOne\Enum\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class SubmitApplication extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitApplication\uploadedDocuments string|null */
    public ?string $uploadedDocuments;

    public ProductType $productTypeId;

    public Loan $loan;

    public Financial $financial;

    public Security $security;

    public HouseholdExpenses $householdExpenses;

    public AdditionalInformation $additionalInformation;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual[] */
    public array $individuals;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'productTypeId' => ProductType::from($parameters['productTypeId']),
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        return new self([
            'productTypeId' => $application->loan->lender->financeOne->productType,
            'loan' => Loan::fromLoan($application->loan),
            'financial' => Financial::fromPurchase($application->purchases->first()),
            'security' => Security::fromPurchase($application->purchases->first()),
            'additionalInformation' => AdditionalInformation::fromModel(),
            'householdExpenses' => HouseholdExpenses::fromApplication($application),
            'individuals' => self::mapIndividuals($application),
        ]);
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

    /**
     * @return \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual[]
     */
    private static function mapIndividuals(Application $application)
    {
        return $application->people
            ->filter->isApplicant()
            ->map(fn (Person $person) => Individual::fromPerson($person))
            ->values()
            ->toArray();
    }
}
