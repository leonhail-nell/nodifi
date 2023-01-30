<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Resources\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SimpleKycTestController extends Controller
{
    // TEMPORARY APPLICATION ID (change this to whatever record you want to check after creating it in SKYC)
    const APP_ID = '5437-6585-1985-7378';

    // ABN
    const ABN_VALID = '33004422486';

    const ABN_INVALID = 'not-a-valid-abn';

    // ACN
    const ACN_VALID = '142682513';

    const ACN_INVALID = 'not-a-valid-acn';

    /**
     * Basic examples for showing relationships.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $client = App::make(Client::class);

        $appId = $request->app; // add 'app=...' in url query when targeting a specific app (e.g. to get app data)

        switch ($request->test) {
            case 1:
                $testResult = $this->testNewApplication($client, '1111-2222-3333-4444'); // pass
                break;

                // ABN
            case 2:
                $testResult = $this->testValidAbn($client); // pass
                break;
            case 3:
                $testResult = $this->testInvalidAbn($client); // unresolved
                break;
            case 4:
                $testResult = $this->testInvalidAbnTryCatch($client); // pass
                break;

                // ACN
            case 5:
                $testResult = $this->testValidAcn($client); // pass
                break;
            case 6:
                $testResult = $this->testInvalidAcn($client); // unresolved
                break;
            case 7:
                $testResult = $this->testInvalidAcnTryCatch($client); // pass
                break;

            //
            case 8:
                $testResult = $this->testGetApplications($client); // unresolved
                break;
            case 9:
                $testResult = $this->testGetApplicationsTryCatch($client); // pass
                break;
            case 10:
                $testResult = $this->testGetApplicationStatusTryCatch($client, $appId); // pass (with t/c) ... though this returns 'null' until all status' are complete
                break;
            case 11:
                $testResult = $this->testGetApplicationTryCatch($client, $appId); // pass (with t/c)
                break;
            case 12:
                $testResult = $this->testGetApplicationDataTryCatch($client, $appId); // pass (with t/c)
                break;

            case 13:
                $testResult = $this->testGetApplicationTreeServicesTryCatch($client, $appId); // pass (with t/c)
                break;
        }

        if ($request->output === 'dd') {
            dd($testResult);
        } else {
            echo '<pre><code>'.print_r($testResult, true).'</code><pre>';
        }
    }

    protected function testNewApplication($client, $id = null)
    {
        $application = new Application([
            'applicationId' => $id,
            'referenceId' => 'PositiveLendingSolutions-Nodifi-a1b2c3d4',
            'abn' => '12345678901',
            'acn' => '123456789',
        ]);

        return $application;
    }

    /**
     * ABN.
     */
    protected function testValidAbn($client)
    {
        $application = $client->createApplication(
            Application::forBusiness(self::ABN_VALID)
        );

        if ($application->applicationId) {
            return ['Application was successfully created from ABN', $application];
        }
    }

    protected function testInvalidAbn($client)
    {
        $application = $client->createApplication(
            Application::forBusiness(self::ABN_INVALID)
        );

        return 'Should the client have the try/catch built in? If so, I would expect to see this message';
    }

    protected function testInvalidAbnTryCatch($client)
    {
        try {
            $application = $client->createApplication(
                Application::forBusiness(self::ABN_INVALID)
            );
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * ACN.
     */
    protected function testValidAcn($client)
    {
        $application = $client->createApplication(
            Application::forCompany(self::ACN_VALID)
        );

        if ($application->applicationId) {
            return ['Application was successfully created from ACN', $application];
        }
    }

    protected function testInvalidAcn($client)
    {
        $application = $client->createApplication(
            Application::forCompany(self::ACN_INVALID)
        );

        return 'Should the client have the try/catch built in? If so, I would expect to see this message';
    }

    protected function testInvalidAcnTryCatch($client)
    {
        try {
            $application = $client->createApplication(
                Application::forCompany(self::ACN_INVALID)
            );
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    protected function testGetApplications($client)
    {
        $response = $client->getApplications(now());

        if ($response->response) {
            return $response->applications;
        }

        return 'Should the client have the try/catch built in when there are no applications? If so, I would expect to see this message (when there are no applications)';
    }

    protected function testGetApplicationsTryCatch($client)
    {
        try {
            $response = $client->getApplications(now());

            if ($response->response) {
                return $response->applications;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    protected function testGetApplicationStatusTryCatch($client, $id)
    {
        try {
            $response = $client->getApplicationStatus(
                Application::forId($id)
            );

            if ($response->overallComplete()) {
                return $response->operationalStatus;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    protected function testGetApplicationTryCatch($client, $id)
    {
        try {
            $response = $client->getApplication(
                Application::forId($id)
            );

            if ($response->response === true) {
                return $response->data;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    protected function testGetApplicationDataTryCatch($client, $id)
    {
        try {
            $response = $client->getApplicationData(
                Application::forId($id)
            );

            if ($response->response === true) {
                return $response->data;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    protected function testGetApplicationTreeServicesTryCatch($client, $id)
    {
        try {
            $response = $client->getApplicationTreeServices(
                Application::forId($id)
            );

            if ($response->response === true) {
                return $response->services;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
