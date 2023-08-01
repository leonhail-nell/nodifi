<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Widget;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ServeScriptController extends Controller
{
    public function __invoke()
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
}
