<?php

use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class EnableCanSelectAppInspectorFieldUserSettings extends Migration
{
    public function up()
    {
        $ids = User::query()
            ->whereHas('roles', fn (Builder $query) => $query->whereIn('name', [
                'tenant-app-manager',
                'admin',
            ]))
            ->get()
            ->pluck('id')
            ->toArray();

        DB::table('user_settings')
            ->where('settingable_type', 'users')
            ->whereIntegerInRaw('settingable_id', $ids)
            ->update([
                'can_select_app_inspector' => 1,
            ]);
    }
}
