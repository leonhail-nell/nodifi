<?php

namespace App\Nodifi\SimpleKyc\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

/**
 * We use the FlexibleDataTransferObject here rather than the plan DataTransferObject
 * as SimpleKYC's data model for the Application resource changes, depending which
 * endpoint it is being returned from. In this way, we can accept what's needed
 * dropping extra fields that aren't ever required (response, message, data).
 */
class Application extends FlexibleDataTransferObject
{
    use ParsesDates;

    /**
     * This option is used only when the object is instantiated from an API response.
     */
    public ?int $id;

    public ?string $applicationId;

    public ?string $referenceId;

    public ?string $organisationName;

    public ?string $abn;

    public ?string $acn;

    public ?string $type;

    public ?CarbonInterface $createdAt;

    public ?string $user;

    public ?string $pcn;

    public ?string $url;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->mapParameters($parameters);

        if (! isset($parameters['referenceId']) || blank($parameters['referenceId'])) {
            $parameters['referenceId'] = $this->referenceId();
        }

        $parameters['createdAt'] = $this->parseDate(data_get($parameters, 'createdAt'));

        parent::__construct($parameters);
    }

    public static function forId(string $applicationId): self
    {
        return new self([
            'application_id' => $applicationId,
        ]);
    }

    public static function forBusiness(string $abn): self
    {
        return new self([
            'abn' => $abn,
        ]);
    }

    public static function forCompany(string $acn): self
    {
        return new self([
            'acn' => $acn,
        ]);
    }

    public function setId(string $applicationId): self
    {
        return new self([
            'id' => $this->id,
            'application_id' => $applicationId,
            'referenceId' => $this->referenceId,
            'organisationName' => $this->organisationName,
            'abn' => $this->abn,
            'acn' => $this->acn,
            'type' => $this->type,
            'createdAt' => $this->createdAt,
            'user' => $this->user,
            'pcn' => $this->pcn,
            'url' => $this->url,
        ]);
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'application_id' => $this->applicationId,
            'reference_id' => $this->referenceId,
            'organisation_name' => $this->organisationName,
            'bn' => $this->abn,
            'cn' => $this->acn,
            'pcn' => $this->pcn,
            'url' => $this->url,
        ]);
    }

    protected function referenceId(): string
    {
        return 'PositiveLendingSolutions-Nodifi-'.uniqid();
    }

    public function __toString(): string
    {
        return $this->application_id ?: '';
    }

    protected function mapParameters(array $parameters): array
    {
        $map = [
            'application_id' => 'applicationId',
            'reference_id' => 'referenceId',
            'organization_name' => 'organisationName',
            'bn' => 'abn',
            'cn' => 'acn',
            'created_at' => 'createdAt',
        ];

        foreach ($parameters as $key => $value) {
            if (array_key_exists($key, $map)) {
                $parameters[$map[$key]] = $value;

                unset($parameters[$key]);
            }
        }

        if (is_string($id = data_get($parameters, 'id'))) {
            $parameters['applicationId'] = $id;

            unset($parameters['id']);
        }

        return $parameters;
    }
}
