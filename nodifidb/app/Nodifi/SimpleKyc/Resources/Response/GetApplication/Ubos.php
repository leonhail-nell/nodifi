<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class Ubos extends DataTransferObject
{
    public int $id;

    public string $type;

    public int $application_id;

    public string $display_name;

    public string $path;

    public Detail $detail;

    public string $created_at;

    public string $updated_at;
}
