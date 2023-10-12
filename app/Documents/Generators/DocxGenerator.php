<?php

declare(strict_types=1);

namespace App\Documents\Generators;

use App\Documents\Contracts\CanGenerateDocx;
use App\Documents\Exceptions\DocumentGenerationFailed;

class DocxGenerator
{
    public function generate(CanGenerateDocx $document): string
    {
        $file = $document->generate();

        throw_if(
            is_null($file),
            DocumentGenerationFailed::fileCouldNotBeCreated()
        );

        return file_get_contents($file->getRealPath()) ?: throw DocumentGenerationFailed::fileCouldNotBeRead();
    }
}
