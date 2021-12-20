<?php

use App\Models\Application\Term;
use App\Models\Application\TermGroup;
use Illuminate\Database\Seeder;
use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Support\Facades\DB;


/**
 *  php artisan tenant:seed --class=TermsAndConditionContent --tenants={TENANT ID}
 */

class TermsAndConditionContent extends Seeder
{
    private $info_prefix = 'TERMS SEEDER: ';
    /**
     * Before running this seed please make sure that its the correct content 
     * of terms and condtion for the tenant
     * Check config file in folder database/seeds/terms/
     */

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $folderPath = ['Database', 'Seeds', 'Terms'];
        $path = CommonHelpers::isWindows() ? CommonHelpers::buildFilePath($folderPath) : strtolower(CommonHelpers::buildFilePath($folderPath));
        
        // lets get the full path of the groups
        $fullPath = base_path() .DIRECTORY_SEPARATOR . $path . DIRECTORY_SEPARATOR .'groups.json';
        if (!file_exists($fullPath)){
            $this->command->info($this->info_prefix. $fullPath . ' is not a config file');
            return;
        }

        // lets read the content and make it an array
        $groupsConfig = json_decode(file_get_contents($fullPath), TRUE);
        if (empty($groupsConfig) || !is_array($groupsConfig)) {
            $this->command->info($this->info_prefix . ' config is empty');
            return;
        }

        // loop to all available lenders
        foreach($groupsConfig['lenders'] as $lender) {
            // lets loop to groups
            foreach($lender['groups'] as $index => $group) {
                  // lets create the slug
                $newSlug = $lender['lender_code'] . '-' .str_replace(' ', '-', strtolower($group['slug']['new'])) .'-terms-' . $group['id'];
                $oldSlug = $lender['lender_code'] . '-' .str_replace(' ', '-', strtolower($group['slug']['old'])) .'-terms-' . $group['id'];

                $termGroup = null;
                if ( strtolower($group['method']) == 'post')
                    $termGroup = $this->createTermGroup($newSlug);
                
                if ( strtolower($group['method']) == 'patch')
                    $termGroup = $this->updateTermGroup($newSlug, $oldSlug);
                
                if ( strtolower($group['method']) == 'delete'){
                    $this->deleteTermGroup($newSlug);
                    // since delete no need to run terms
                    continue;
                }

                if (empty($termGroup)) {
                    $this->command->info($this->info_prefix. $newSlug . ' cant create group. Skipping');
                    continue;
                }
                    

                // lets loop the terms
                foreach($group['terms'] as $term) {
                    // lets get the content
                    $termPath = base_path() .DIRECTORY_SEPARATOR . $path . DIRECTORY_SEPARATOR . $term .'.json';
                    if (!file_exists($termPath)){
                        $this->command->info($this->info_prefix. $termPath . ' config does not exist');
                        continue;
                    }
                    $termConfig = json_decode(file_get_contents($termPath), TRUE);

                    if (!file_exists($termPath)){
                        $this->command->info($this->info_prefix. $termPath . ' empty term content');
                        continue;
                    }

                    $term = new Term;
                    $term->content = $termConfig['content'];
                    $term->save();
                    $termGroup->terms()->attach($term);
                    $termGroup->save();
                }
            }
        }

        $this->command->info($this->info_prefix . 'DONE');

    }

    private function deleteTermGroup($newSlug){
        $group = TermGroup::where('slug', $newSlug)->first();
        if (empty($group)) {
            $this->command->info( $this->info_prefix . 'No record found for group name. unable to delete ' . $newSlug);
            return;
        }
        $group->save();
        
        // lets remove all related terms on this
        DB::table('term_term_group')->where('term_group_id',  $group->id)->delete();
        $this->command->info( $this->info_prefix .  $newSlug . ' group successfully deleted but not the terms');
        $group->delete();

    }

    private function updateTermGroup($newSlug, $oldSlug){
        $group = TermGroup::where('slug', $newSlug)->first();
        // lets make sure the new name is unique
        if ( $group) {
            $this->command->info( $this->info_prefix . 'Slug namne ' . $newSlug . ' already exist');
            return;
        }

        $currentGroup = TermGroup::where('slug', $oldSlug)->first();
        if (empty($currentGroup)) {
            $this->command->info( $this->info_prefix . 'No record found for group name ' . $oldSlug);
            return;
        }

        $currentGroup->slug = $newSlug;
        $currentGroup->save();
        
        // lets remove all related terms on this
        DB::table('term_term_group')->where('term_group_id',  $currentGroup->id)->delete();
        $this->command->info( $this->info_prefix . 'Slug namne ' . $newSlug . ' updated');
        return $currentGroup;

    }



    private function createTermGroup($slug) {
        $group = TermGroup::where('slug', $slug)->first();

        if ($group) {
            $this->command->info( $this->info_prefix . 'Slug name ' . $slug . ' already exist');
            return;
        }

        $termGroup = new TermGroup;
        $termGroup->slug = $slug;
        $termGroup->save();

        return $termGroup;
    }
}
