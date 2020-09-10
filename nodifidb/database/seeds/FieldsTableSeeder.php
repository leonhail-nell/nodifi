<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Http\Helpers\DatabaseColumnHelpers;
use Illuminate\Support\Facades\DB;

class FieldsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {   
        $models = config('models.tenants');
        $exclude_col_arr = [ 'id', 'created_at', 'updated_at'];
        
        foreach ($models as $model) {
            array_push($exclude_col_arr,$model['foreign_key']);
        }
        
        $table_arr = ['loans', 'people', 'businesses', 'references', 'purchases', 'addresses', 'occupancies', 'incomes',
                            'expenses', 'assets', 'liabilities'];
                            
                            
        foreach ($table_arr as $table) {
            $col_arr = $this->getColumns($table, $exclude_col_arr);
            foreach ($col_arr as $col) {
                $this->insertField($table, $col);
            }
        }
    }
    
    private function getColumns(string $resource, array $exclude_arr) : array {
        
        // retrieve table columns from each resource
        $db_column_helpers = new DatabaseColumnHelpers;
        
        return $db_column_helpers->getTableColumns($resource, $exclude_arr);
    }
    
    private function insertField(string $record_type, string $name) : void {
        
        $data = [
            'record_type' => $record_type,
            'name' => $name,
            'label' => ucwords(preg_replace('/_+/', ' ', $name)),
            'created_at' => Carbon::now()->format('Y-m-d H:i:s')
        ];
        
        $this->insertIfNotExisting($data);
        
    }
    
    private function insertIfNotExisting(array $data): void {
        if ($this->getRow($data)->isEmpty()) {
            DB::table('fields')->insert($data);
        }

        return;
    }
    
    private function getRow(array $data): Illuminate\Support\Collection {

        $where = array_filter($data, function ($field) {
            return !in_array($field, ['created_at']);
        }, ARRAY_FILTER_USE_KEY);

        return DB::table('fields')->where($where)->get();
    }
}