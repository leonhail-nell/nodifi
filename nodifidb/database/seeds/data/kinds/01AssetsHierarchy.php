<?php

use App\Http\Helpers\JsonApi\Resources;

$resourceType = 'assets';

return array([
    'id' => '01',
    'name' => 'assets',
    'children' => array(
        [
            'id' => '02',
            'name' => 'Cash in Bank',
            'children' => array(
                ['id' => '03', 'name' => 'Business Account'],
                ['id' => '04', 'name' => 'Personal Account'],
                ['id' => '05', 'name' => 'Term Deposit'],
            )
        ],
        [
            'id' => '06', 'name' => 'Home Contents',
            // 'children' => array(
            //     ['name' => 'Home Contents']
            // )
        ],
        [
            'id' => '07',
            'name' => 'Other Investment',
            'children' => array(
                ['id' => '08', 'name' => 'Business Equity'],
                ['id' => '09', 'name' => 'Goodwill of Business'],
                ['id' => '10', 'name' => 'Managed Funds'],
                ['id' => '11', 'name' => 'Shares'],
                ['id' => '12', 'name' => 'Superannuation'],
            )
        ],
        [
            'id' => '13',
            'name' => 'Property - Investment',
            'children' => array(
                ['id' => '14', 'name' => 'Investment Property']
            )
        ],
        [
            'id' => '15',
            'name' => 'Property - Owner Occupied',
            'children' => array(
                ['id' => '16', 'name' => 'Owner Occupied']
            )
        ],
        [
            'id' => '17',
            'name' => 'Stock & Equipment',
            'children' => array(
                [
                    'id' => '18',
                    'name' => 'Equipment',
                    'children' => array(
                        ['id' => '19', 'name' => 'Industrial Plant (Lathes etc)'],
                        ['id' => '20', 'name' => 'Material Handling (Fork Lifts etc)'],
                        ['id' => '21', 'name' => 'Medical Equipment'],
                        ['id' => '22', 'name' => 'Office Equipment (Copiers etc)'],
                        ['id' => '23', 'name' => 'Computer Hardware'],
                        ['id' => '24', 'name' => 'POS Systems'],
                        ['id' => '25', 'name' => 'Solar Equipment'],
                        ['id' => '26', 'name' => 'Other (Not Listed)'],
                    )
                ],
                [
                    'id' => '27',
                    'name' => 'Machinery',
                    'children' => array(
                        ['id' => '28', 'name' => 'Agricultural Machinery'],
                        ['id' => '29', 'name' => 'Yellow Goods'],
                    )
                ],
                ['id' => '30', 'name' => 'Stock'],
                ['id' => '31', 'name' => 'Tools of Trade'],
            )
        ],
        [
            'id' => '32',
            'name' => 'Vehicle - Motor',
            'children' => array(
                ['id' => '33', 'name' => 'Motor Vehicle']
            )
        ],
        [
            'id' => '34',
            'name' => 'Vehicle - Other',
            'children' => array(
                ['id' => '35', 'name' => 'Boat'],
                ['id' => '36', 'name' => 'Camper Trailer'],
                ['id' => '37', 'name' => 'Caravan'],
                [
                    'id' => '38',
                    'name' => 'Heavy Vehicles',
                    'children' => array(
                        ['id' => '39', 'name' => 'Prime Mover'],
                        ['id' => '40', 'name' => 'Rigid Truck (>4.5t)'],
                        ['id' => '41', 'name' => 'Trailer (Truck)'],
                        ['id' => '42', 'name' => 'Bus'],
                        ['id' => '43', 'name' => 'Crane'],
                    )
                ],
                ['id' => '44', 'name' => 'Motor Bike'],
                ['id' => '45', 'name' => 'Other Vehicle'],
                ['id' => '46', 'name' => 'Jetski'],
                ['id' => '47', 'name' => 'Motor Home'],
                ['id' => '48', 'name' => 'Light Trailer'],
                ['id' => '49', 'name' => 'Horse Float'],
            )
        ]
    )
]);