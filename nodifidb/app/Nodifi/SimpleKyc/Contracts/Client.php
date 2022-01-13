<?php

namespace App\Nodifi\SimpleKyc\Contracts;

use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\ApplicationReportsResponse;
use App\Nodifi\SimpleKyc\Resources\Response\ApplicationStatusResponse;
use App\Nodifi\SimpleKyc\Resources\Response\ApplicationTreeServicesResponse;
use DateTime;
use Illuminate\Contracts\Support\MessageBag;
use Zttp\ZttpResponse;

interface Client
{
    public function createApplication(Application $application): string;

    public function getAllApplicationReports(Application $application): ApplicationReportsResponse;

    public function getFullTree(Application $application);

    public function getApplications(DateTime $createdFrom, DateTime $createdTo);

    public function getTreeItem();

    public function createTree();

    public function getApplicationStatus(Application $application): ApplicationStatusResponse;


    public function getApplicationTreeServices(Application $application): ApplicationTreeServicesResponse;

    public function token(?string $token = null);

    public function response(): ?ZttpResponse;

    public function json(): array;

    public function errors(): MessageBag;

    public function status(): int;

    public function isOk(): bool;

    public function hasClientError(): bool;
}
