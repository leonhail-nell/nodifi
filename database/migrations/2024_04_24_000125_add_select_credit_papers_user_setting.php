<?php

declare(strict_types=1);

use App\Models\Scopes\PlatformUserScope;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table
                ->tinyInteger('can_select_credit_papers')
                ->after('can_select_integrations')
                ->default(0);
        });

        $ids = User::query()
            ->withoutGlobalScope(PlatformUserScope::class)
            ->whereHas('roles', fn (Builder $query) => $query->whereIn('name', [
                'tenant-app-manager',
                'admin',
            ]))
            ->get()
            ->pluck('id')
            ->all();

        DB::table('user_settings')
            ->where('settingable_type', 'users')
            ->whereIntegerInRaw('settingable_id', $ids)
            ->update([
                'can_select_credit_papers' => 1,
            ]);
    }

    public function down(): void
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->dropColumn('can_select_credit_papers');
        });
    }
};
