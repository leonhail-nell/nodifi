<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Controllers\GeneratePDFController;
use App\Nodifi\MakeFile\pdf\QuotePdf;
use App\Nodifi\MakeFile\pdf\ApplicationPdf;

class MakeFileService extends Service
{

    protected $name = 'make-file';

    const CONFIG_PATH_WINDOWS = 'storage\app\dat\tests';
    const CONFIG_PATH_LINUX     = 'storage/app/dat/tests';

    public function runService()
    {
        $data = $this->data();
        $request = $data['data'];

        // * Validate Request
        if (!array_key_exists('file', $request)) {
            abort(400, "Must contain data.file attribute.");
        }

        switch ($request['file']) {
            case 'application-pdf':
                if (!array_key_exists('application-id', $request)) {
                    abort(400, "Must contain data.application-id attribute.");
                }
                $response = ApplicationPdf::pdf($request['application-id']);
                break;
            case 'quote-pdf':
                if (!array_key_exists('quote-setting-id', $request)) {
                    abort(400, "Must contain data.quote-setting-id attribute.");
                }
                $response = QuotePdf::pdf($request);
                break;
            default:
                abort(400, "File type is not supported of this service.");
                break;
        }

        //* Generate PDF in test mode

        if (array_key_exists('test-mode', $request) && $request['test-mode'] == 1)  {
            
            $response = $this->createDummyData();
        }

        $this->responseData   = $response['data'];
        $this->responseStatus = $response['status'];

    }


    private function createDummyData()
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS . '\dummy_pdf.php' : self::CONFIG_PATH_LINUX . '/dummy_pdf.php';
        $dummyPath = base_path($path);
        $dummyData = include($dummyPath);

        if ($dummyData) {
            
            return [
                'status' => 200,
                'data'   => $dummyData
            ];
        }

    }

}
