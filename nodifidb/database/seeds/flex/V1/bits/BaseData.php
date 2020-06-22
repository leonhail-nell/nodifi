<?php

namespace Database\Seeds\Flex\V1\Bits;

use App\Models\Flex\Layout;
use App\Models\Flex\Space;
use App\Models\Flex\Component;
use App\Models\Flex\Subscription;

class BaseData {
    const LAYOUTS = [
        ['name' => 'FullWidth1'],
        ['name' => 'LeftSideBar1'],
        ['name' => 'RightSideBar1'],
        ['name' => 'DualSideBar1'],
    ];

    const SPACES = [
        ['name' => 'Header'],
        ['name' => 'Footer'],
        ['name' => 'Page'],
        ['name' => 'LeftSideBar'],
        ['name' => 'RightSideBar'],
    ];

    const COMPONENTS = [
        ['name' => 'HelloWorld1'],
        ['name' => 'HelloWorld2'],
        ['name' => 'HelloWorld3'],
        ['name' => 'StepIncrementer1'],
        ['name' => 'StepSelector1'],
        ['name' => 'TestEditor1'],
        ['name' => 'PurchaseEditor1'],
        ['name' => 'CreditHistoryEditor1'],
        ['name' => 'Header1'],
        ['name' => 'Footer1'],
    ];

    const SUBSCRIPTIONS = [
        ['name' => 'Stepable'],
        ['name' => 'Navable'],
    ];

    static function layout($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::LAYOUTS[$idx]['name'];
        return Layout::where('name', $name)->first();
    }

    static function space($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::SPACES[$idx]['name'];
        return Space::where('name', $name)->first();
    }

    static function component($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::COMPONENTS[$idx]['name'];
        return Component::where('name', $name)->first();
    }

    static function subscription($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::SUBSCRIPTIONS[$idx]['name'];
        return Subscription::where('name', $name)->first();
    }

    static function setLayoutSpace()
    {
        $mapping = SELF::LAYOUT_SPACE_MAPPING;

        foreach ($mapping as $map) {
            $layout = SELF::layout($map['layoutIdx']);

            foreach ($map['spaces'] as $spaceIdx) {

                $space = SELF::space($spaceIdx);
                // prevent duplicates
                if ($layout->spaces()->where('space_id', $space->id)->count() == 0) {
                    $layout->spaces()->save($space);
                }
            }
        }

        return;
    }
}
