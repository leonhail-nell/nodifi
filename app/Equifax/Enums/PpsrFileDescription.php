<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

enum PpsrFileDescription: string
{
    case Attachment = 'Attachment';

    case SearchCertificate = 'Search Certificate';
}
