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
        public string $link,
        public string $fileSize,
        public string $fileName,
        public string $description,
        public string $restrictionDetail,
    ) {
    }

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Equifax\Ppsr\Data\Responses\PpsrAttachmentData>
     */
    public static function fromArray(EquifaxReport $equifax): DataCollection
    {
        return static::collection(collect($equifax->ppsrDetails)->filter()->map(function ($detail) {
            return new static(
                registrationNumber: $detail['registration_number'] ?? '',
                link: $detail['file_path'] ? $filePath = static::fileUrl($detail['file_path'], 10) : '',
                fileSize: $detail['file_size'] ?? '',
                fileName: $detail['file_path'] ? basename($filePath) : '',
                description: $detail['description'] ?? '',
                restrictionDetail: $detail['restriction_detail'] ?? '',
            );
        })->values());
    }
}
