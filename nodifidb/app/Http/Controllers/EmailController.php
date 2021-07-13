<?php

namespace App\Http\Controllers;

use App\Http\Helpers\ThemeHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Mail\SendMail;
use Illuminate\Support\Facades\Log;

class EmailController extends Controller
{
    public $data;

    public function __construct($data)
    {
        $data = is_object($data) ? $data : (object) $data;

        $data->active_theme = ThemeHelper::getTheme($data);
        $this->data = $data;
    }

    public function sendMail()
    {
        $data = $this->data;

        if (!empty($data)) {

            Mail::to($data->to)
                  ->bcc($data->bcc)
                  ->send(new SendMail($data));

        }

        // check for failures
        if (count(Mail::failures()) > 0) {
           Log::info('sendMail Error.', ['data: => ' . [$data]]);
        }
    }
}
