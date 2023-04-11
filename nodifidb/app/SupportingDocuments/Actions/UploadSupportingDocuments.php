<?php

namespace App\SupportingDocuments\Actions;

use App\Contracts\Nameable;
use App\Models\Application\Application;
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

    /** @var \Illuminate\Support\Collection<string, string> */
    protected Collection $supportingDocuments;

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
            'people:id,application_id,first_name,last_name',
            'assets' => fn ($query) => $query
                ->select('id', 'kind_id', 'application_id', 'address_id')
                ->with('address:id,street_number,street_name,street_type'),
        ]);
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
                return $resources->map(function (Nameable $resource) use ($requirement, $documents) {
                    /** @var \App\SupportingDocuments\Requirement */
                    $requirement = $requirement::make($resource, $documents);

                    /**
                     * We want to transform the original (temporary) file paths into something more human
                     * readable i.e. resource name (person, address), document type, original filename.
                     *
                     * @return array<string, string>
                     */
                    return collect($requirement->existingFiles())->mapWithKeys(fn ($path): array => [
                        $path => vsprintf('%s - %s - %s', [
                            $resource->name(),
                            $requirement->name(),
                            Str::of($path)->after($requirement->documentPrefix())->trim('_'),
                        ]),
                    ])->filter();
                    // Collapse the resource-grouped paths into a flat collection, removing any empty values
                })->filter()->collapse();
                // Collapse the requirement type-grouped paths into a flat collection of original/target paths
            })->collapse();
    }
}
