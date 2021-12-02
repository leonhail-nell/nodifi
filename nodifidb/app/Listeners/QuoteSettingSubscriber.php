<?php

namespace App\Listeners;

use App\Events\User\Registered;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Artisan;
use App\Models\Application\QuoteSetting;
use App\Http\Helpers\Console;

class QuoteSettingSubscriber
{
    
    public function createDefaultTemplate($event) 
    {
        // lets make sure we get the fresh config data
        Artisan::call('config:clear');
         
        // lets pull the default values in config
        $configTemplates = config('quotesetting.templates');

        $user = Resources::getClass('users')::find($event->user->id);
        $userSettings = $user->userSetting()->get()->toArray();

        // lets loop on user settngs
        foreach($userSettings[0] as $fieldPermission => $permissionValue)  {
            // lets loop on template
            foreach($configTemplates as $template) {
                if (!$this->hasTemplatePermission($fieldPermission, $permissionValue, $template['permissions'])) {
                    Console::info('Attribute ['. $fieldPermission . '] dont have permission to create [' . $template['template_id']. '] quote template');
                    continue;
                }

                // since it pass here we can create the template for the user
                $quoteSetting = new QuoteSetting;
                foreach($template['settings'] as $field => $val) {
                    $quoteSetting->$field = $val;
                }
                $user->quoteSettings()->save($quoteSetting);
            }
        }
        

    }

    /**
     * This will just check if the field permission
     * is added in the template permission
     */
    private function hasTemplatePermission($fieldPermission, $permissionValue , $templatePermissions) {
        // check if template have permission value if not its malformed config 
        if (empty($template['permission']))
            return false;

        if (!in_array($fieldPermission, $templatePermissions) || $permissionValue != 1)
            return false;
        
        return true;
    }

     /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(Registered::class, self::class . '@createDefaultTemplate');
    }
}
