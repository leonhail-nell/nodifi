<?php

declare(strict_types=1);

namespace App\Documents\Enums;

enum PdfGenerator
{
    case Snappy;

    case LaravelPdf;

    case Gotenberg;
}
