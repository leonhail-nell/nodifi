<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;

use Illuminate\Support\Facades\Log;

class Jitterbit extends Model
{
    public static function upload($id, $process)
    {
        $url = Config::get('jitterbit.url');

        $url_with_variables = $url . "?NodiFi_appln_id=$id";

        Log::info('Flag. Record Id: ' . $id . ' Url : '. $url_with_variables);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt(
            $ch,
            CURLOPT_POSTFIELDS,
            "NodiFi_appln_id=$id"
        );
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $result = curl_exec($ch);
        curl_close($ch);

        if (Jitterbit::isJson($result)) {
            $result = json_decode($result);
        }
        return $result;
    }

    public static function sendRequestWithLog($id, $process_name, $job_name)
    {
        try {
            echo "Start $job_name <br/> \n";

            //$tenant = "nodifi";
            //$process_name = "Full Application";

            Log::info(
                "$process_name: Start uploading $job_name data to jitterbit. " ."Row ID: $id",
                [
                    //'tenant: ' . $tenant,
                    'application : ' . $id,
                    //'process_name : ' . $process_name,
                    'job_name : ' . $job_name
                ]
            );


            $result = Jitterbit::upload($id, $process_name);
            if (!empty($result)) {

                if (!is_string($result)) {
                    if (is_object($result)) {
                        ($result->success == 1 || $result->success == '1') ? $flag = 'Success' : $flag = 'Error';
                        // $result = json_encode($result);
                        Log::info('Flag. Record Id: '.$id . ' Jitterbit Response ', array($result));

                    } else {
                        $result = "Invalid message from Jitterbit";
                        Log::info('Error. Record Id: ' . $id . ' Jitterbit Response ', array($result));
                    }
                } else {
                    Log::info('Error. Record Id: ' . $id , ' Result from jb is a string. '. array($result));
                }

                echo "$result <br/> \n";
            } else {
                Log::info('Error. Record Id: ' . $id .' No response from jitterbit. ');
            }

            echo "Complete $job_name <br/> \n";
        } catch (\Exception $e) {
            echo $e->getMessage() . " <br/> \n";
            Log::info('Error. Record Id: ' . $id .' '. $e->getMessage() . ' ' . $e->getTraceAsString());
        }
    }

    public static function isJson($string)
    {
        try {
            json_decode($string);
            $is_json = TRUE;
        } catch (\Exception $e) {
            $is_json = FALSE;
        }
        return $is_json;
    }
}
