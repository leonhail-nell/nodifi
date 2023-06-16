<?php

namespace Tests\Unit\Lenders\Money3\Actions;

use App\Lenders\Integrations\Money3\Actions\ApplicationSubmission\UploadMultipleDocument;
use App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Saloon;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders-Money3-ActualSubmission
 */
final class UploadMultipleDocumentTest extends ApplicationSubmissionTest
{
    /** @test */
    public function it_handles_successful_document_upload(): void
    {
        Saloon::fake([
            MockResponse::make([], Response::HTTP_ACCEPTED),
        ]);

        Storage::putFileAs("files/{$this->traveler->getApplication()->guid}", UploadedFile::fake()->create('money-3_sample.txt', 'this is just a test.'), 'money-3_sample.txt');

        $this->traveler->setLoanId(12345);

        $this->invokeAction(UploadMultipleDocument::class);

        $this->traveler->setLastFile('successful-document-upload');

        $this->assertSame(12345, $this->traveler->getLoanId());
        $this->assertSame('successful-document-upload', $this->traveler->getLastFile());
    }

    /** @test */
    public function it_handles_missing_loan_id(): void
    {
        $this->expectException(LoanApplicationException::class);
        $this->expectExceptionMessageMatches('/`loanId` is blank/');

        $this->invokeAction(UploadMultipleDocument::class);
    }
}
