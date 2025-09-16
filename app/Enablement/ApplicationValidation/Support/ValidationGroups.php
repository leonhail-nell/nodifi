<?php

declare(strict_types=1);

namespace App\Enablement\ApplicationValidation\Support;

use App\Enablement\ApplicationValidation\Enums\Location;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Employment;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;

class ValidationGroups
{
    public const string PRIMARY_GROUP_FOR_LOAN = 'Requirements';

    public const string PRIMARY_GROUP_FOR_OTHER = 'Other';

    public function __construct(
        public SpecificationMessage $message,
        public Application $application,
    ) {}

    public static function fromMessage(
        SpecificationMessage $message,
        Application $application,
    ): self {
        return new self(
            message: $message,
            application: $application
        );
    }

    public function location(): Location
    {
        return $this->mapLocationFromMessage();
    }

    public function primaryGroup(): string
    {
        return $this->mapPrimaryGroupFromMessage();
    }

    public function secondaryGroup(): string
    {
        return $this->mapSecondaryGroupFromMessage();
    }

    public function hasSecondaryGroup(): bool
    {
        return filled($this->secondaryGroup());
    }

    private function mapLocationFromMessage(): Location
    {
        return match (true) {
            default => $this->mapLocationFromSpecification(),
        };
    }

    private function mapLocationFromSpecification(): Location
    {
        return match ($this->message->specification) {
            default => $this->mapLocationFromEntity(),
        };
    }

    private function mapLocationFromEntity(): Location
    {
        return match ($this->message->entity?->type) {
            Income::class,
            Employment::class => Location::Income,
            Expense::class => Location::Expenses,
            Asset::class,
            Liability::class => Location::AssetsAndLiabilities,
            Purchase::class => Location::Purchases,
            Application::class,
            Loan::class => Location::LoanDetails,
            Occupancy::class,
            Address::class,
            Person::class => Location::People,
            Reference::class => Location::References,
            default => Location::Other,
        };
    }

    private function mapPrimaryGroupFromMessage(): string
    {
        return match (true) {
            default => $this->mapPrimaryGroupFromSpecification(),
        };
    }

    private function mapPrimaryGroupFromSpecification(): string
    {
        return match ($this->message->specification) {
            default => $this->mapPrimaryGroupFromEntity(),
        };
    }

    private function mapPrimaryGroupFromEntity(): string
    {
        return match ($this->message->entity?->type) {
            Application::class,
            Loan::class => self::PRIMARY_GROUP_FOR_LOAN,
            Person::class => $this
                ->application
                ->people
                ->first->hasKey($this->message->entity->id)
                ?->display_name ?: '',
            Purchase::class => $this
                ->application
                ->purchases
                ->first->hasKey($this->message->entity->id)
                ?->description ?: '',
            Occupancy::class => $this
                ->application
                ->occupancies
                ->first->hasKey($this->message->entity->id)
                ?->person
                ?->display_name ?: '',
            Income::class,
            Employment::class => $this
                ->application
                ->incomes
                ->first->hasKey($this->message->entity->id)
                ?->people
                ->first()
                ?->display_name ?: '',
            Expense::class => ($this
                ->application
                ->expenses
                ->first->hasKey($this->message->entity->id)
                ?->isLivingExpense() ?: false)
                    ? 'General Living Expenses'
                    : 'Accommodation Expenses',
            Asset::class => FinancialObject::tryFrom($this
                ->application
                ->assets
                ->first->hasKey($this->message->entity->id)
            )
                ?->people()
                ->first()
                ?->display_name ?: '',
            Liability::class => FinancialObject::tryFrom($this
                ->application
                ->liabilities
                ->first->hasKey($this->message->entity->id)
            )
                ?->people()
                ->first()
                ?->display_name ?: '',
            Reference::class => $this
                ->application
                ->references
                ->first->hasKey($this->message->entity->id)
                ?->display_name ?: '',
            default => self::PRIMARY_GROUP_FOR_OTHER,
        };
    }

    private function mapSecondaryGroupFromMessage(): string
    {
        return match (true) {
            default => $this->mapSecondaryGroupFromSpecification(),
        };
    }

    private function mapSecondaryGroupFromSpecification(): string
    {
        return match ($this->message->specification) {
            default => $this->mapSecondaryGroupFromEntity(),
        };
    }

    private function mapSecondaryGroupFromEntity(): string
    {
        return match ($this->message->entity?->type) {
            Income::class,
            Employment::class => $this
                ->application
                ->incomes
                ->first->hasKey($this->message->entity->id)
                ?->income_kind
                ?->label ?: '',
            Asset::class => $this
                ->application
                ->assets
                ->first->hasKey($this->message->entity->id)
                ?->name() ?: '',
            Liability::class => $this
                ->application
                ->liabilities
                ->first->hasKey($this->message->entity->id)
                ?->liability_kind
                ?->label ?: '',
            default => '',
        };
    }
}
