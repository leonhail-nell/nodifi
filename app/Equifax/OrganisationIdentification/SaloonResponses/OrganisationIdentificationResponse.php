<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\SaloonResponses;

use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Collection;

final readonly class OrganisationIdentificationResponse
{
    public function __construct(
        /** @var \Illuminate\Support\Collection<array-key, \App\Equifax\OrganisationIdentification\Data\OrganisationResult> */
        public Collection $organisations,
        public int $httpStatusCode,
        public ?string $errorMessage = null,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Equifax\OrganisationIdentification\Data\OrganisationResult>  $collection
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
