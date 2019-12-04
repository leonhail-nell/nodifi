<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Controllers\ApiController;
use App\Models\Application\Application;
use App\Models\Application\User;
use Illuminate\Database\Eloquent\Model;

class Fetch extends ApiController
{

    public static function make(Model $model, $id = null)
    {
        /*
         *  TODO: Remove Fetch, Create, Update and Delete from JSON-API specs files. These functions should be on the `Tenant Groups` helpers
         *
         * */

        $relationships = $model::getRelated();
        $resultModel   = $model;

        if ($relationships) {
            $resultModel = $resultModel->with($relationships);
        }

        if (request()->user() && ! self::isTenantManager()) {
            if (count(request()->user()->groups) > 0) {
                $resultModel = self::getInGroupRecordsOnly($resultModel, $model);
            }
        }

        if ($id) {
            $resultModel = self::optionalRecordIdFinder($resultModel, $model, $id);
        } else {
            $resultModel = $resultModel->get();
        }

        return $resultModel;
    }

    private static function optionalRecordIdFinder($query, $model, $id)
    {
        if($model instanceof Application)
            $query = $query->where('id', $id)->orWhere('guid', $id)->first();
        else
            $query = $query->where('id', $id)->first();

        return $query;
    }

    private static function getInGroupRecordsOnly($model, $baseModel)
    {
        $userGroups = request()->user()->groups;

        $groupIds = [];
        foreach ($userGroups as $ug) {
            $groupIds[] = $ug->id;
        }

        if ($baseModel instanceof User) {
            $model = $model->whereHas('groups', function ($q) use ($groupIds) {
                $q->whereIn('group_id', $groupIds);
            });
        } elseif ($baseModel instanceof Application) {
            $model = $model->whereIn('group_id', $groupIds);
        } else {
            if ($apprel = self::checkIfModelHasApplications($baseModel)) {
                $model = $model->whereHas($apprel, function ($q) use ($groupIds) {
                    $q->whereIn('group_id', $groupIds);
                });
            }
        }

        return $model;
    }

    private static function checkIfModelHasApplications(Model $model)
    {
        if (method_exists($model, 'application')) {
            return 'application';
        } elseif (method_exists($model, 'applications')) {
            return 'applications';
        }

        return false;
    }

    private static function isTenantManager()
    {
        $user = request()->user();

        return isset($user->role) ? ($user->role->name == 'tenant_manager' || $user->role->name == 'admin') : false;
    }
}
