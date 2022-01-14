<?php

use Illuminate\Database\Seeder;
use App\Http\Helpers\Console;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use Database\Seeds\Terms\Bits\TermsBaseData;
use Database\Seeds\Terms\Bits\TermGroupsBaseData;
use Illuminate\Support\Facades\Log;

class TermSeeder extends Seeder
{
    const DATA_PATH_WINDOWS = 'Database\Seeds\Terms\Json';
    const DATA_PATH_LINUX = 'database/seeds/terms/json';

    protected $data;

    public function run()
    {
        Log::debug('TermSeeder: Start seed.');

        $this->data['terms'] = TermsBaseData::terms();
        $this->data['term_groups'] = TermGroupsBaseData::termGroups();

        Log::debug('terms', [$this->data['terms']]);
        Log::debug('term_groups', [$this->data['term_groups']]);

        // Log::debug('aaa', [$this->data['terms'][0]]);

        $this->parseContentJsonFilesToArrays();

        // $this->createRecordsForAllFlows();

        Log::debug('TermSeeder: Seed complete.');
    }

    protected function parseContentJsonFilesToArrays()
    {
        $path = CommonHelpers::isWindows() ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path().'/'.$path; // absolute path is important so we can run this from processes initated from the browser

        foreach ($this->data['terms'] as &$term) {
            $jsonContents = file_get_contents($fullPath.'/'.$term['content']);

            $term['content'] = json_decode($jsonContents, true);
        }
    }

    // public function run()
    // {
    //     // seed terms

    //     Log::debug('hello');

    //     // seed term groups

    //     // create / update relationships
    // }
}
