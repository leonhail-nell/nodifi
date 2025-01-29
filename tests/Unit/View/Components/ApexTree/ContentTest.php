<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\ApplicationForms\RoleTree\Data\Responses\BusinessEntityData;
use App\ApplicationForms\RoleTree\Data\Responses\MetaData;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Data\Responses\PersonEntityData;
use App\Data\KindData;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\View\Components\ApexTree\Content;
use Spatie\LaravelData\DataCollection;
use Tests\TestCase;

uses(TestCase::class);

describe('apextree content tests', function () {
    it('can process a business entity', function () {
        $nodeData = new NodeData(
            id: '0-0',
            kind: new KindData(id: '1-0', name: 'Applicant'),
            entity: new BusinessEntityData(
                id: '2-0',
                kind: new KindData(id: '2-1', name: 'Business'),
                parentKind: new KindData(id: '1-0', name: 'Applicant'),
                name: 'Smiths Scaffolding',
                abn: '12345678910',
                acn: ''
            ),
            children: new DataCollection(NodeData::class, []),
            meta: new MetaData(purpose: '', consolidatedGroupName: '', applicationType: null)
        );

        $content = Content::fromNodeData($nodeData);

        expect($content)
            ->header->toBe('Smiths Scaffolding')
            ->text->toBe('ABN: 12 345 678 910<br/>')
            ->subheading->toBe('Business - Primary Borrower');
    });

    it('can process a person entity', function () {
        $nodeData = new NodeData(
            id: '0-0',
            kind: new KindData(id: '1-0', name: 'Person'),
            entity: new PersonEntityData(
                id: '2-0',
                kind: new KindData(id: '2-1', name: 'Person'),
                parentKind: new KindData(id: '1-0', name: 'Applicant'),
                name: 'John Smith',
                phone: '0400000000',
                email: 'email@example.com',
                privacyStatus: IndividualDetailsStatus::NotSent,
                factFindStatus: IndividualDetailsStatus::NotSent
            ),
            children: new DataCollection(NodeData::class, []),
            meta: new MetaData(purpose: '', consolidatedGroupName: '', applicationType: null)
        );

        $content = Content::fromNodeData($nodeData);

        expect($content)
            ->header->toBe('John Smith')
            ->text->toBe('email@example.com<br/>0400 000 000')
            ->subheading->toBe('Person');
    });
});
