<?php

namespace App\SupportingDocuments\Actions;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\RequiredDocument;
use App\SupportingDocuments\Requirement;
use App\SupportingDocuments\Requirements\BankStatements;
use App\SupportingDocuments\Requirements\ProofOfIdentity;
use App\SupportingDocuments\Requirements\ProofOfIncome;
use App\SupportingDocuments\Requirements\ProofOfProperty;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadSupportingDocuments
{
    protected Application $application;

    protected ?Person $primaryPerson;

    public function __construct(
        protected Authenticatable $user
    ) {
    }

    public function __invoke(Application $application)
    {
        throw_unless(
            $application->accessible('update', $this->user),
            new AuthorizationException('You are not authorised to upload supporting documents for this application.')
        );

        $this->loadApplication($application);

        $this
            ->gatherSupportingDocuments()
            ->each(function (string $boxPath, string $storagePath) use ($application) {
                // We need to do the actual upload here (pending Sam's Box rewrite)

                // Once the file is uploaded, we need to delete it from storage
                Storage::delete("{$application->file_path}/{$storagePath}");
            });
    }

    protected function loadApplication(Application $application): void
    {
        $this->application = $application->load([
            'people',
            'assets.address',
        ]);

        $this->primaryPerson = $application->getPrimaryPerson() ?: Person::make();
    }

    protected function gatherSupportingDocuments(): Collection
    {
        $documents = collect(Storage::allFiles($this->application->file_path));

        /**
         * Map supporting document objects to their corresponding resource collections, which
         * allows us to resolve the original storage paths, then using the original upload
         * context enabling us to set the human-readable filename to upload them to Box.
         */
        return collect([
            // Individual requirements
            BankStatements::class => $this->application->people,
            ProofOfIdentity::class => $this->application->people,
            ProofOfIncome::class => $this->application->people,

            // Asset requirements
            ProofOfProperty::class => $this->application->assets,
        ])
            ->map(function (Collection $resources, string $requirement) use ($documents) {
                return $resources->map(fn (Asset|Person $resource) => $requirement::make($resource, $documents, $this->primaryPerson));
            })
            ->collapse()
            ->map(fn (Requirement $requirement) => $requirement->requirements()->map(function (RequiredDocument $document) {
                return collect($document->existingFiles())->mapWithKeys(fn (string $path) => [
                    $path => vsprintf('%s - %s - %s', [
                        $document->type(),
                        $document->owner->name(),
                        Str::of($path)->after($document->uploadPrefix())->trim('_')->toString(),
                    ]),
                ]);
            }))->collapse()->reject->isEmpty()->collapse()->dump();
    }
}
