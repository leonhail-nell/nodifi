<?php

use App\Lenders\Integrations\Money3\Actions\ApplicationSubmission\UploadMultipleDocument;
use App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders-Money3-ActualSubmission');

it('handles successful document upload', function () {
    Saloon::fake([
        MockResponse::make([], Response::HTTP_ACCEPTED),
    ]);

    Storage::putFileAs("files/{$this->traveler->getApplication()->guid}", UploadedFile::fake()->create('money-3_sample.txt', 'this is just a test.'), 'money-3_sample.txt');

    $this->traveler->setLoanId(12345);

    $this->invokeAction(UploadMultipleDocument::class);

    $this->traveler->setLastFile('successful-document-upload');

    expect($this->traveler->getLoanId())->toBe(12345);
    expect($this->traveler->getLastFile())->toBe('successful-document-upload');
});

it('handles missing loan id', function () {
    $this->expectException(LoanApplicationException::class);
    $this->expectExceptionMessageMatches('/`loanId` is blank/');

    $this->invokeAction(UploadMultipleDocument::class);
});
