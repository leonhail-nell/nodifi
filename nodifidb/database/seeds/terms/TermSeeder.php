<?php

use Illuminate\Database\Seeder;
use App\Http\Helpers\Console;
use App\Http\Helpers\DataHelpers;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers\Tests\CommonHelpers;
use Database\Seeds\Terms\Bits\TermsBaseData;
use Database\Seeds\Terms\Bits\TermGroupsBaseData;
use Illuminate\Support\Facades\Log;
use App\Models\Application\Term;
use App\Models\Application\TermGroup;

class TermSeeder extends Seeder
{
    const DATA_PATH = ['database', 'seeds', 'terms', 'json'];

    public function run()
    {
        Log::debug('TermSeeder: Start seed.');

        $configTerms      = TermsBaseData::terms();
        $completeTermsConfig = $this->parseContentFilesToArrays($configTerms);
        $this->seedTerms($completeTermsConfig);

        $configTermGroups = TermGroupsBaseData::termGroups();
        $this->seedTermGroup($configTermGroups);

        $this->attachTermToTermGroup($configTermGroups);

        Log::debug('TermSeeder: Seed complete.');
    }

    /**
     * This will associate terms to term group
     */
    private function attachTermToTermGroup($termGroupData)
    {
        foreach ($termGroupData as $group) {
            $groupRec = TermGroup::where('slug', $group['slug'])->first();
            $this->removeRelationship($groupRec->id);
            $terms = Term::whereIn('slug', $group['terms'])->get();

            if ($terms) {
                $groupRec->terms()->attach($terms);
                $groupRec->save();
            }
        }
    }

    /**
     * This will seed the data in db. Update on exist and create if non
     * it will return tha
     */
    private function seedTerms($termsData)
    {
        foreach ($termsData as $term) {
            Term::firstOrCreate(
                [
                    'slug'        => $term['slug'],
                ],
                [
                    'description' => $term['description'],
                    'content'     => $term['content'],
                ],
            );
        }
    }

    /**
     * This will seed the data in db. Update on exist and create if non
     * it will return tha
     */
    private function seedTermGroup($termGroupData)
    {
        foreach ($termGroupData as $group) {
            TermGroup::updateOrCreate([
            'slug'        => $group['slug'],
            'source'      => 'seed',
            'description' => $group['description'],
        ]);
        }
    }

    /**
     * This will delete relationship of terms and term group
     */
    private function removeRelationship($termGroupId)
    {
        DB::table('term_term_group')->where('term_group_id', $termGroupId)->delete();
    }

    /**
     * Parse contents to the and reconstruct the
     * data.
     */
    protected function parseContentFilesToArrays($termData = [])
    {
        $path = CommonHelpers::buildFilePath(SELF::DATA_PATH);
        $folderPath = base_path() . DIRECTORY_SEPARATOR . $path; // absolute path is important so we can run this from processes initated from the browser
        $result = [];

        foreach ($termData as $term) {
            $filePath = $folderPath.'/'.$term['content'];
            // check if file exits
            if (!file_exists($filePath)) {
                Log::debug('TermSeeder: ' . $filePath . ' does not exist. Skipping');
                continue;
            }

            $htmlContent = file_get_contents($filePath);
            $term['content'] = $this->readJsoncContent($htmlContent);
            // lets just log if no content
            if (empty($term['content'])) {
                Log::debug('TermSeeder: ' . $filePath . ' cant read content');
            }
            array_push($result, $term);
        }

        return $result;
    }

    /**
     * convert jsonc contents to json readable value
     */
    private function readJsoncContent($contents)
    {
        // lets remove the comments
        $content = preg_replace('!/\*.*?\*/!s', '', $contents);
        $content = preg_replace('/\n\s*\n/', "\n", $content);

        $termContent = json_decode($content, true);
        return $termContent['content'] ?? '';
    }
}
