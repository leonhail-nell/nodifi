<?php

declare(strict_types=1);

namespace App\DataImport\Aggregators\Finsure;

use App\DataImport\Aggregators\Contracts\AggregatorMapper;
use App\DataImport\Imports\CsvReader;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\LoanType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

final class FinsureMapper implements AggregatorMapper
{
    private const string REFERENCE_PREFIX = 'FINSURE';

    /**
     * Maps Finsure CSV lender names to platform lender slugs.
     *
     * @var array<string, string>
     */
    private const array LENDER_MAP = [
        'ammf' => 'ammf',
        'angle finance' => 'angle',
        'anz' => 'anz',
        'anz asset finance' => 'anz',
        'anz commercial' => 'anz',
        'anz personal loans' => 'anz',
        'automotive financial services' => 'afs',
        'capital finance' => 'capital',
        'cba' => 'cba',
        'cba asset finance' => 'cba',
        'commonwealth bank' => 'cba',
        'dynamoney' => 'dynamoney',
        'finance one' => 'finance-one',
        'firstmac' => 'first-mac',
        'firstmac asset finance' => 'first-mac',
        'flexicommercial' => 'flexi',
        'latitude' => 'latitude',
        'latitude financial services' => 'latitude',
        'latitude motor' => 'latitude',
        'latitude personal finance' => 'latitude',
        'liberty fs' => 'liberty',
        'liberty fs asset' => 'liberty',
        'liberty fs motor' => 'liberty',
        'macquarie bank' => 'macquarie',
        'macquarie car loans' => 'macquarie',
        'macquarie commercial' => 'macquarie',
        'metro finance' => 'metro',
        'money3' => 'money-3',
        'moneyme' => 'moneyme',
        'moneyplace' => 'money-place',
        'morris finance' => 'morris',
        'nab' => 'nab',
        'nab nps and iia' => 'nab',
        'now finance' => 'now-finance',
        'pepper' => 'pepper',
        'pepper asset finance' => 'pepper',
        'pepper money' => 'pepper',
        'plenti' => 'plenti',
        'prospa' => 'prospa',
        'resimac' => 'resimac',
        'resimac (formerly homeloans)' => 'resimac',
        'resimac asset' => 'resimac',
        'resimac prime' => 'resimac',
        'resimac specialist' => 'resimac',
        'selfco leasing' => 'selfco',
        'societyone' => 'society-one',
        'westpac' => 'westpac',
        'westpac commercial' => 'westpac',
        'westpac equipment finance' => 'westpac',
        'wisr' => 'wisr',
        'bank of queensland' => 'boq',
        'alex bank' => 'alex-bank',
    ];

    /**
     * Maps each CSV row index to the deduplicated individual external reference.
     *
     * @var array<int, string>
     */
    private array $individualRefMap;

    /**
     * Maps each CSV row index to the deduplicated organisation external reference.
     * Only populated for business rows (where first_name is blank).
     *
     * @var array<int, string>
     */
    private array $organisationRefMap;

    /**
     * Merged marketing tags per individual external reference.
     *
     * @var array<string, list<string>>
     */
    private array $individualTags;

    /**
     * Maps each CSV row index to the referrer organisation external reference.
     *
     * @var array<int, string>
     */
    private array $referrerOrgRefMap;

    /**
     * Maps each CSV row index to the referrer individual external reference.
     *
     * @var array<int, string>
     */
    private array $referrerIndRefMap;

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     */
    public function __construct(
        private Collection $rows,
    ) {
        $this->individualRefMap = $this->buildIndividualRefMap();
        $this->organisationRefMap = $this->buildOrganisationRefMap();
        $this->individualTags = $this->buildIndividualTags();
        [$this->referrerOrgRefMap, $this->referrerIndRefMap] = $this->buildReferrerRefMaps();
    }

