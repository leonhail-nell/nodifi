<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Requests;

enum RecipientType
{
    case Person;

    case Email;

    case Phone;
}
