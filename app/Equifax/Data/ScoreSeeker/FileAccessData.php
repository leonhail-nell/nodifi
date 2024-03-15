<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class FileAccessData extends Data
{
    public function __construct(
        #[MapInputName('fileNumber')]
        public ?string $fileAccessClientReference = null,
    ) {
    }
}
