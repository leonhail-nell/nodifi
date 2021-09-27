<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers\JsonApi\Resources;

class AddSlugOrganisationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('organisations', 'slug')) {

            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table(Resources::getTable('organisations'))->truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            DB::statement("ALTER TABLE organisations AUTO_INCREMENT = 1;");
        }

        Schema::table('organisations', function (Blueprint $table) {
            
            $table->string('slug')->unique()->after('name');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('organisations', function (Blueprint $table) {

            $table->dropColumn(['slug']);

        });
    }
}
