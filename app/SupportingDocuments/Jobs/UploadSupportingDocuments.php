<?php

namespace App\SupportingDocuments\Jobs;

use App\Box\Box;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\RequiredDocument;
use App\SupportingDocuments\Requirement;
use App\SupportingDocuments\Requirements\BankStatements;
use App\SupportingDocuments\Requirements\ProofOfIdentity;
use App\SupportingDocuments\Requirements\ProofOfIncome;
use App\SupportingDocuments\Requirements\ProofOfProperty;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadSupportingDocuments implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected ?Person $primaryPerson;

    public function __construct(
        public Application $application
    ) {
    }

    public function __invoke(Box $box)
    {
        $this->loadApplication();

        $this
            ->gatherSupportingDocuments()
            ->each(function (string $boxPath, string $storagePath) use ($box) {
                // We need to do the actual upload here (pending Sam's Box rewrite)
                if ($box->uploadFromStorage(
                    $storagePath,
                    $this->application->box->b2c_folder,
                    destinationFilename: $boxPath
                )) {
                    // Once the file is uploaded, we need to delete it from storage
                    Storage::delete("{$this->application->file_path}/{$storagePath}");
                }
            });
    }

    protected function loadApplication(): void
    {
        $this->application = $this->application->load([
            'people',
            'assets.address',
        ]);

        $this->primaryPerson = $this->application->getPrimaryPerson() ?: Person::make();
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
            }))->collapse()->reject->isEmpty()->collapse();
    }
}
