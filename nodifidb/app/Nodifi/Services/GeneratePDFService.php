<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Http\Helpers\Tests\CommonHelpers;

class GeneratePDFService extends Service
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

        //* Generate PDF in test mode

        if (array_key_exists('test-mode', $request) && $request['test-mode'] == 1)  {
            
            $response = $this->createDummyData();

            $this->responseData   = $response['data'];
            $this->responseStatus = $response['status'];

        }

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

?>