<?php

declare(strict_types=1);

namespace App\ClientPortal\Data;

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use RuntimeException;

final readonly class BankStatementInput
{
    public function __construct(
        public ?string $id,
        public bool $updateRevokeStatus,
        public StatementPeriod $statementPeriod,
        /** @var \Illuminate\Support\Collection<int, \App\Models\Application\Person> $individuals */
        public Collection $individuals = new Collection(),
        public ?Business $business = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $subjects = collect(data_get($data, 'subjects', []))
            ->map(self::toSubjectModel(...));

        return new self(
            id: data_get($data, 'id'),
            updateRevokeStatus: data_get($data, 'updateRevokeStatus', false),
            statementPeriod: StatementPeriod::from((int) data_get($data, 'statementPeriod')),
            individuals: $subjects
                ->filter(fn ($subject) => $subject instanceof Person)
                ->values(),
            business: $subjects->count() === 1 && ($business = $subjects->first()) instanceof Business
                ? $business
                : null
        );
    }

    private static function toSubjectModel(array $data): Person|Business
    {
        return match (RequestType::tryFrom(data_get($data, 'type'))) {
            RequestType::Individual => Person::whereKey(data_get($data, 'id'))->firstOrFail(),
            RequestType::BusinessEntity => Business::whereKey(data_get($data, 'id'))->firstOrFail(),
            default => throw new RuntimeException('Invalid subject type'),
        };
    }
}
