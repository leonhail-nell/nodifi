<?php

declare(strict_types=1);

namespace App\Lenders\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Encryption\Encrypter;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\OccupancySituation;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Saloon\Http\PendingRequest;

abstract class LenderQuoteRequest extends LenderRequest
{
    public function __construct(protected Application $application)
    {
        $this->validate();

        $this->encrypter = App::make(Encrypter::class);
        $this->filesystem = Storage::disk();
    }

    public function boot(PendingRequest $request): void
    {
        $localIdentifier = Str::of(static::class)->classBasename()->snake()->toString();
        $request->headers()->add(
            'Nodifi-Request',
            "application:quote:{$localIdentifier}:{$this->application->guid}"
        );

        if ($this instanceof ShouldTraceRequest) {
            [$payload, $contentType] = match (true) {
                ! is_null($body = $request->config()->get('body')) => [$body, $request->headers()->get('content-type')],
                ! is_null($json = $request->config()->get('json')) => [json_encode($json), 'application/json'],
                ! empty($json = $request->body()?->all()) => [json_encode($json), 'application/json'],
                default => [null, null],
            };

            if (is_null($payload)) {
                return;
            }

            $extension = match ($contentType) {
                'text/xml', 'application/xml' => 'xml',
                'application/json' => 'json',
                default => 'txt'
            };

            $this->filesystem->put(
                "traces/{$this->application->guid}/quote-{$localIdentifier}-request.{$extension}",
                $this->encrypter->encryptString($payload),
            );
        }
    }

    protected function occupancy(Person $applicant, ?OccupancySituation $situation = null): ?Occupancy
    {
        $situation ??= OccupancySituation::current();

        return $applicant->occupancies->firstWhere('occupancy_situation', $situation->value);
    }

    protected function income(Person $applicant, ?IncomeSituation $situation = null): ?Income
    {
        $situation ??= IncomeSituation::current();

        return $applicant->incomes->firstWhere('income_situation', $situation->value);
    }

    protected function inMonths(?int $months, ?string $start): ?int
    {
        if (! blank($months)) {
            return $months;
        }

        if (is_null($start)) {
            return null;
        }

        return (int) Date::parse($start)->diffInMonths(absolute: true);
    }

    protected function inYears(?int $months, ?string $start): ?int
    {
        $months = $this->inMonths($months, $start);

        if (is_null($months)) {
            return null;
        }

        return (int) Date::parse($start)->diffInYears(absolute: true);
    }
}
