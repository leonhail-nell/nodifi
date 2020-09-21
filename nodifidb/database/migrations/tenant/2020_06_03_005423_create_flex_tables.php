<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFlexTables extends Migration
{
    private $prefix = 'flx1_'; // {sub_model_code}{sub_model_version}_{standard_laravel_convention}
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("{$this->prefix}flows", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('controller')->nullable();
            $table->text('config')->nullable();
            $table->timestamps();
        });

        Schema::create("{$this->prefix}layouts", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create("{$this->prefix}components", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create("{$this->prefix}spaces", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create("{$this->prefix}subscriptions", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create("{$this->prefix}steps", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('flow_id')->nullable();
            $table->unsignedBigInteger('layout_id')->nullable();
            $table->integer('index')->nullable();
            $table->string('name', 255)->nullable();
            $table->timestamps();

            $table->foreign('flow_id')->references('id')->on("{$this->prefix}flows")->onDelete('cascade');;
            $table->foreign('layout_id')->references('id')->on("{$this->prefix}layouts");
        });

        Schema::create("{$this->prefix}flow_statuses", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('application_id')->nullable();
            $table->unsignedBigInteger('flow_id')->nullable();
            $table->integer('current_step')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on("applications")->onDelete('cascade');
            $table->foreign('flow_id')->references('id')->on("{$this->prefix}flows")->onDelete('cascade');
        });

        Schema::create("{$this->prefix}step_statuses", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('flow_status_id')->nullable();
            $table->unsignedBigInteger('step_id')->nullable();
            $table->string('value', 120)->nullable();
            $table->timestamps();

            $table->foreign('flow_status_id')->references('id')->on("{$this->prefix}flow_statuses")->onDelete('cascade');
            $table->foreign('step_id')->references('id')->on("{$this->prefix}steps")->onDelete('cascade');
        });

        Schema::create("{$this->prefix}blocks", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('step_id')->nullable();
            $table->unsignedBigInteger('component_id')->nullable();
            $table->unsignedBigInteger('space_id')->nullable();
            $table->integer('order')->nullable();
            $table->timestamps();

            $table->foreign('step_id')->references('id')->on("{$this->prefix}steps")->onDelete('cascade');
            $table->foreign('component_id')->references('id')->on("{$this->prefix}components");
            $table->foreign('space_id')->references('id')->on("{$this->prefix}spaces");
        });

        Schema::create("{$this->prefix}settings", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('block_id')->nullable();
            $table->string('name')->nullable();
            $table->integer('value')->nullable();
            $table->string('context')->nullable();
            $table->timestamps();

            $table->foreign('block_id')->references('id')->on("{$this->prefix}blocks")->onDelete('cascade');
        });

        Schema::create("{$this->prefix}layout_space", function (Blueprint $table) {
            $table->unsignedBigInteger('layout_id')->nullable();
            $table->unsignedBigInteger('space_id')->nullable();

            $table->foreign('layout_id')->references('id')->on("{$this->prefix}layouts");
            $table->foreign('space_id')->references('id')->on("{$this->prefix}spaces");
        });

        Schema::create("{$this->prefix}block_subscription", function (Blueprint $table) {
            $table->unsignedBigInteger('block_id')->nullable();
            $table->unsignedBigInteger('subscription_id')->nullable();

            $table->foreign('block_id')->references('id')->on("{$this->prefix}blocks")->onDelete('cascade');
            $table->foreign('subscription_id')->references('id')->on("{$this->prefix}subscriptions");
        });

        // * NOTE: These tables uses are still vague
        Schema::create("{$this->prefix}flow_validation_rule", function (Blueprint $table) {
            $table->unsignedBigInteger('flow_id')->nullable();
            $table->unsignedInteger('validation_rule_id')->nullable();

            $table->foreign('flow_id')->references('id')->on('flx1_flows');
            $table->foreign('validation_rule_id')->references('id')->on('validation_rules');
        });
        Schema::create("field_{$this->prefix}flow", function (Blueprint $table) {
            $table->unsignedBigInteger('flow_id')->nullable();
            $table->unsignedInteger('field_id')->nullable();
            // $table->string('field_id', 30)->nullable();

            $table->foreign('flow_id')->references('id')->on('flx1_flows');
            $table->foreign('field_id')->references('id')->on('fields');
        });
        // * --------------------------------------------
    }

    /**
     * Reverse the migrations.
     *"
     * @return void
     */
    public function down()
    {
        $this->dropForeignKeys();

        Schema::drop("{$this->prefix}flows");
        Schema::drop("{$this->prefix}layouts");
        Schema::drop("{$this->prefix}components");
        Schema::drop("{$this->prefix}spaces");
        Schema::drop("{$this->prefix}subscriptions");
        Schema::drop("{$this->prefix}steps");
        Schema::drop("{$this->prefix}blocks");
        Schema::drop("{$this->prefix}layout_space");
        Schema::drop("{$this->prefix}block_subscription");
        Schema::drop("{$this->prefix}flow_validation_rule");
        Schema::drop("field_{$this->prefix}flow");
    }

    private function dropForeignKeys()
    {
        Schema::table("{$this->prefix}flow_statuses", function (Blueprint $table) {
            $table->dropForeign(['application_id']);
            $table->dropForeign(['flow_id']);
        });
        Schema::table("{$this->prefix}step_statuses", function (Blueprint $table) {
            $table->dropForeign(['flow_status_id']);
            $table->dropForeign(['step_id']);
        });
        Schema::table("{$this->prefix}settings", function (Blueprint $table) {
            $table->dropForeign(['block_id']);
        });
        Schema::table("{$this->prefix}block_subscription", function (Blueprint $table) {
            $table->dropForeign(['block_id']);
            $table->dropForeign(['subscription_id']);
        });
        Schema::table("{$this->prefix}layout_space", function (Blueprint $table) {
            $table->dropForeign(['layout_id']);
            $table->dropForeign(['space_id']);
        });
        Schema::table("{$this->prefix}blocks", function (Blueprint $table) {
            $table->dropForeign(['component_id']);
            $table->dropForeign(['space_id']);
            $table->dropForeign(['step_id']);
        });
        Schema::table("{$this->prefix}steps", function (Blueprint $table) {
            $table->dropForeign(['flow_id']);
            $table->dropForeign(['layout_id']);
        });
        Schema::table("{$this->prefix}flow_validation_rule", function (Blueprint $table) {
            $table->dropForeign(['flow_id']);
            $table->dropForeign(['validation_rule_id']);
        });
        Schema::table("field_{$this->prefix}flow", function (Blueprint $table) {
            $table->dropForeign(['flow_id']);
            $table->dropForeign(['field_id']);
        });
    }
}
