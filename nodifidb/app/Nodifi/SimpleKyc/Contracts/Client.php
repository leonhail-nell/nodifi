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

    public function createApplication(Application $application): Application;
    public function getAllApplicationReports(Application $application): ApplicationReportsResponse;

    public function getApplications(DateTime $createdFrom, ?DateTime $createdTo = null);

    public function getApplications(DateTime $createdFrom, DateTime $createdTo);
    public function getApplication(Application $application);

    public function getApplicationData(Application $application);

    public function getApplicationReport(Application $application, string $hash, string $type);

    public function getApplicationStatus(Application $application): ApplicationStatusResponse;

    public function getApplicationTreeItem(Application $application, string $service);

    public function getApplicationTreeServices(Application $application): ApplicationTreeServicesResponse;

    public function updateApplication(Application $application);

    public function token(?string $token = null);

    public function response(): ?ZttpResponse;

    public function json(): array;

    public function errors(): MessageBag;

    public function status(): int;

    public function isOk(): bool;

    public function hasClientError(): bool;
}
