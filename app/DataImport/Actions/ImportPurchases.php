<?php

declare(strict_types=1);

namespace App\DataImport\Actions;

use App\DataImport\Concerns\ExtractsRowValues;
use App\DataImport\Data\DataImportResult;
use App\DataImport\Enums\PurchaseType;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use Illuminate\Support\Collection;

final readonly class ImportPurchases
{
    use ExtractsRowValues;

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  Collection<string, Application>  $applications
     */
    public function __invoke(
        Collection $rows,
        Collection $applications,
        DataImportResult $result,
    ): void {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            $appRef = self::string($row, 'application_external_reference');

            if (blank($appRef)) {
                $result->addError('Purchases', $rowNumber, 'application_external_reference is required.');

                continue;
            }

            $application = $applications->get($appRef);

            if (is_null($application)) {
                $result->addError('Purchases', $rowNumber, "Application '{$appRef}' not found.");

                continue;
            }

            $purchaseKind = PurchaseType::toKind($row['type'] ?? null);

            if (is_null($purchaseKind)) {
                $result->addError('Purchases', $rowNumber, 'type is required and must be a valid purchase type.');

                continue;
            }

            try {
                $condition = match (strtolower(trim((string) ($row['condition'] ?? '')))) {
                    'new' => 'new',
                    'used' => 'used',
                    default => null,
                };

                Purchase::forceCreate([
                    'application_id' => $application->id,
                    'kind_id' => (string) $purchaseKind,
                    'description' => self::string($row, 'description'),
                    'purchase_price' => self::float($row, 'purchase_price'),
                    'cash_deposit' => self::float($row, 'cash_deposit'),
                    'trade_in_amount' => self::float($row, 'trade_in_amount'),
                    'trade_in_description' => self::string($row, 'trade_in_description'),
                    'condition' => $condition,
                    'year_of_manufacture' => self::int($row, 'year_of_manufacture'),
                    'make' => self::string($row, 'make'),
                    'model' => self::string($row, 'model'),
                    'variant' => self::string($row, 'variant'),
                    'vin' => self::string($row, 'vin'),
                    'registration_number' => self::string($row, 'registration_number'),
                    'registration_state' => filled($row['registration_state'] ?? null)
                        ? strtoupper(trim((string) $row['registration_state']))
                        : null,
                    'odometer' => self::int($row, 'odometer'),
                    'vendor_name' => self::string($row, 'vendor_name'),
                    'vendor_phone' => self::string($row, 'vendor_phone'),
                    'vendor_email' => self::string($row, 'vendor_email'),
                ]);

                $result->purchasesCreated++;
            } catch (\Throwable $e) {
                $result->addError('Purchases', $rowNumber, "Failed to create purchase: {$e->getMessage()}");
            }
        }
    }
}
