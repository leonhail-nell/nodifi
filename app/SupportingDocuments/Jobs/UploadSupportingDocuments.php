<?php

namespace App\SupportingDocuments\Jobs;

use App\Box\Box;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\OtherDocuments\OtherDocument;
use App\SupportingDocuments\RequiredDocument\RequiredDocument;
use App\SupportingDocuments\Requirement;
use App\SupportingDocuments\Requirements\BankStatements;
use App\SupportingDocuments\Requirements\OtherDocuments;
use App\SupportingDocuments\Requirements\ProofOfIdentity;
use App\SupportingDocuments\Requirements\ProofOfIncome;
use App\SupportingDocuments\Requirements\ProofOfProperty;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadSupportingDocuments implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected ?Person $primaryPerson;

    protected int $folder;

    public function __construct(
        public Application $application,
    ) {
        $this->loadApplication();

        if (is_null($this->application->box) || is_null($this->application->box->b2c_folder)) {
            Log::info('Unable to upload supporting document. Box folder missing.', [
                'application' => $this->application->guid,
                'box_folder' => $this->application->box?->b2c_folder,
            ]);

            return;
        }

        $this->folder = $this->application->box->b2c_folder;
    }

    public function __invoke(Box $box)
    {
        $this
            ->gatherSupportingDocuments()
            ->each(function (string $boxPath, string $storagePath) use ($box) {
                if ($box->uploadFromStorage(
                    $storagePath,
                    $this->folder,
                    destinationFilename: $boxPath
                )) {
                    // Once the file is uploaded, we need to delete it from storage
                    Storage::delete($storagePath);
                }
            });
    }

    protected function loadApplication(): void
    {
        $this->application = $this->application->load([
            'box',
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

            // Application requirements
            OtherDocuments::class => collect([$this->application]),
        ])
            ->map(function (Collection $resources, string $requirement) use ($documents) {
                return $resources->map(fn (Application|Asset|Person $resource) => $requirement::make($resource, $documents, $this->primaryPerson));
            })
            ->collapse()
            ->map(fn (Requirement $requirement) => $requirement->requirements()->map(function (RequiredDocument $document) {
                $owner = $document instanceof OtherDocument
                    ? $document->owner->applicationName()
                    : ($document->owner instanceof Application ? $document->owner->name : $document->owner->name());

                return collect($document->existingFiles())->mapWithKeys(fn (string $path) => [
                    "{$this->application->file_path}/{$path}" => vsprintf('%s - %s - %s', [
                        $document->type(),
                        $owner,
                        Str::of($path)->after($document->uploadPrefix())->trim('_')->toString(),
                    ]),
                ]);
            }))->collapse()->reject->isEmpty()->collapse();
    }
}
