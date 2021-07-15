<?php

use App\Models\Application\Mapping;
use App\Models\Application\Software;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use App\Models\Application\Application;

class CreateSubsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       $query = DB::table("applications")
       ->select('applications.id')
       ->leftJoin("subs",'subs.application_id','=','applications.id')
       ->whereNull('subs.id')
       ->get();


       foreach ($query as $key => $app) {

            $application = Application::find($app->id);

            // echo $application->id;

            // echo "<br>";

            $application->sub()->updateOrCreate(
                [
                    'application_id'   => $application->id
                ]
            );

       }

    //    dd($query);
    }

   
}
