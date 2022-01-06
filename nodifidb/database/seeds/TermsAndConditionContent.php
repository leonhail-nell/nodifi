<?php

use App\Models\Application\Term;
use App\Models\Application\TermGroup;
use Illuminate\Database\Seeder;
use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;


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
        $this->command->info($this->info_prefix . 'START');

        $folderPath = ['Database', 'Seeds', 'Terms'];
        $path = CommonHelpers::isWindows() ? CommonHelpers::buildFilePath($folderPath) : strtolower(CommonHelpers::buildFilePath($folderPath));
        
        //========================
        // START SEEDING THE GROUP
        //========================

        // lets get the full path of the groups
        $fullPath = base_path() .DIRECTORY_SEPARATOR . $path . DIRECTORY_SEPARATOR .'groups.jsonc';
        if (!file_exists($fullPath)){
            $this->command->error($this->info_prefix. $fullPath . ' is not a config file');
            return;
        }

        // lets read the content and make it an array
       $groupsConfig = $this->readJsoncContent(file_get_contents($fullPath));
        if (empty($groupsConfig) || !is_array($groupsConfig)) {
            $this->command->error($this->info_prefix . ' config is empty');
            return;
        }

        // loop to all available lenders
        foreach($groupsConfig['lenders'] as $lender) {
            foreach($lender['term-groups'] as $group) {
                $termGroup = null;

                // lets check if there is a value in old
                $update = !empty($group['slug']['old']);

                if ($update) {
                    $termGroup = $this->updateTermGroup($group['slug']['new'], $group['slug']['old'], $group['description']);
                } else {
                    $termGroup = $this->createTermGroup($group['slug']['new'], $group['description']);
                }

                if (empty($termGroup)) {
                    $this->command->warn($this->info_prefix. $group['slug']['new'] . ' cant create group. Skipping');
                    continue;
                }
            }
        }

        //========================
        // START SEEDING THE TERMS
        //========================

        // lets get all term files
        $termFolder = base_path() .DIRECTORY_SEPARATOR . $path;
        $termFiles = File::files($termFolder);

        // lets loop to all term files
        foreach($termFiles as $term) {
            // lets exclude groups config and non jsonc files
            if (strtolower($term->getExtension()) != 'jsonc' || strtolower($term->getFilename()) == 'groups.jsonc') {
                if (strtolower($term->getFilename()) != 'groups.jsonc') {
                    $this->command->error($this->info_prefix. 'Invalid term file: '. $term->getFilename() . ' Skipping');
                }
                continue;
            }
            
            // lets check if already seeded
            // lets make sure there is no extension added
            $termSlug = str_replace('.jsonc', '', $term->getFilename());
            if ($this->isTermSlugExist($termSlug)) {
                $this->command->warn($this->info_prefix. $term->getFilename() . ' already seeded. Skipping');
                continue;
            }

            // lets prepare to read the file
            $termConfig = $this->readJsoncContent(file_get_contents($term->getPathname()));
            if (empty($termConfig)) {
                $this->command->warn($this->info_prefix. $term->getPathname(). ': unreadable term content');
                continue;
            }
            
            // lets check if there is a group related
            $termGroups = [];
            if (is_array($termConfig['term-groups']) && count($termConfig['term-groups']) > 0) {
                $termGroups = $this->getTermGroupObject($termConfig['term-groups'], $groupsConfig);
            }
            
            // time to insert
            $term = new Term;
            $term->content     = $termConfig['content'];
            $term->description = $termConfig['description'];
            $term->slug        = $termSlug;
            $term->save();

            $this->command->info($this->info_prefix. $termSlug . ' term succesfully created');
            
            // lets relate the term to term groups
            if (!empty($termGroups)) {
                foreach($termGroups as $termGroup) {
                    $termGroup->terms()->attach($term);
                    $termGroup->save();
                }
            }

            // lets check if there is a term that needed to be detach from its group
            if (trim($termConfig['update-term']) != '') {
                $this->unrelateTerm($termConfig['update-term']);
            }
        }

        $this->command->info($this->info_prefix . 'END');

    }

    /**
     * This will unrelate specific term to its
     * current term group
     */
    private function unrelateTerm($termSlug) {
        // lets get the term id
        $term = $this->isTermSlugExist($termSlug);

        if (empty($term)) {
            $this->command->warn( $this->info_prefix . 'Cannot unrelate ' . $termSlug . '. Term does not exist');
            return;
        }

        // lets delete all relationship
        DB::table('term_term_group')->where('term_id', $term->id)->delete();
        $this->command->info($this->info_prefix. $termSlug . ' term succesfully removed from term group');

    }


    /**
     * Get the database object thru config id
     */
    private function getTermGroupObject($configIds, $groupsConfig) {
        $groupObjects = [];
        foreach($configIds as $configId) {

            foreach($groupsConfig['lenders'] as $lender) {

                foreach($lender['term-groups'] as $group) {

                    if ($configId == $group['id']) {
                        $slug = $group['slug']['new'];
                        $group = TermGroup::where('slug', $slug)->first();
                        if (!empty($group)) {
                            $groupObjects[] = $group;
                        }
                    }

                }
            }

        }
        return $groupObjects;
    }

    /**
     * convert jsonc contents to json readable value
     */
    private function readJsoncContent($contents) {
        // lets remove the comments
        $content = preg_replace('!/\*.*?\*/!s', '', $contents);
        $content = preg_replace('/\n\s*\n/', "\n", $content);

        return json_decode($content, true);
    }

    /**
     * This will check db if term is already exist using the slug
     */
    private function isTermSlugExist($slug) {
        $term = Term::where('slug', $slug)->first();
        return $term;
    }


    /**
     * UPdate term group
     */
    private function updateTermGroup($newSlug, $oldSlug, $description){
        $group = TermGroup::where('slug', $newSlug)->first();
        // lets make sure the new name is unique
        if ( $group) {
            $this->command->warn( $this->info_prefix . 'Slug namne ' . $newSlug . ' already exist skipping');
            return;
        }

        $currentGroup = TermGroup::where('slug', $oldSlug)->first();
        if (empty($currentGroup)) {
            $this->command->warn( $this->info_prefix . 'No record found for group name ' . $oldSlug);
            return;
        }

        $currentGroup->slug = $newSlug;
        $currentGroup->description = $description;
        $currentGroup->save();
        
        $this->command->info($this->info_prefix. 'Slug name '. $oldSlug . ' successfully updated to ' . $newSlug );
        return $currentGroup;

    }


    /**
     * Create terms
     */
    private function createTermGroup($slug, $description) {
        $group = TermGroup::where('slug', $slug)->first();

        if ($group) {
            $this->command->warn( $this->info_prefix . 'Slug name ' . $slug . ' already exist');
            return;
        }

        $termGroup = new TermGroup;
        $termGroup->slug = $slug;
        $termGroup->description = $description;
        $termGroup->save();

        return $termGroup;
    }
}
