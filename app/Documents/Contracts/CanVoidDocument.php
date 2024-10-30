<?php

declare(strict_types=1);

namespace App\Documents\Contracts;

use App\Documents\Voiders\VoidReason;
use Illuminate\Support\Collection;

interface CanVoidDocument
{
    /**
     * @return string The name of the document we're voiding.
     */
    public function document(): string;

    /**
     * @return bool Determines if a Document can be voided.
     */
    public function shouldVoid(): bool;

    /**
     * @return Collection<VoidReason> A collection of reasons that detail why a document should be voided
     */
    public function reasons(): Collection;

    /**
     * @return void Perform the process of voiding documents.
     */
    public function void(): void;
}
