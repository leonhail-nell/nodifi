<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Enum\AttachmentType;
use App\Nodifi\Lixi\Resources\Package\Attachment\Content;
use Tests\TestCase;

uses(TestCase::class)->group('Lixi', 'Lixi-Resource');

describe(Content::class, function () {
    it('identifies a credit and privacy guide', function () {
        expect(new Content([
            'description' => Content::CREDIT_AND_PRIVACY_GUIDE,
            'type' => AttachmentType::other(),
        ]))->isPrivacyGuide()->toBeTrue();
    });

    it('does not classify other with different description as credit and privacy guide', function () {
        expect(new Content([
            'description' => 'some other document',
            'type' => AttachmentType::other(),
        ]))->isPrivacyGuide()->toBeFalse();
    });

    it('does not classify other type as credit and privacy guide', function () {
        expect(new Content([
            'description' => 'app_drivers_licence_front',
            'type' => AttachmentType::australianDriversLicence(),
        ]))->isPrivacyGuide()->toBeFalse();
    });
});
