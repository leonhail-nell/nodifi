<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\SaloonResponses;

use App\Equifax\OrganisationIdentification\Data\OrganisationResult;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Collection;

final readonly class OrganisationIdentificationResponse
{
    public function __construct(
        /** @var Collection<array-key, OrganisationResult> */
        public Collection $organisations,
        public int $httpStatusCode,
        public ?string $errorMessage = null,
    ) {}

    /**
     * @param  Collection<array-key, OrganisationResult>  $collection
     */
    public static function fromCollection(Collection $collection): self
    {
        return new self(
            httpStatusCode: HttpResponse::HTTP_OK,
            errorMessage: null,
            organisations: $collection
        );
    }
}
