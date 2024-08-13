<?php

declare(strict_types=1);

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        // In order to ensure we have consistency of all database tables before
        // migrating primary keys to snowflakes, we need to ensure that each
        // foreign keyed model is using an unsigned biginteger field type.

        $this->updateFamPrimaryKeys();
        $this->updateFlexPrimaryKeys();

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('created_by_user_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('default_group_id')->nullable()->default(null)->change();
        });

        Schema::table('role_user', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->change();
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('group_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('owner_user_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('credit_officer_user_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('source_application_id')->nullable()->default(null)->change();
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('location_id')->nullable()->default(null)->change();
        });

        Schema::table('addressables', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->change();
        });

        Schema::table('application_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('application_id')->change();
            $table->unsignedBigInteger('user_id')->change();
        });

        Schema::table('application_user', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->change();
            $table->unsignedBigInteger('user_id')->change();
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('address_id')->nullable()->default(null)->change();
        });

        Schema::table('assetables', function (Blueprint $table) {
            $table->unsignedBigInteger('asset_id')->change();
        });

        Schema::table('assister_submissions', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->change();
        });

        Schema::table('assisters', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('bids', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('bid_lenders', function (Blueprint $table) {
            $table->unsignedBigInteger('bid_id')->change();
        });

        Schema::table('boxes', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('calculations', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('primary_applicant_id')->nullable()->default(null)->change();
        });

        Schema::table('commitment_term', function (Blueprint $table) {
            $table->unsignedBigInteger('term_id')->change();
        });

        Schema::table('commitments', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('committer_user_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('connector_types', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('connectors', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('owner_user_id')->nullable()->default(null)->change();
        });

        Schema::table('credit_proposal_disclosures', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('application_id')->change();
        });

        Schema::table('event_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('user_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('flow_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('event_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('group_id')->nullable()->default(null)->change();
        });

        Schema::table('event_webhook_subscription', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('expenseables', function (Blueprint $table) {
            $table->unsignedBigInteger('expense_id')->change();
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('address_id')->nullable()->default(null)->change();
        });

        Schema::table('file_notes', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('entity_id')->nullable()->default(null)->change();
        });

        Schema::table('flx1_listeners', function (Blueprint $table) {
            $table->unsignedBigInteger('listenerable_id')->change();
            $table->unsignedBigInteger('event_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('method_id')->nullable()->default(null)->change();
        });

        Schema::table('group_theme', function (Blueprint $table) {
            $table->unsignedBigInteger('group_id')->change();
            $table->unsignedBigInteger('theme_id')->change();
        });

        Schema::table('group_user', function (Blueprint $table) {
            $table->unsignedBigInteger('group_id')->change();
            $table->unsignedBigInteger('user_id')->change();
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('parent_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('organisation_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('active_theme_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('active_email_theme_id')->nullable()->default(null)->change();
        });

        Schema::table('incomeables', function (Blueprint $table) {
            $table->unsignedBigInteger('income_id')->change();
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('address_id')->nullable()->default(null)->change();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('lender_submissions', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->change();
        });

        Schema::table('lender_subs', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('lenders', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('address_id')->nullable()->default(null)->change();
        });

        Schema::table('liabilities', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('liabilityables', function (Blueprint $table) {
            $table->unsignedBigInteger('liability_id')->change();
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('mapping_results', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('mappings', function (Blueprint $table) {
            $table->unsignedBigInteger('software_id')->change();
        });

        Schema::table('occupancies', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('address_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('person_id')->nullable()->default(null)->change();
        });

        Schema::table('organisations', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('parts', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('parent_partable_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('child_partable_id')->nullable()->default(null)->change();
        });

        Schema::table('people', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('privacy_disclosures', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('application_id')->change();
            $table->unsignedBigInteger('person_id')->change();
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('quote_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('user_id')->change();
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('references', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('address_id')->nullable()->default(null)->change();
        });

        Schema::table('softwares', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('subs', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('term_groups', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('term_term_group', function (Blueprint $table) {
            $table->unsignedBigInteger('term_id')->change();
            $table->unsignedBigInteger('term_group_id')->change();
        });

        Schema::table('terms', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('themes', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('organisation_id')->nullable()->default(null)->change();
        });

        Schema::table('user_preferences', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('user_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('active_group_id')->nullable()->default(null)->change();
        });

        Schema::table('user_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('settingable_id')->nullable()->default(null)->change();
        });

        Schema::table('validations', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            $table->unsignedBigInteger('validatable_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
        });

        Schema::table('visas', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('webhook_notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });

        Schema::table('webhook_subscriptions', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
        });
    }

    protected function updateFamPrimaryKeys(): void
    {
        foreach (Resources::FAM as $resource) {
            Schema::table(str_replace('-', '_', $resource), function (Blueprint $table) {
                $table->unsignedBigInteger('id')->autoIncrement()->change()->unique();
            });
        }
    }

    protected function updateFlexPrimaryKeys(): void
    {
        foreach (Resources::FLEX as $resource) {
            Schema::table("flx1_{$resource}", function (Blueprint $table) {
                $table->unsignedBigInteger('id')->autoIncrement()->change();
            });
        }
    }
};
