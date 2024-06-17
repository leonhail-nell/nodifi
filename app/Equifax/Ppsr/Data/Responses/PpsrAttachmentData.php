<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\Responses;

use App\Data\Data;
use App\Models\Application\EquifaxReport;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Spatie\LaravelData\DataCollection;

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
    ) {
    }

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Equifax\Ppsr\Data\Responses\PpsrAttachmentData>
     */
    public static function fromArray(EquifaxReport $equifax): DataCollection
    {
        return static::collection(collect($equifax->ppsrDetails)->filter()->map(function ($detail) {
            return new static(
                registrationNumber: $detail->registration_number ?: '',
                restrictionDetail: $detail->restriction_detail ?: '',
                link: $detail->file_path ? $filePath = static::fileUrl($detail->file_path, 10) : '',
                fileSize: $detail->formatted_file_size ?? '',
                fileName: basename($detail->file_path ?: '') ?: '',
                description: $detail->description ?? '',
            );
        })->values());
    }
}
