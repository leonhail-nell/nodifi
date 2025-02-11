<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Models\Application\EquifaxReport;
use Illuminate\Database\Eloquent\Factories\Factory;
use Tests\Concerns\HasPayloads;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\PpsrDetail>
 */
class PpsrDetailFactory extends Factory
{
    use HasPayloads;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'registration_number' => '0000123456',
            'search_number' => '0000123456',
            'search_certificate_number' => '0000123456',
            'description' => 'Search Certificate',
            'file_path' => '/s3/ppsr-detail-certificate-pdf.pdf',
            'file_size' => '260998',
            'restriction_detail' => 'Sample description detail',
        ];
    }

    public function withEquifaxReport()
    {
        return $this->state(fn () => [
            'equifax_report_id' => EquifaxReport::factory(),
        ]);
    }

    public function searchCertificate()
    {
        return $this->state(fn () => [
            'registration_number' => null,
            'search_number' => '0000123456',
            'search_certificate_number' => '0000123456',
            'description' => 'Search Certificate',
            'file_path' => '/s3/ppsr-detail-certificate-pdf.pdf',
            'file_size' => '260998',
            'restriction_detail' => 'Sample description detail',
        ]);
    }
}
