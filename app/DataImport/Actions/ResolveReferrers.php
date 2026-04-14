<?php

declare(strict_types=1);

namespace App\DataImport\Actions;

use App\Crm\Enums\IntroducerAgreementType;
use App\DataImport\Concerns\ExtractsRowValues;
use App\DataImport\Data\DataImportResult;
use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final readonly class ResolveReferrers
{
    use ExtractsRowValues;

    public function __construct() {}

    /**
     * Resolve referrer external references on application rows, create the
     * introducer Organisation + Group + User chain, and set referred_by_id.
     *
     * @param  Collection<int, array<string, mixed>>  $applicationRows
     * @param  Collection<string, Application>  $applications
     * @param  Collection<string, Individual>  $individuals
     * @param  Collection<string, Organisation>  $organisations
     */
    public function __invoke(
        Collection $applicationRows,
        Collection $applications,
        Collection $individuals,
        Collection $organisations,
        User $owner,
        Group $brokerGroup,
        DataImportResult $result,
    ): void {
        /** @var array<string, User> Keyed by individual external reference */
        $userCache = [];

        /** @var array<string, Organisation> Keyed by organisation external reference */
        $orgCache = [];

        foreach ($applicationRows as $index => $row) {
            $indRef = self::extractReference($row['referrer_individual_external_reference'] ?? null);
            $orgRef = self::extractReference($row['referrer_organisation_external_reference'] ?? null);

            if (blank($indRef) && blank($orgRef)) {
                continue;
            }

            $ref = $row['external_reference'] ?? null;
            $application = $applications->get($ref);

            if (is_null($application)) {
                continue;
            }

            try {
                $organisation = null;

                if (filled($orgRef)) {
                    $organisation = $this->resolveIntroducerOrganisation(
                        $orgRef, $organisations, $brokerGroup, $orgCache,
                    );
                }

                if (filled($indRef)) {
                    $introducerUser = $this->resolveIntroducerUser(
                        $indRef, $individuals, $organisation, $brokerGroup, $userCache,
                    );

                    if ($introducerUser !== null) {
                        $application->forceFill(['referred_by_id' => $introducerUser->id])->save();
                    }
                }
            } catch (\Throwable $e) {
                $result->addWarning('Referrers', $index + 2, "Failed to resolve referrer: {$e->getMessage()}");
            }
        }
    }

    /**
     * @param  Collection<string, Organisation>  $organisations
     * @param  array<string, Organisation>  $cache
     */
    private function resolveIntroducerOrganisation(
        string $orgRef,
        Collection $organisations,
        Group $brokerGroup,
        array &$cache,
    ): ?Organisation {
        if (isset($cache[$orgRef])) {
            return $cache[$orgRef];
        }

        $organisation = $organisations->get($orgRef);

        if (is_null($organisation)) {
            return null;
        }

        // If the organisation doesn't have an introducer group yet, find or create one
        if (is_null($organisation->introducer_group_id)) {
            $groupName = $organisation->business_name ?? $organisation->legal_name;

            $introducerGroup = $brokerGroup->children()
                ->where('platform', Platform::IntroducerPortal)
                ->where('name', $groupName)
                ->first();

            if (is_null($introducerGroup)) {
                $baseSlug = Str::slug(sprintf('Introducer %s for %s', $groupName, $brokerGroup->name));
                $slug = Group::where('slug', $baseSlug)->exists()
                    ? $baseSlug.'-'.Str::lower(Str::substr((string) $brokerGroup->id, -8))
                    : $baseSlug;

                $introducerGroup = Group::withoutEvents(fn () => $brokerGroup->children()->forceCreate([
                    'platform' => Platform::IntroducerPortal,
                    'name' => $groupName,
                    'active' => true,
                    'crm' => null,
                    'slug' => $slug,
                ]));
            }

            $organisation->forceFill([
                'introducer_group_id' => $introducerGroup->id,
                'introducer_agreement_type' => IntroducerAgreementType::PrivateUnpaid,
            ])->save();
        }

        $cache[$orgRef] = $organisation;

        return $organisation;
    }

    /**
     * @param  Collection<string, Individual>  $individuals
     * @param  array<string, User>  $cache
     */
    private function resolveIntroducerUser(
        string $indRef,
        Collection $individuals,
        ?Organisation $organisation,
        Group $brokerGroup,
        array &$cache,
    ): ?User {
        if (isset($cache[$indRef])) {
            return $cache[$indRef];
        }

        $individual = $individuals->get($indRef);

        if (is_null($individual)) {
            return null;
        }

        $introducerGroup = $organisation?->introducerGroup;

        if (is_null($introducerGroup)) {
            return null;
        }

        // Check if a user already exists for this individual
        $user = $introducerGroup->users()
            ->where('first_name', $individual->first_name)
            ->where('last_name', $individual->last_name)
            ->first();

        if (is_null($user)) {
            $user = User::forceCreate([
                'default_group_id' => $introducerGroup->id,
                'platform' => Platform::IntroducerPortal,
                'active' => false,
                'password' => null,
                'first_name' => $individual->first_name,
                'last_name' => $individual->last_name,
                'email' => $individual->email ?: '',
            ]);

            $user->groups()->attach($introducerGroup);

            $user->userSetting()->create([
                'b2b' => 1,
                'introducer' => 1,
            ]);

            $individual->introducerUsers()->attach($user);
        }

        // Link the individual as a key contact of the introducer organisation
        $alreadyLinked = Part::where('parent_partable_type', $organisation->getMorphClass())
            ->where('parent_partable_id', $organisation->id)
            ->where('child_partable_type', $individual->getMorphClass())
            ->where('child_partable_id', $individual->id)
            ->where('kind_id', Kinds\Part::keyContact()->value)
            ->exists();

        if (! $alreadyLinked) {
            AddCrmPart::make($brokerGroup)
                ->add($individual)
                ->to($organisation)
                ->as(Kinds\Part::keyContact())
                ->save();
        }

        $cache[$indRef] = $user;

        return $user;
    }
}
