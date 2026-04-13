<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Equifax\Enums\PpsrFileDescription;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string|null $formatted_file_size
 */
class PpsrDetail extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * @return BelongsTo<EquifaxReport, $this>
     */
    public function equifaxReport(): BelongsTo
    {
        return $this->belongsTo(EquifaxReport::class);
    }

    public function isSearchCertificate(): bool
    {
        return $this->description == PpsrFileDescription::SearchCertificate->value;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'equifax_report_id' => 'string',
            'registration_number' => 'string',
            'search_number' => 'string',
            'search_certificate_number' => 'string',
            'description' => 'string',
            'file_path' => 'string',
            'file_size' => 'string',
            'restriction_detail' => 'string',
        ];
    }

    protected function formattedFileSize(): Attribute
    {
        return Attribute::make(
            get: fn () => (is_numeric($this->file_size)) ? sprintf('%.2f MB', $this->file_size / 1048576) : null,
        );
    }
}