    public static function fromCsv(string $filePath): self
    {
        return new self(CsvReader::fromFile($filePath)->rows());
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function individuals(): Collection
    {
        $applicantIndividuals = $this->rows
            ->reject(fn (array $row): bool => $this->isBusiness($row))
            ->filter(fn (array $row, int $index): bool => isset($this->individualRefMap[$index]))
            ->unique(fn (array $row, int $index): string => $this->individualRefMap[$index])
            ->map(fn (array $row, int $index): array => [
                'external_reference' => $this->individualRefMap[$index],
                'first_name' => $row['first_name'] ?? null,
                'last_name' => $row['last_name'] ?? null,
                'email' => $row['email'] ?? null,
                'phone' => $this->cleanPhone($row['phone'] ?? null),
                'street_address' => $row['street_address'] ?? null,
                'city' => $row['city'] ?? null,
                'postcode' => $row['postcode'] ?? null,
                'state' => $row['state'] ?? null,
                'residency_status' => $row['residency_status'] ?? null,
                'is_introducer' => 'No',
                'marketing_tags' => $this->individualTags[$this->individualRefMap[$index]] ?? [],
            ])->values();

        $referrerIndividuals = $this->buildReferrerIndividuals();

        return $applicantIndividuals->merge($referrerIndividuals)->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function organisations(): Collection
    {
        $applicantOrganisations = $this->rows
            ->filter(fn (array $row): bool => $this->isBusiness($row))
            ->filter(fn (array $row, int $index): bool => isset($this->organisationRefMap[$index]))
            ->unique(fn (array $row, int $index): string => $this->organisationRefMap[$index])
            ->map(fn (array $row, int $index): array => [
                'external_reference' => $this->organisationRefMap[$index],
                'type' => $this->organisationType($row),
                'legal_name' => $this->businessName($row),
                'business_name' => $this->businessName($row),
            ])->values();

        $referrerOrganisations = $this->buildReferrerOrganisations();

        return $applicantOrganisations->merge($referrerOrganisations)->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function applications(): Collection
    {
        return $this->rows // @phpstan-ignore return.type
            ->map(function (array $row, int $index): array {
                $settlementDate = $this->parseDate($row['proposed_settlement_date'] ?? null);
                $hasSettlement = filled($settlementDate);

                $profiles = strtolower($row['client_profiles'] ?? '');

                return [
                    'external_reference' => $this->externalReference($index),
                    'name' => null,
                    'description' => null,
                    'type' => $this->applicationType($profiles, $row),
                    'status' => (string) ApplicationStatus::closedWon()->value,
                    'stage' => (string) ApplicationStage::closedWon()->value,
                    'loan_type' => $this->loanType($profiles),
                    'loan_amount' => $this->loanAmount($row),
                    'loan_term' => $row['loan_term'] ?? null,
                    'balloon_amount' => $this->balloonAmount($row),
                    'settlement_date' => $settlementDate,
                    'closed_date' => $hasSettlement ? $settlementDate : null,
                    'closed_reason' => null,
                    'lender' => $this->mapLenderName($row['lender'] ?? null),
                    'other_lender_name' => $this->isOtherLender($row['lender'] ?? null) ? trim((string) $row['lender']) : null,
                    'referrer_individual_external_reference' => $this->referrerIndLabel($row, $index),
                    'referrer_organisation_external_reference' => $this->referrerOrgLabel($row, $index),
                ];
            })->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function people(): Collection
    {
        return $this->rows // @phpstan-ignore return.type
            ->reject(fn (array $row): bool => $this->isBusiness($row))
            ->map(fn (array $row, int $index): array => [
                'application_external_reference' => $this->externalReference($index),
                'individual_external_reference' => $this->individualLabel($row, $index),
                'role' => 'Applicant',
                'parent_external_reference' => null,
            ])->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function businesses(): Collection
    {
        return $this->rows // @phpstan-ignore return.type
            ->filter(fn (array $row): bool => $this->isBusiness($row))
            ->map(fn (array $row, int $index): array => [
                'application_external_reference' => $this->externalReference($index),
                'organisation_external_reference' => $this->organisationLabel($row, $index),
                'role' => 'Applicant',
                'parent_external_reference' => null,
            ])->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function purchases(): Collection
    {
        return $this->rows // @phpstan-ignore return.type
            ->filter(function (array $row, int $index): bool {
                $profiles = strtolower($row['client_profiles'] ?? '');
                $loanType = $this->loanType($profiles);

                // Only create purchases for asset finance deals
                return $loanType === LoanType::assetFinance()->value && filled($this->loanAmount($row));
            })->map(fn (array $row, int $index): array => [
                'application_external_reference' => $this->externalReference($index),
                'type' => 'Motor Vehicle',
                'purchase_price' => $this->loanAmount($row),
            ])->values();
    }

    /**
     * Build a map of CSV row index → deduplicated individual external reference.
     * The first occurrence of a fingerprint gets FINSURE-IND-{n}, and subsequent
     * rows with the same fingerprint reuse that reference.
     *
     * @return array<int, string>
     */
    private function buildIndividualRefMap(): array
    {
        $map = [];
        $seen = [];
        $counter = 0;

        foreach ($this->rows as $index => $row) {
            if ($this->isBusiness($row)) {
                continue;
            }

            $fingerprint = $this->individualFingerprint($row);

            if (! isset($seen[$fingerprint])) {
                $counter++;
                $seen[$fingerprint] = self::REFERENCE_PREFIX.'-IND-'.$counter;
            }

            $map[$index] = $seen[$fingerprint];
        }

        return $map;
    }

    /**
     * Generate a fingerprint for individual deduplication based on
     * first_name, last_name, email, and phone.
     *
     * @param  array<string, mixed>  $row
     */
    private function individualFingerprint(array $row): string
    {
        return collect(['first_name', 'last_name', 'email', 'phone'])
            ->map(fn (string $key): string => strtolower(trim((string) ($row[$key] ?? ''))))
            ->implode('|');
    }

    /**
     * A row is a business/trust when:
     * - first_name is blank (business name in last_name), or
     * - first_name or last_name contains trust/company indicators
     *
     * @param  array<string, mixed>  $row
     */
    private function isBusiness(array $row): bool
    {
        $firstName = $row['first_name'] ?? null;
        $lastName = $row['last_name'] ?? null;

        if (blank($firstName) && filled($lastName)) {
            return true;
        }

        $combined = strtolower(trim(($firstName ?? '').' '.($lastName ?? '')));

        // Detect business names: trust/pty ltd keywords, or parentheses in first_name
        // (e.g. "Machinery Co (Au" + "Woodfast" = split business name)
        if (str_contains((string) $firstName, '(')) {
            return true;
        }

        return (bool) preg_match('/\b(trust|trustee|pty\s*ltd)\b/', $combined);
    }

    /**
     * Extract the business/trust name from the row.
     *
     * When first_name is blank, the full name is in last_name.
     * When first_name contains the business pattern (trust/pty), it IS
     * the business name — last_name is typically a stray fragment.
     *
     * @param  array<string, mixed>  $row
     */
    private function businessName(array $row): string
    {
        $firstName = trim((string) ($row['first_name'] ?? ''));
        $lastName = trim((string) ($row['last_name'] ?? ''));

        if (blank($firstName)) {
            return $lastName;
        }

        // If first_name contains the business identifier, use it as-is
        if (preg_match('/\b(trust|trustee|pty\s*ltd)\b/i', $firstName)) {
            return $firstName;
        }

        return $lastName;
    }

    /**
     * Determine organisation type — Trust if the name contains trust/trustee,
     * otherwise Company.
     *
     * @param  array<string, mixed>  $row
     */
    private function organisationType(array $row): string
    {
        $name = strtolower($this->businessName($row));

        if (preg_match('/\b(trust|trustee)\b/', $name)) {
            return 'Trust';
        }

        return 'Company';
    }

    /**
     * Build a map of CSV row index → deduplicated organisation external reference.
     * Only populated for business rows.
     *
     * @return array<int, string>
     */
    private function buildOrganisationRefMap(): array
    {
        $map = [];
        $seen = [];
        $counter = 0;

        foreach ($this->rows as $index => $row) {
            if (! $this->isBusiness($row)) {
                continue;
            }

            $key = strtolower($this->businessName($row));

            if (! isset($seen[$key])) {
                $counter++;
                $seen[$key] = self::REFERENCE_PREFIX.'-ORG-'.$counter;
            }

            $map[$index] = $seen[$key];
        }

        return $map;
    }

    /**
     * Build merged marketing tags per individual, collecting tags from all
     * CSV rows that belong to the same deduplicated individual.
     *
     * @return array<string, list<string>>
     */
    private function buildIndividualTags(): array
    {
        return $this->rows // @phpstan-ignore return.type
            ->reject(fn (array $row): bool => $this->isBusiness($row))
            ->filter(fn (array $row, int $index): bool => isset($this->individualRefMap[$index]))
            ->groupBy(fn (array $row, int $index): string => $this->individualRefMap[$index])
            ->map(fn (Collection $rows): array => $rows
                ->pluck('client_profiles')
                ->filter()
                ->flatMap(fn (string $profiles): array => array_map('trim', explode(',', $profiles)))
                ->filter()
                ->unique()
                ->values()
                ->all()
            )
            ->all();
    }

    /**
     * Build ref maps for referrer organisations and individuals.
     * Parses "First Last - Business Name" from referrer_name.
     *
     * @return array{array<int, string>, array<int, string>}
     */
    private function buildReferrerRefMaps(): array
    {
        $orgMap = [];
        $indMap = [];
        $seenOrgs = [];
        $seenInds = [];
        $orgCounter = 0;
        $indCounter = 0;

        foreach ($this->rows as $index => $row) {
            $parsed = $this->parseReferrerName($row['referrer_name'] ?? null);

            if (is_null($parsed)) {
                continue;
            }

            $orgKey = strtolower($parsed['business_name']);

            if (! isset($seenOrgs[$orgKey])) {
                $orgCounter++;
                $seenOrgs[$orgKey] = self::REFERENCE_PREFIX.'-REF-ORG-'.$orgCounter;
            }

            $orgMap[$index] = $seenOrgs[$orgKey];

            $indKey = strtolower($parsed['first_name'].'|'.$parsed['last_name'].'|'.$parsed['business_name']);

            if (! isset($seenInds[$indKey])) {
                $indCounter++;
                $seenInds[$indKey] = self::REFERENCE_PREFIX.'-REF-IND-'.$indCounter;
            }

            $indMap[$index] = $seenInds[$indKey];
        }

        return [$orgMap, $indMap];
    }

    /**
     * Build referrer individuals for the Individuals sheet.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function buildReferrerIndividuals(): Collection
    {
        $seen = [];

        return $this->rows // @phpstan-ignore return.type
            ->filter(fn (array $row, int $index): bool => isset($this->referrerIndRefMap[$index]))
            ->unique(fn (array $row, int $index): string => $this->referrerIndRefMap[$index])
            ->map(function (array $row, int $index): array {
                $parsed = $this->parseReferrerName($row['referrer_name'] ?? '');

                return [
                    'external_reference' => $this->referrerIndRefMap[$index],
                    'first_name' => $parsed['first_name'] ?? null,
                    'last_name' => $parsed['last_name'] ?? null,
                    'email' => null,
                    'phone' => null,
                    'is_introducer' => 'Yes',
                ];
            })->values();
    }

    /**
     * Build referrer organisations for the Organisations sheet.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function buildReferrerOrganisations(): Collection
    {
        return $this->rows // @phpstan-ignore return.type
            ->filter(fn (array $row, int $index): bool => isset($this->referrerOrgRefMap[$index]))
            ->unique(fn (array $row, int $index): string => $this->referrerOrgRefMap[$index])
            ->map(function (array $row, int $index): array {
                $parsed = $this->parseReferrerName($row['referrer_name'] ?? '');

                return [
                    'external_reference' => $this->referrerOrgRefMap[$index],
                    'type' => 'Company',
                    'legal_name' => $parsed['business_name'] ?? null,
                    'business_name' => $parsed['business_name'] ?? null,
                    'introducer_agreement_type' => 'Private - Unpaid',
                ];
            })->values();
    }

    /**
     * Parse "First Last - Business Name" into components.
     * Normalises tab characters to spaces.
     *
     * @return array{first_name: string, last_name: string, business_name: string}|null
     */
    private function parseReferrerName(?string $name): ?array
    {
        if (blank($name)) {
            return null;
        }

        $name = (string) preg_replace('/[\t\s]+/', ' ', trim($name));

        $parts = explode(' - ', $name, 2);

        if (count($parts) !== 2 || blank($parts[0]) || blank($parts[1])) {
            return null;
        }

        $nameParts = explode(' ', trim($parts[0]), 2);

        return [
            'first_name' => $nameParts[0],
            'last_name' => $nameParts[1] ?? '',
            'business_name' => trim($parts[1]),
        ];
    }

    /**
     * Map a Finsure CSV lender name to the platform lender display name.
     * Returns "Other" if the CSV name doesn't match any known lender.
     */
    private function mapLenderName(?string $csvLenderName): ?string
    {
        if (blank($csvLenderName)) {
            return null;
        }

        $slug = self::LENDER_MAP[strtolower(trim($csvLenderName))] ?? null;

        if (is_null($slug)) {
            return 'Other';
        }

        static $lenderNames = null;
        $lenderNames ??= Lender::pluck('name', 'slug')->all();

        return $lenderNames[$slug] ?? 'Other';
    }

    /**
     * Check if a Finsure CSV lender name doesn't match any known platform lender.
     */
    private function isOtherLender(?string $csvLenderName): bool
    {
        if (blank($csvLenderName)) {
            return false;
        }

        return ! isset(self::LENDER_MAP[strtolower(trim($csvLenderName))]);
    }

    /**
     * Determine the application type from client_profiles.
     * Business rows (isBusiness) or commercial/business tags → Business.
     * Otherwise → Individual.
     *
     * @param  array<string, mixed>  $row
     */
    private function applicationType(string $profiles, array $row): string
    {
        if ($this->isBusiness($row)) {
            return 'Business';
        }

        if (str_contains($profiles, 'commercial asset') || str_contains($profiles, 'unsecured business')) {
            return 'Business';
        }

        return 'Individual';
    }

    /**
     * Determine the loan type from client_profiles.
     * Personal loan (without car loan) → unsecured.
     * Unsecured business loan → unsecured.
     * Otherwise → asset finance.
     */
    private function loanType(string $profiles): string
    {
        if (str_contains($profiles, 'unsecured business')) {
            return (string) LoanType::unsecured()->value;
        }

        $hasPersonalLoan = str_contains($profiles, 'personal loan');
        $hasCarLoan = str_contains($profiles, 'consumer car loan');
        $hasCommercialAsset = str_contains($profiles, 'commercial asset');

        if ($hasPersonalLoan && ! $hasCarLoan && ! $hasCommercialAsset) {
            return (string) LoanType::unsecured()->value;
        }

        return (string) LoanType::assetFinance()->value;
    }

    /**
     * Strip spaces from phone numbers and validate format.
     * Returns null for invalid numbers (wrong digit count, non-numeric).
     */
    private function cleanPhone(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $cleaned = (string) preg_replace('/\s+/', '', trim($value));

        // Australian mobile/landline: 10 digits starting with 0
        if (! preg_match('/^0\d{9}$/', $cleaned)) {
            return null;
        }

        return $cleaned;
    }

    private function externalReference(int $index): string
    {
        return self::REFERENCE_PREFIX.'-'.($index + 1);
    }

    /**
     * Build a display label like "Nicole True (FINSURE-IND-1)" for individual reference columns.
     *
     * @param  array<string, mixed>  $row
     */
    private function individualLabel(array $row, int $index): ?string
    {
        $ref = $this->individualRefMap[$index] ?? null;

        if (is_null($ref)) {
            return null;
        }

        $name = trim(($row['first_name'] ?? '').' '.($row['last_name'] ?? ''));

        return filled($name) ? "{$name} ({$ref})" : $ref;
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function organisationLabel(array $row, int $index): ?string
    {
        $ref = $this->organisationRefMap[$index] ?? null;

        if (is_null($ref)) {
            return null;
        }

        $name = $this->businessName($row);

        return filled($name) ? "{$name} ({$ref})" : $ref;
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function referrerIndLabel(array $row, int $index): ?string
    {
        $ref = $this->referrerIndRefMap[$index] ?? null;

        if (is_null($ref)) {
            return null;
        }

        $parsed = $this->parseReferrerName($row['referrer_name'] ?? null);
        $name = $parsed ? trim($parsed['first_name'].' '.$parsed['last_name']) : '';

        return filled($name) ? "{$name} ({$ref})" : $ref;
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function referrerOrgLabel(array $row, int $index): ?string
    {
        $ref = $this->referrerOrgRefMap[$index] ?? null;

        if (is_null($ref)) {
            return null;
        }

        $parsed = $this->parseReferrerName($row['referrer_name'] ?? null);
        $name = $parsed['business_name'] ?? '';

        return filled($name) ? "{$name} ({$ref})" : $ref;
    }

    /**
     * Parse a DD/MM/YYYY date string into Y-m-d format for Carbon compatibility.
     */
    private function parseDate(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('d/m/Y G:i', trim($value))?->format('Y-m-d');
        } catch (\Throwable) {
            try {
                return Carbon::createFromFormat('d/m/Y', trim($value))?->format('Y-m-d');
            } catch (\Throwable) {
                return null;
            }
        }
    }

    /**
     * Use facility_amount with fallback to total_loan_value.
     *
     * @param  array<string, mixed>  $row
     */
    private function loanAmount(array $row): mixed
    {
        $facilityAmount = $row['facility_amount'] ?? null;

        if (filled($facilityAmount)) {
            return $facilityAmount;
        }

        return $row['total_loan_value'] ?? null;
    }

    /**
     * Only return the balloon amount when the type indicates a dollar value.
     * Filters out "none", "NULL", and empty types.
     *
     * @param  array<string, mixed>  $row
     */
    private function balloonAmount(array $row): mixed
    {
        $type = strtolower(trim((string) ($row['balloon_payment_type'] ?? '')));

        if (! in_array($type, ['dollars', 'percentage'])) {
            return null;
        }

        $amount = $row['balloon_payment_amount'] ?? null;

        if (blank($amount) || (float) $amount === 0.0) {
            return null;
        }

        return $amount;
    }
}
