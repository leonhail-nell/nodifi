<?php

declare(strict_types=1);

namespace App\DataImport\Contracts;

use Illuminate\Support\Collection;

interface ImportDataProvider
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function individuals(): Collection;

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function organisations(): Collection;

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function applications(): Collection;

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function people(): Collection;

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function businesses(): Collection;

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function purchases(): Collection;
}
