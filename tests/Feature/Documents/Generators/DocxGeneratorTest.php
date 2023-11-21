<?php

declare(strict_types=1);

namespace Tests\Feature\Documents\Generators;

use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\Top6;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Generators\DocxGenerator;
use App\Documents\PrivacyDisclosure;
use App\Values\Abn;
use SplFileInfo;
use Tests\TenantedTestCase;

class DocxGeneratorTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_generates_a_docx(): void
    {
        $generator = new DocxGenerator();

        $document = new PrivacyDisclosure(
            broker: new CreditRepresentitive(
                name: 'Sam Greenwood',
                entityName: 'Sam\'s Loans',
                address: 'Level 1 / 262 Marion Road, Netley, SA 5037',
                phone: '1300 000 000',
                abn: (string) new Abn('83105221967'),
                top6: Top6::forAssister(),
                number: '112233',
            ),
            acl: new ACL(
                number: '445566',
                entityName: 'Big Dog ACL',
                address: 'Level 1 / 262 Marion Road, Netley, SA 5037',
                email: 'bigdog@lmg.broker',
                abn: (string) new Abn('19619419028'),
                top6: Top6::forAssister(),
                phone: '0400000000',
            ),
            applicant: new Applicant(
                name: 'Sam Greenwood',
                phone: '0423350768',
                email: 'sam@samgreenwood.me'
            )
        );

        $base64 = $generator->generate($document);

        $this->assertNotEmpty($base64);
    }

    /**
     * @test
     */
    public function it_fails_if_the_document_doesnt_generate(): void
    {
        $generator = new DocxGenerator();

        $this->expectException(DocumentGenerationFailed::class);
        $this->expectExceptionCode(DocumentGenerationFailed::FILE_CANT_BE_CREATED);

        $generator->generate(new BadDocument);
    }
}

class BadDocument extends PrivacyDisclosure
{
    public function __construct()
    {
    }

    public function generate(?string $filename = null): ?SplFileInfo
    {
        return null;
    }
}
