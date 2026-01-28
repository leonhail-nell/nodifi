<?php

declare(strict_types=1);

namespace Tests\Fixtures\Scramble;

use App\Http\Controllers\Controller;
use App\Scramble\Attributes\HiddenFromPublicDocs;
use Dedoc\Scramble\Attributes\Group;

#[HiddenFromPublicDocs]
#[Group('Beta')]
class HiddenController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Hidden endpoint']);
    }

    public function store()
    {
        return response()->json(['message' => 'Hidden store endpoint']);
    }
}
