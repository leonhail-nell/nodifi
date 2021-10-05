<?php

use App\Models\Application\Mapping;
use App\Models\Application\Software;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\BoxController;
use App\Models\Application\Box;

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

            $boxProcess = new BoxController();
            $boxData = $boxProcess->createFolder($application->id);

            $box = new Box;
            foreach ($boxData as $key => $value) {

                $box->{$key} = $value;
            }

            $box->save();
        }
    }

}
