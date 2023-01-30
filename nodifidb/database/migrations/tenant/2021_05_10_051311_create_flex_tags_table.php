<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlexTagsTable extends Migration
{
    private $prefix = 'flx1_';

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("{$this->prefix}tags", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create("{$this->prefix}flow_{$this->prefix}tag", function (Blueprint $table) {
            $table->unsignedBigInteger('flow_id')->nullable();
            $table->unsignedBigInteger('tag_id')->nullable();

            $table->foreign('flow_id')->references('id')->on("{$this->prefix}flows")->onDelete('cascade');
            $table->foreign('tag_id')->references('id')->on("{$this->prefix}tags")->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table("{$this->prefix}flow_{$this->prefix}tag", function (Blueprint $table) {
            $table->dropColumn(['flow_id', 'tag_id']);
        });

        Schema::dropIfExists("{$this->prefix}flow_{$this->prefix}tag");
        Schema::dropIfExists("{$this->prefix}tags");
    }
}
