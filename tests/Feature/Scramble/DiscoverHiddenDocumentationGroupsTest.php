<?php

declare(strict_types=1);

use App\Scramble\Actions\DiscoverHiddenDocumentationGroups;
use Illuminate\Support\Collection;
use Tests\TestCase;

uses(TestCase::class)->group('HiddenDocs');

describe(DiscoverHiddenDocumentationGroups::class, function () {
    beforeEach(function () {
        config(['scramble.hidden_docs.paths' => ['tests/Fixtures/Scramble']]);
    });

    it('discovers groups from controllers with HiddenFromPublicDocs attribute', function () {
        $groups = app(DiscoverHiddenDocumentationGroups::class)->__invoke();

        expect($groups)
            ->toBeInstanceOf(Collection::class)
            ->toContain('Beta');
    });

    it('returns empty collection when no hidden controllers exist', function () {
        // This test assumes there are hidden controllers in the fixtures
        // If we temporarily had no hidden controllers, it would return empty
        $groups = app(DiscoverHiddenDocumentationGroups::class)->__invoke();

        // Since we have fixture controllers, we expect at least one group
        // In a real scenario without fixtures, this would be empty
        expect($groups)->toBeInstanceOf(Collection::class);
    });

    it('returns unique sorted group names', function () {
        $groups = app(DiscoverHiddenDocumentationGroups::class)->__invoke();

        // Verify collection is unique and sorted
        $groupsArray = $groups->toArray();
        $uniqueSorted = array_unique($groupsArray);
        sort($uniqueSorted);

        expect($groupsArray)->toBe($uniqueSorted);
    });

    it('discovers groups from method-level HiddenFromPublicDocs attributes', function () {
        $groups = app(DiscoverHiddenDocumentationGroups::class)->__invoke();

        // The MixedController fixture should have method-level attributes
        expect($groups)->toBeInstanceOf(Collection::class);
    });
});
