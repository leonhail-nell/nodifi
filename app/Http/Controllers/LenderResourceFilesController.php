<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Box\Box;
use App\Box\Enums\BoxScope;
use Illuminate\Http\Request;

class LenderResourceFilesController extends Controller
{
    public function __invoke(
        Request $request,
        Box $boxClient
    ) {

        $folderId = (string) $request->input('folderId');

        return response()->json(['boxToken' => $folderId ? $boxClient->scopedToken($folderId, [
            BoxScope::BaseExplorer,
            BoxScope::ItemPreview,
        ]) : '']);

    }
}
