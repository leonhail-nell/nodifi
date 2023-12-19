<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Widget;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ServeScriptController extends Controller
{
    public function iframe()
    {
        return response()
            ->make(
                Storage::build([
                    'driver' => 'local',
                    'root' => public_path(),
                ])->get('widget/widget-iframe.js')
            )
            ->header('Content-Type', 'text/javascript; charset=UTF-8');
    }

    public function widget()
    {
        return response()
            ->make(
                Storage::build([
                    'driver' => 'local',
                    'root' => public_path(),
                ])->get('widget/widget.js')
            )
            ->header('Content-Type', 'text/javascript; charset=UTF-8');
    }

    public function remote()
    {
        return response()
            ->make(
                Storage::build([
                    'driver' => 'local',
                    'root' => public_path(),
                ])->get('nodifi-react/assets/remoteEntry.js')
            )
            ->header('Content-Type', 'text/javascript; charset=UTF-8');
    }
}
