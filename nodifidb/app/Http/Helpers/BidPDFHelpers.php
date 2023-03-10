<?php

namespace App\Http\Helpers;

use App\Models\Application\Application;
use App\Models\Application\Kind;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Date;

class BidPDFHelpers
{
    public static function getDateFormat($date)
    {
        if ($date != null) {
            return $date->format('d M Y');
        } else {
            return $date;
        }
    }

    public static function validateDate($date, $format = 'Y-m-d')
    {
        $d = Date::createFromFormat($format, $date);
        // The Y ( 4 digits year ) returns TRUE for any integer with any number of digits so changing the comparison from == to === fixes the issue.
        return $d && $d->format($format) === $date;
    }

    public static function sanitizeKeys($data, $isExpense = false)
    {
        if ($isExpense) {
            $data = str_replace('living_', '', $data);
            $data = str_replace('_and_', ' & ', $data);
        }

        $data = str_replace('_', ' ', $data);
        $data = ucwords($data);

        return $data;
    }

    public static function getKindNames($resource)
    {
        $children = Kind::find($resource->kind->id)->children()->pluck('id');
        $parentKind = Kind::find($resource->kind->parent_kind_id);
        $childKind = null;

        if ($children->isEmpty() && ($parentKind->parent_kind_id != null)) {
            $childKind = $resource->kind->name;
        }

        return ($childKind) ? $parentKind->name.' - '.$childKind : $resource->kind->name;
    }

    public static function isNotShared($resource, $primaryDataArr)
    {
        return (array_key_exists($resource->id, $primaryDataArr)) ? false : true;
    }

    /**
     * Note: We can modify this function in the future to make it dynamic and can be reuse to other sections.
     * For now, this is only for the Employment History section order by situation (e.g Current, Secondary and Previous).
     */
    public static function getDataArrayFormat($orderBy)
    {
        switch ($orderBy) {
            case 'situation':
                $array = [
                    'Current' => [],
                    'Secondary' => [],
                    'Previous' => [],
                ];
                break;

            default:
                break;
        }

        return $array ?? [];
    }

    public static function getResourceHasPeopleParentParts(Application $application, string $resource, array $relationships): Collection
    {
        return $application->{$resource}()
                    ->whereHas('people', fn ($query) => $query->has('parentParts'))
                    ->with($relationships)
                    ->get();
    }
}
