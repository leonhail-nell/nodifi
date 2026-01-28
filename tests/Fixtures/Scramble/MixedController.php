<?php

declare(strict_types=1);

namespace Tests\Fixtures\Scramble;

use App\Http\Controllers\Controller;
use App\Scramble\Attributes\HiddenFromPublicDocs;
use Dedoc\Scramble\Attributes\Group;

#[Group('Mixed')]
class MixedController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Public endpoint in mixed controller']);
    }

    #[HiddenFromPublicDocs]
    public function adminStats()
    {
        return response()->json(['message' => 'Hidden method-level endpoint']);
    }

    public function store()
    {
        return response()->json(['message' => 'Public store endpoint']);
    }

    #[HiddenFromPublicDocs]
    public function internalReport()
    {
        return response()->json(['message' => 'Another hidden method-level endpoint']);
    }
}
