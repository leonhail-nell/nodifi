<?php

use Illuminate\Database\Seeder;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Artisan;
use App\Models\Application\QuoteSetting;


class QuoteSettingTemplate extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         // lets make sure we get the fresh config data
         Artisan::call('config:clear');
         
         // lets pull the default values in config
         $defaultValues = config('quotesetting.templates');
        $cnt = 0;
        $users = $this->getAllUsersDoesntHaveTemplate();
        foreach($users as $user) {
            foreach($defaultValues as $type => $res) {
                $quoteSetting = new QuoteSetting;
                foreach($res as $field => $val) {
                    $quoteSetting->$field = $val;
                }
                $user->quoteSettings()->save($quoteSetting);
                $this->command->info('Creating quote setting template ('. $type .') for user id: ' . $user->id);
            }
            $cnt +=1;
        }
        $this->command->info('Total Users affected: '. $cnt );
    }

    private function getAllUsersDoesntHaveTemplate() {
       $usersWithTemplate = Resources::getClass('users')::whereHas('quotesettings', function($query) {
                    $query->where('template', 1)->groupBy('user_id');
                })->get();
        
       return  Resources::getClass('users')::whereNotIn('id',  $usersWithTemplate->pluck('id'))->get();

    }
}
