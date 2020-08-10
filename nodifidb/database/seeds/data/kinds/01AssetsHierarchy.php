<?php

use App\Http\Helpers\JsonApi\Resources;

$resourceType = 'assets';

return array([
    'record_type' => Resources::getTable($resourceType),
    'name' => class_basename(Resources::getClass($resourceType)),
    'children' => array(
        [
            'name' => 'Cash in Bank',
            'children' => array(
                ['name' => 'Business Account'],
                ['name' => 'Personal Account'],
                ['name' => 'Term Deposit'],
            )
        ],
        [
            'name' => 'Home Contents',
            // 'children' => array(
            //     ['name' => 'Home Contents']
            // )
        ],
        [
            'name' => 'Other Investment',
            'children' => array(
                ['name' => 'Business Equity'],
                ['name' => 'Goodwill of Business'],
                ['name' => 'Managed Funds'],
                ['name' => 'Shares'],
                ['name' => 'Superannuation'],
            )
        ],
        [
            'name' => 'Property - Investment',
            'children' => array(
                ['name' => 'Investment Property']
            )
        ],
        [
            'name' => 'Property - Owner Occupied',
            'children' => array(
                ['name' => 'Owner Occupied']
            )
        ],
        [
            'name' => 'Stock & Equipment',
            'children' => array(
                [
                    'name' => 'Equipment',
                    'children' => array(
                        ['name' => 'Industrial Plant (Lathes etc)'],
                        ['name' => 'Material Handling (Fork Lifts etc)'],
                        ['name' => 'Medical Equipment'],
                        ['name' => 'Office Equipment (Copiers etc)'],
                        ['name' => 'Computer Hardware'],
                        ['name' => 'POS Systems'],
                        ['name' => 'Solar Equipment'],
                        ['name' => 'Other (Not Listed)'],
                    )
                ],
                [
                    'name' => 'Machinery',
                    'children' => array(
                        ['name' => 'Agricultural Machinery'],
                        ['name' => 'Yellow Goods'],
                    )
                ],
                ['name' => 'Stock'],
                ['name' => 'Tools of Trade'],
            )
        ],
        [
            'name' => 'Vehicle - Motor',
            'children' => array(
                ['name' => 'Motor Vehicle']
            )
        ],
        [
            'name' => 'Vehicle - Other',
            'children' => array(
                ['name' => 'Boat'],
                ['name' => 'Camper Trailer'],
                ['name' => 'Caravan'],
                [
                    'name' => 'Heavy Vehicles',
                    'children' => array(
                        ['name' => 'Prime Mover'],
                        ['name' => 'Rigid Truck (>4.5t)'],
                        ['name' => 'Trailer (Truck)'],
                        ['name' => 'Bus'],
                        ['name' => 'Crane'],
                    )
                ],
                ['name' => 'Motor Bike'],
                ['name' => 'Other Vehicle'],
                ['name' => 'Jetski'],
                ['name' => 'Motor Home'],
                ['name' => 'Light Trailer'],
                ['name' => 'Horse Float'],
            )
        ]
    )
]);