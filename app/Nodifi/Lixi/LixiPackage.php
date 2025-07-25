<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\Enum\FeeType;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Resources\Contracts\Applicant;
use App\Nodifi\Lixi\Resources\Package;
use App\Nodifi\Lixi\Resources\Package\Content\Application;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Introducer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use RecursiveArrayIterator;
use RecursiveIteratorIterator;

class LixiPackage
{
    use Makeable;

    public Package $package;

    public array $payload;

    private array $references;

    public function __construct(array $payload)
    {
        $this->payload = $payload;

        $this->package = new Package(
            data_get($this->payload, 'Package') ?: []
        );
    }

    public function application(): Application
    {
        return $this->package->content->application;
    }

    /**
     * @throws \InvalidArgumentException If we are unable to identify a primary applicant
     */
    public function applicant(): Applicant
    {
        return collect(array_merge(
            $this->application()->personApplicant ?: [],
            $this->application()->companyApplicant ?: [],
            $this->application()->trustApplicant ?: [],
        ))->firstWhere('applicantType', ApplicantType::borrower()->value) ?: throw ValidationException::withMessages([
            'lixi.Package.Content.Application.Applicant' => 'Unable to determine loan applicant from package content.',
        ]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Nodifi\Lixi\Resources\Package\Attachment>
     */
    public function attachments(): Collection
    {
        return collect($this->package->attachment ?: []);
    }

    public function loanDetails(): LoanDetails
    {
        return $this->application()->loanDetails[0] ?? new LoanDetails();
    }

    /**
     * @return array<string, string>
     */
    public function references(): array
    {
        if (! isset($this->references)) {
            $this->references = collect($this->findResources('uniqueID'))
                ->mapWithKeys(fn ($path, $key) => [$key => [
                    'path' => $path,
                    'fam_resource' => null,
                ]])
                ->toArray();
        }

        return $this->references;
    }

    /**
     * Get the corresponding package resource for the given reference.
     */
    public function resource(?string $reference): ?LixiDataTransferObject
    {
        if (is_null($reference)) {
            return null;
        }

        if (! $path = data_get($this->references(), "{$reference}.path")) {
            return null;
        }

        return data_get($this->package->content, $path);
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Security>
     */
    public function securities(): Collection
    {
        return collect($this->loanDetails()->security);
    }

    /**
     * Determine whether or not the  given dot-notated key exists and is not empty.
     */
    public function has(string $key): bool
    {
        return filled(data_get($this->package, $key));
    }

    public function isTickNFlick(): bool
    {
        return $this->package->content->application->salesChannel?->introducer instanceof Introducer
            && filled($this->package->content->application->salesChannel->introducer->introducerID);
    }

    public function getBroker(): PackageBroker
    {
        return new PackageBroker([
            'email' => match (true) {
                $this->isTickNFlick() => $this->package->content->application->salesChannel?->introducer->introducerID,
                default => $this->package->content->application->salesChannel->loanWriter->contact->email,
            },
        ]);
    }

    public function getApplicationFee(FeeType $type): Fee
    {
        return once(fn () => collect($this->package->content->application->summary->fee ?? []))
            ->where('frequency', FrequencyFull::oneOff())
            ->firstWhere('type', $type->value) ?: new Fee();
    }

    public function getMonthlyFees(): float
    {
        return (float) once(fn () => collect($this->package->content->application->summary->fee ?? []))
            ->where('frequency', FrequencyFull::monthly())
            ->sum('amount');
    }

    /**
     * Recursively search the Lixi package content for an object identified by
     * $needle. Returns an array of resource paths in dot-notation keyed by
     * the needle, such that the corresponding resource can be returned.
     *
     * @return array<string, string>
     */
    private function findResources(string $needle): array
    {
        $references = [];

        $recursor = new RecursiveIteratorIterator(
            new RecursiveArrayIterator($this->package->content->toArray(), RecursiveArrayIterator::CHILD_ARRAYS_ONLY)
        );

        foreach ($recursor as $key => $value) {
            if (blank($value)) {
                continue;
            }

            if ($key === $needle) {
                $keys = [];

                for ($i = 0; $i < $recursor->getDepth(); $i++) {
                    $keys[] = $recursor->getSubIterator($i)->key();
                }

                if (! isset($references[$value])) {
                    $references[$value] = implode('.', $keys);
                }
            }
        }

        return $references;
    }
}
