<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Data extends FlexibleDataTransferObject
{
    use ParsesDates;

    public int $id;

    public string $type;

    public int $application_id;

    public string $display_name;

    public string $path;

    public Detail $detail;

    public CarbonInterface $created_at;

    public CarbonInterface $updated_at;

    public function __construct(array $parameters)
    {
        $parameters['created_at'] = $this->parseDate(data_get($parameters, 'created_at'));
        $parameters['updated_at'] = $this->parseDate(data_get($parameters, 'updated_at'));

        parent::__construct($parameters);
    }
}
