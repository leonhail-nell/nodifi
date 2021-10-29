<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * note:
 * * ===================================================================
 * * see Role and Permissions matrix here: https://tinyurl.com/y5ratzud
 * * ===================================================================
 */

class RolesTableSeeder extends Seeder
{
    const ASSIGNABLE_ROLES_WIN = 'Database\Seeds\Data\AssignableRoles.php';
    const ASSIGNABLE_ROLES_LIN = 'database/seeds/data/AssignableRoles.php';

    const RESOURCE = 'roles';
    const CRUD = ['create', 'read', 'update', 'delete'];

    private $permissions;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable(self::RESOURCE))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->permissions = Resources::getClass('permissions');

        $roles = Resources::getClass(self::RESOURCE);

        foreach($this->roles() as $data)
        {
            $permissions = $data['permissions'] ?? [];
            unset ($data['permissions']);

            $role = $roles::create($data);

            if ($permissions) $role->permissions()->sync($permissions);
        }

        // $assignableRoles = require base_path() . "/" . (CommonHelpers::isWindows() ? self::ASSIGNABLE_ROLES_WIN : self::ASSIGNABLE_ROLES_LIN);

        // foreach($assignableRoles as $assigner => $assignees) {
        //     $roles::find($assigner)->assignees()->sync($assignees);
        // }
    }

    private function roles()
    {
        /**
         * Note: Rules Prefix
         *
         * * 1	admin
         * * 2	all (tenant)
         * * 3	org (organisation)
         * * 4	group
         * * 5	registered (own/user)
         * * 6	base (all api consumers inc. guests)
         */

        return [
            // For Nodifi developers only. Highest level access. Can CRUD all apps. Can CRUD all users.
            [
                'id' => '1-1',
                'name' => 'admin',
                'permissions' => $this->admin()
            ],


            // Can create/read all users. Can CRUD all apps.
            [
                'id' => '2-1',
                'name' => 'tenant-app-manager',
                'permissions' => $this->tenant('app-manager')
            ],

            // Can create/read all users. Can read all apps. Can CRU own apps
            [
                'id' => '2-2',
                'name' => 'tenant-app-viewer',
                'permissions' => $this->tenant('app-viewer')
            ],

            // Can CRU all users.
            [
                'id' => '2-3',
                'name' => 'tenant-user-manager',
                'active' => 0,
                'permissions' => $this->tenant('users')
            ],


            // Can read all users. Can CRUD all apps. within his org.
            [
                'id' => '3-1',
                'name' => 'org-app-manager',
                'permissions' => $this->organisation('app-manager')
            ],

            // Can read all users. Can read all apps. within his org.
            [
                'id' => '3-2',
                'name' => 'org-app-viewer',
                'permissions' => $this->organisation('app-viewer')
            ],

            // Can CRU all users within org.
            [
                'id' => '3-3',
                'name' => 'org-user-manager',
                'active' => 0,
                'permissions' => $this->organisation('users')
            ],


            // Can read all users. Can CRUD all apps. within his group
            [
                'id' => '4-1',
                'name' => 'group-app-manager',
                'permissions' => $this->group('app-manager')
            ],

            // Can read all users. Can read all apps. within his group
            [
                'id' => '4-2',
                'name' => 'group-app-viewer',
                'permissions' => $this->group('app-viewer')
            ],

            // Can CRU all users within group.
            [
                'id' => '4-3',
                'name' => 'group-user-manager',
                'active' => 0,
                'permissions' => $this->group('users')
            ],

            [
                'id' => '4-4',
                'name' => 'group-app-support',
                'active' => 1,
                'permissions' => $this->ids([
                    $this->permissions::search('read', 'group', ['users', 'user-settings']),
                    $this->permissions::search('read', 'group', Resources::FAM_SYSTEM),
                    $this->permissions::search(['create', 'read', 'update'], 'group', ['applications', 'quote-settings', 'flow-statuses', 'step-statuses']),
                    $this->permissions::search(['create', 'read',], 'group', ['file-notes']),
                    $this->permissions::search(self::CRUD, 'group', Resources::FAM),
                ]),
            ],

            // Can read own user. All registered users have this role.
            [
                'id' => '5-1',
                'name' => 'registered',
                'permissions' => $this->registered()
            ],

            // Can access B2B portal and features.
            [
                'id' => '5-2',
                'name' => 'broker',
                'permissions' => $this->broker()
            ],

            // Can access B2B portal and features.
            [
                'id' => '5-3',
                'name' => 'dealer',
                'permissions' => $this->dealer()
            ],


            // Not actually a role, does not get related to users, it's just a container for default permissions that are applied to all API consumers (registered and unregistered).
		    [
                'id' => '6-1',
                'name' => 'base',
                'permissions' => $this->base()
            ],

        ];
    }

    private function ids($queries)
    {
        $ids = [];
        if (is_array($queries))
        {
            foreach($queries as $query) {
                $ids = array_merge($ids, $query->pluck('id')->toArray());
            }
        }
        else {
            $ids = $queries->pluck('id')->toArray();
        }

        return $ids;
    }

    private function admin()
    {
        $crudResources = array_merge(Resources::FAM, Resources::FAM_SYSTEM, [
            'organisations', 'users',
            'applications', 'flow-statuses', 'step-statuses', 'validations',
            'quote-settings', 'quotes', 'file-notes','groups'
        ]);

        $permissions = $this->ids([
            $this->permissions::search('read', 'all', ['events', 'event-logs']),
            $this->permissions::search(self::CRUD, 'all', $crudResources),
            $this->permissions::search('read', 'all', 'calculations'),
        ]);

        return $permissions;
    }

    private function tenant($type = '') {

        $userPermissions = $this->ids($this->permissions::search('read', 'all', 'users'));

        return array_merge($this->higherPermissions($type, 'all'), $userPermissions);
    }

    private function organisation($type = '') {

        $userPermissions = $this->ids($this->permissions::search('read', 'organisation', 'users'));

        return array_merge($this->higherPermissions($type, 'organisation'), $userPermissions);
    }

    private function group($type = '') {
        return $this->higherPermissions($type, 'group');
    }

    private function registered()
    {
        $permissions = $this->ids([
            $this->permissions::search('read', 'own', ['users', 'validations', 'calculations']),
            $this->permissions::search(['create', 'read', 'update'], 'own', ['applications', 'flow-statuses', 'step-statuses']),
            $this->permissions::search(self::CRUD, 'own', Resources::FAM),
            $this->permissions::search('read', 'own', Resources::FAM_SYSTEM),
            $this->permissions::search(['create', 'read', 'update'], 'own', 'quote-settings'),
            $this->permissions::search(['create', 'read'], 'own', 'file-notes'),
        ]);

        return $permissions;
    }

    private function broker() {
        return [];
    }

    private function dealer() {
        return [];
    }

    private function base()
    {
        $permissions = $this->ids([
            $this->permissions::search('read', 'all', ['groups', 'organisations', 'roles']),
            $this->permissions::search('read', 'all', Resources::FAM_REFERENCE),
            $this->permissions::search('read', 'all', Resources::FLEX),
            $this->permissions::search('read', 'guest', ['validations', 'calculations']),
            $this->permissions::search('create', 'guest', 'users'),
            $this->permissions::search(['create', 'read', 'update'], 'guest', ['applications', 'flow-statuses', 'step-statuses']),
            $this->permissions::search(self::CRUD, 'guest', Resources::FAM),
            $this->permissions::search('read', 'guest', Resources::FAM_SYSTEM),
            $this->permissions::search(['create', 'read'], 'guest', 'file-notes'),
        ]);

        return $permissions;
    }

    private function higherPermissions($type, $level)
    {
        $defaultPermissions = $this->ids([
            $this->permissions::search('read', $level, ['validations', 'calculations']),
            $this->permissions::search('read', $level, Resources::FAM_SYSTEM),
        ]);

        switch ($type)
        {
            case 'app-viewer':
                $permissions = $this->ids([
                    $this->permissions::search('read', $level, Resources::FAM),
                    $this->permissions::search('read', $level, ['applications', 'flow-statuses', 'step-statuses']),
                    $this->permissions::search('read', $level, 'quote-settings'),
                    $this->permissions::search('read', $level, 'file-notes'),
                ]);
            break;

            case 'app-manager':
                $permissions = $this->ids([
                    $this->permissions::search(self::CRUD, $level, Resources::FAM),
                    $this->permissions::search(self::CRUD, $level, ['applications', 'flow-statuses', 'step-statuses']),
                    $this->permissions::search(self::CRUD, $level, 'quote-settings'),
                    $this->permissions::search(['create', 'read'], $level, 'file-notes'),
                    $this->permissions::search('read', $level, ['events', 'event-logs'])
                ]);
            break;

            case 'users':
                $permissions = $this->ids([
                    $this->permissions::search('update', $level, 'users'),
                ]);
            break;

            default:
                $permissions = [];
            break;
        }

        return array_merge($defaultPermissions, $permissions);
    }
}
