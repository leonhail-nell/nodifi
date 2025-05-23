<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\Responses;

use App\Data\Data;
use App\Models\Application\PpsrDetail;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;

class PpsrAttachmentData extends Data
{
    use GeneratesPdfUrl;

    public function __construct(
        public string $registrationNumber,
        public string $restrictionDetail,
        public string $link,
        public string $fileSize,
        public string $fileName,
        public string $description,
    ) {}

    public static function fromPpsrDetail(PpsrDetail $ppsrDetail): self
    {
        return new self(
            registrationNumber: $ppsrDetail->registration_number ?: '',
            restrictionDetail: $ppsrDetail->restriction_detail ?: '',
            link: $ppsrDetail->file_path ? static::fileUrl($ppsrDetail->file_path, 10) : '',
            fileSize: $ppsrDetail->formatted_file_size ?? '',
            fileName: basename($ppsrDetail->file_path ?: '') ?: '',
            description: $ppsrDetail->description ?? '',
        );
    }
}
