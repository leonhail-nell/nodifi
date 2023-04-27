<?php

namespace Database\Seeders;

use App\Box\Jobs\CreateFoldersForApplication;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatchBoxTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $applications = DB::table('applications')
        ->select('applications.id')
        ->leftJoin('boxes', 'boxes.application_id', '=', 'applications.id')
        ->where('boxes.id', null)
        ->take(1)
        ->get()->toArray();

        foreach ($applications as $key => $application) {
            CreateFoldersForApplication::dispatchSync($application);
        }
    }
}
