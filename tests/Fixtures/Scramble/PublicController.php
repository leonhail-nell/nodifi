<?php

declare(strict_types=1);

namespace Tests\Fixtures\Scramble;

use App\Http\Controllers\Controller;
use Dedoc\Scramble\Attributes\Group;

#[Group('Public')]
class PublicController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Public endpoint']);
    }

    public function store()
    {
        return response()->json(['message' => 'Public store endpoint']);
    }
}
