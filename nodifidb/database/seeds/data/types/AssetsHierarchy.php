<?php

return array(
    array(
        'name' => 'Cash in Bank',
        'children' => array(
            ['name' => 'Business Account'],
            ['name' => 'Personal Account'],
            ['name' => 'Term Deposit'],
        )
    ),
    array(
        'name' => 'Home Contents',
        // 'children' => array(
        //     ['name' => 'Home Contents']
        // )
    ),
    array(
        'name' => 'Other Investment',
        'children' => array(
            ['name' => 'Business Equity'],
            ['name' => 'Goodwill of Business'],
            ['name' => 'Managed Funds'],
            ['name' => 'Shares'],
            ['name' => 'Superannuation'],
        )
    ),
    array(
        'name' => 'Property - Investment',
        'children' => array(
            ['name' => 'Investment Property']
        )
    ),
    array(
        'name' => 'Property - Owner Occupied',
        'children' => array(
            ['name' => 'Owner Occupied']
        )
    ),
    array(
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
    ),
    array(
        'name' => 'Vehicle - Motor',
        'children' => array(
            ['name' => 'Motor Vehicle']
        )
    ),
    array(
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
    )
);