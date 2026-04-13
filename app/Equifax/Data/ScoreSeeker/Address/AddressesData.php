<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Address;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;
use Spatie\LaravelData\DataCollection;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class AddressesData extends Data
{
    public function __construct(
        #[WithoutValidation]
        #[DataCollectionOf(AddressData::class)]
        public DataCollection $address,
    ) {}

    public static function fromRequest(ScoreSeekerFormRequest $request): self
    {
        return static::from([
            'address' => AddressData::collect(array_filter([
                $request->input('currentAddress'),
                $request->input('previousAddress'),
            ]), DataCollection::class),
        ]);
    }
}
