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

    static function getLayout($id) {
        return Layout::find($id);
    }

    static function getSpace($id) {
        return Space::find($id);
    }

    static function getComponent($id) {
        return Component::find($id);
    }

    static function getSubscription($id) {
        return Subscription::find($id);
    }
}