<?php

declare(strict_types=1);

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Flex as Flex;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Now that our primary keys and their references are all changed to
        // unsigned biginteger columns, we can restore the foreign keys we
        // had previously removed from the FAM and Flex database tables.
        $this->addFamReferences();
        $this->addPolymorphicReferences();

        Schema::table('addresses', function (Blueprint $table) {
            $table->foreign('location_id')->references('id')->on('locations')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('application_permissions', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('application_user', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->foreign('group_id')->references('id')->on('groups')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('owner_user_id')->references('id')->on('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('credit_officer_user_id')->references('id')->on('users')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->foreign('address_id')->references('id')->on('addresses')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('assister_submissions', function (Blueprint $table) {
            $table->foreign('assister_id')->references('id')->on('assisters')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::table('bid_lenders', function (Blueprint $table) {
            $table->foreign('bid_id')->references('id')->on('bids')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('calculations', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();

            // Add missing compound index on morph columns
            $table->index(['primary_applicant_type', 'primary_applicant_id']);
        });

        Schema::table('commitment_term', function (Blueprint $table) {
            $table->foreign('commitment_id')->references('id')->on('commitments')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('term_id')->references('id')->on('terms')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('commitments', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('committer_user_id')->references('id')->on('users')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::table('connector_types', function (Blueprint $table) {
            $table->foreign('lender_id')->references('id')->on('lenders')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::table('connectors', function (Blueprint $table) {
            $table->foreign('owner_user_id')->references('id')->on('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('connector_type_id')->references('id')->on('connector_types')->cascadeOnUpdate()->restrictOnUpdate();
        });

        Schema::table('credit_proposal_disclosures', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('lender_id')->references('id')->on('lenders')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::table('event_logs', function (Blueprint $table) {
            $table->foreign('client_id')->references('id')->on('oauth_clients')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('flow_id')->references('id')->on('flx1_flows')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('group_id')->references('id')->on('groups')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::table('event_webhook_subscription', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('webhook_subscription_id')->references('id')->on('webhook_subscriptions')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->foreign('address_id')->references('id')->on('addresses')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('field_flx1_flow', function (Blueprint $table) {
            $table->foreign('field_id')->references('id')->on('fields')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('flow_id')->references('id')->on('flx1_flows')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('file_notes', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_block_flx1_subscription', function (Blueprint $table) {
            $table->foreign('block_id')->references('id')->on('flx1_blocks')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('subscription_id')->references('id')->on('flx1_subscriptions')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_blocks', function (Blueprint $table) {
            $table->foreign('step_id')->references('id')->on('flx1_steps')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('component_id')->references('id')->on('flx1_components')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('space_id')->references('id')->on('flx1_spaces')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_flow_flx1_tag', function (Blueprint $table) {
            $table->foreign('flow_id')->references('id')->on('flx1_flows')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('tag_id')->references('id')->on('flx1_tags')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('flow_id')->references('id')->on('flx1_flows')->cascadeOnUpdate()->cascadeOnDelete();

            $table->index(['entity_type', 'entity_id']);
        });

        Schema::table('flx1_flow_validation_rule', function (Blueprint $table) {
            $table->foreign('flow_id')->references('id')->on('flx1_flows')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('validation_rule_id')->references('id')->on('validation_rules')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_flows', function (Blueprint $table) {
            $table->foreign('parent_flow_id')->references('id')->on('flx1_flows')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('flx1_layout_space', function (Blueprint $table) {
            $table->foreign('layout_id')->references('id')->on('flx1_layouts')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('space_id')->references('id')->on('flx1_spaces')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_listeners', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('method_id')->references('id')->on('flx1_methods')->cascadeOnUpdate()->cascadeOnDelete();

            $table->index(['listenerable_type', 'listenerable_id']);
        });

        Schema::table('flx1_methods', function (Blueprint $table) {
            $table->foreign('method_type_id')->references('id')->on('flx1_method_types')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_redirects', function (Blueprint $table) {
            $table->foreign('flow_id')->references('id')->on('flx1_flows')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_settings', function (Blueprint $table) {
            $table->foreign('block_id')->references('id')->on('flx1_blocks')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_states', function (Blueprint $table) {
            $table->foreign('step_id')->references('id')->on('flx1_steps')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('state_type_id')->references('id')->on('flx1_state_types')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_step_statuses', function (Blueprint $table) {
            $table->foreign('flow_status_id')->references('id')->on('flx1_flow_statuses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('step_id')->references('id')->on('flx1_steps')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('flx1_steps', function (Blueprint $table) {
            $table->foreign('flow_id')->references('id')->on('flx1_flows')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('layout_id')->references('id')->on('flx1_layouts')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('group_theme', function (Blueprint $table) {
            $table->foreign('group_id')->references('id')->on('groups')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('theme_id')->references('id')->on('themes')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('group_user', function (Blueprint $table) {
            $table->foreign('group_id')->references('id')->on('groups')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->foreign('organisation_id')->references('id')->on('organisations')->cascadeOnUpdate()->nullOnDelete();
            $table->foreign('active_theme_id')->references('id')->on('themes')->cascadeOnUpdate()->nullOnDelete();
            $table->foreign('active_email_theme_id')->references('id')->on('themes')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->foreign('address_id')->references('id')->on('addresses')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('kyc_lookups', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::table('lender_quote_algorithms', function (Blueprint $table) {
            $table->foreign('lender_id')->references('id')->on('lenders')->cascadeOnUpdate()->restrictOnDelete();
            // We need to specify the index name here; the generated value exceeds MySQL's limit (64 chars)
            $table
                ->foreign('lender_submission_connector_type_id', 'lqa_lender_submission_connector_type_fk')
                ->references('id')
                ->on('connector_types')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Schema::table('lender_submissions', function (Blueprint $table) {
            $table->foreign('lender_id')->references('id')->on('lenders')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('connector_id')->references('id')->on('connectors')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::table('lenders', function (Blueprint $table) {
            $table->foreign('address_id')->references('id')->on('addresses')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->foreign('actual_lender_id')->references('id')->on('lenders')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::table('mapping_results', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('mappings', function (Blueprint $table) {
            $table->foreign('software_id')->references('id')->on('softwares')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('occupancies', function (Blueprint $table) {
            $table->foreign('address_id')->references('id')->on('addresses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('person_id')->references('id')->on('people')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('parts', function (Blueprint $table) {
            $table->index(['parent_partable_type', 'parent_partable_id']);
            $table->index(['child_partable_type', 'child_partable_id']);
        });

        Schema::table('permission_role', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('permission_id')->references('id')->on('permissions')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('privacy_disclosures', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('person_id')->references('id')->on('people')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::table('quote_settings', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('references', function (Blueprint $table) {
            $table->foreign('address_id')->references('id')->on('addresses')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('role_user', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('subs', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('term_term_group', function (Blueprint $table) {
            $table->foreign('term_id')->references('id')->on('terms')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('term_group_id')->references('id')->on('term_groups')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('themes', function (Blueprint $table) {
            $table->foreign('organisation_id')->references('id')->on('organisations')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('user_preferences', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('active_group_id')->references('id')->on('groups')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('user_settings', function (Blueprint $table) {
            $table->index(['settingable_type', 'settingable_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('default_group_id')->references('id')->on('groups')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('validations', function (Blueprint $table) {
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();

            $table->index(['validatable_type', 'validatable_id']);
        });

        Schema::table('webhook_notifications', function (Blueprint $table) {
            $table->foreign('subscription_id')->references('id')->on('webhook_subscriptions')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    protected function addFamReferences(): void
    {
        foreach (Resources::FAM as $resource) {
            if (in_array($resource, ['locations', 'bid-lenders'])) {
                continue;
            }

            Schema::table(str_replace('-', '_', $resource), function (Blueprint $table) {
                $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
            });
        }
    }

    /**
     * These are all newly-added constraints on the polymorphic many-to-many tables.
     * We'll need to ensure that the FAM relations are not lost in these updates.
     */
    protected function addPolymorphicReferences(): void
    {
        Schema::table('addressables', function (Blueprint $table) {
            $table->foreign('address_id')->references('id')->on('addresses')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('assetables', function (Blueprint $table) {
            $table->foreign('asset_id')->references('id')->on('assets')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('commitmentables', function (Blueprint $table) {
            $table->foreign('commitment_id')->references('id')->on('commitments')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('expenseables', function (Blueprint $table) {
            $table->foreign('expense_id')->references('id')->on('expenses')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('incomeables', function (Blueprint $table) {
            $table->foreign('income_id')->references('id')->on('incomes')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::table('liabilityables', function (Blueprint $table) {
            $table->foreign('liability_id')->references('id')->on('liabilities')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }
};
