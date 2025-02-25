<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class SectionsData extends Data
{
    public function __construct(
        public ?SectionData $coverPage = null,
        public ?SectionData $tableOfContents = null,
        public ?SectionData $brokerContactDetails = null,
        public ?SectionData $purpose = null,
        public ?SectionData $clientOverview = null,
        public ?SectionData $consolidatedGroup = null,
        public ?SectionData $businessStructureTree = null,
        public ?SectionData $proposedScenario = null,
        public ?SectionData $businessDetails = null,
        public ?SectionData $peopleDetails = null,
        public ?SectionData $feasibility = null,
        public ?SectionData $formulas = null,
    ) {
        $this->coverPage ??= new SectionData();
        $this->tableOfContents ??= new SectionData();
        $this->brokerContactDetails ??= new SectionData();
        $this->purpose ??= new SectionData();
        $this->clientOverview ??= new SectionData();
        $this->consolidatedGroup ??= new SectionData();
        $this->businessStructureTree ??= new SectionData();
        $this->proposedScenario ??= new SectionData();
        $this->businessDetails ??= new SectionData();
        $this->peopleDetails ??= new SectionData();
        $this->feasibility ??= new SectionData();
        $this->formulas ??= new SectionData();
    }
}
