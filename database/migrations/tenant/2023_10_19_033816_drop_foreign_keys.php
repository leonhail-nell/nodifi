<?php

declare(strict_types=1);

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application as Models;
use App\Models\Flex as Flex;
use App\Permission;
use App\Role;
use App\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        // To prepare for changing all our of our primary keys and their references
        // to be changed to unsigned biginteger values, we must first remove all
        // the existing foreign key constraints used on the tenant databases.

        $this->dropFamReferences();

        Schema::table('application_permissions', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Application::class);
            $table->dropForeignIdFor(User::class);
        });

        Schema::table('application_user', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Application::class);
            $table->dropForeignIdFor(User::class);
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign('applications_created_by_user_id_foreign');
            $table->dropForeignIdFor(User::class, 'credit_officer_user_id');
            $table->dropForeignIdFor(Models\Group::class);
        });

        Schema::table('assister_submissions', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Assister::class);
        });

        Schema::table('bid_lenders', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Bid::class);
        });

        Schema::table('calculations', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Application::class);
        });

        Schema::table('commitment_term', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Commitment::class);
            $table->dropForeignIdFor(Models\Term::class);
        });

        Schema::table('commitments', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Application::class);
            $table->dropForeignIdFor(User::class, 'committer_user_id');
        });

        Schema::table('connector_types', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Lender::class);
        });

        Schema::table('connectors', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\ConnectorType::class);
            $table->dropForeignIdFor(User::class, 'owner_user_id');
        });

        Schema::table('event_logs', function (Blueprint $table) {
            $table->dropForeign('event_logs_client_id_foreign');
        });

        Schema::table('field_flx1_flow', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Field::class);
            $table->dropForeignIdFor(Flex\Flow::class);
        });

        Schema::table('file_notes', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Application::class);
        });

        Schema::table('flx1_block_flx1_subscription', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\Block::class);
            $table->dropForeignIdFor(Flex\Subscription::class);
        });

        Schema::table('flx1_blocks', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\Component::class);
            $table->dropForeignIdFor(Flex\Space::class);
            $table->dropForeignIdFor(Flex\Step::class);
        });

        Schema::table('flx1_flow_flx1_tag', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\Flow::class);
            $table->dropForeignIdFor(Flex\Tag::class);
        });

        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Application::class);
            $table->dropForeignIdFor(Flex\Flow::class);
        });

        Schema::table('flx1_flow_validation_rule', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\Flow::class);
            $table->dropForeignIdFor(Models\ValidationRule::class);
        });

        Schema::table('flx1_flows', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\Flow::class, 'parent_flow_id');
        });

        Schema::table('flx1_layout_space', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\Layout::class);
            $table->dropForeignIdFor(Flex\Space::class);
        });

        Schema::table('flx1_methods', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\MethodType::class);
        });

        Schema::table('flx1_redirects', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\Flow::class);
        });

        Schema::table('flx1_settings', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\Block::class);
        });

        Schema::table('flx1_states', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\StateType::class);
            $table->dropForeignIdFor(Flex\Step::class);
        });

        Schema::table('flx1_step_statuses', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\FlowStatus::class);
            $table->dropForeignIdFor(Flex\Step::class);
        });

        Schema::table('flx1_steps', function (Blueprint $table) {
            $table->dropForeignIdFor(Flex\Flow::class);
            $table->dropForeignIdFor(Flex\Layout::class);
        });

        Schema::table('group_theme', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Group::class);
            $table->dropForeignIdFor(Models\Theme::class);
        });

        Schema::table('group_user', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Group::class);
            $table->dropForeignIdFor(User::class);
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Organisation::class);
        });

        Schema::table('lender_quote_algorithms', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Lender::class);
            $table->dropForeign('lqa_lender_submission_connector_type_fk');
        });

        Schema::table('lender_submissions', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Lender::class);
        });

        Schema::table('lenders', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Address::class);
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Lender::class, 'actual_lender_id');
        });

        Schema::table('mapping_results', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Application::class);
        });

        Schema::table('mappings', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Software::class);
        });

        Schema::table('permission_role', function (Blueprint $table) {
            $table->dropForeignIdFor(Permission::class);
            $table->dropForeignIdFor(Role::class);
        });

        Schema::table('quote_settings', function (Blueprint $table) {
            $table->dropForeignIdFor(User::class);
        });

        Schema::table('role_user', function (Blueprint $table) {
            $table->dropForeignIdFor(Role::class);
            $table->dropForeignIdFor(User::class);
        });

        Schema::table('subs', function (Blueprint $table) {
            $table->dropForeign('sf1_cases_application_id_foreign');
        });

        Schema::table('term_term_group', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Term::class);
            $table->dropForeignIdFor(Models\TermGroup::class);
        });

        Schema::table('user_preferences', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Group::class, 'active_group_id');
            $table->dropForeignIdFor(User::class);
        });

        Schema::table('validations', function (Blueprint $table) {
            $table->dropForeignIdFor(Models\Application::class);
        });
    }

    protected function dropFamReferences(): void
    {
        foreach (Resources::FAM as $resource) {
            // FAM resources that are not linked to application
            if (in_array($resource, ['locations', 'bid-lenders'])) {
                continue;
            }

            Schema::table(str_replace('-', '_', $resource), fn (Blueprint $table) => $table->dropForeignIdFor(Models\Application::class));
        }
    }
};
