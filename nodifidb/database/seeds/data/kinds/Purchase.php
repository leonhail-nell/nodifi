<?php

return array(

    'resource' => 'purchases',

    // Head
    ['id' => '1', 'name' => '' /* will be added in the seeder */],

    ['id' => '2', 'parent_kind_id' => '1', 'name' => 'Motor Vehicle'],

    // Leisure Goods Family
    ['id' => '3',  'parent_kind_id' => '1', 'name' => 'Leisure Goods'],
    ['id' => '4',  'parent_kind_id' => '3', 'name' => 'Boat (Moared)' ],
    ['id' => '5',  'parent_kind_id' => '3', 'name' => 'Boat (Trailered)' ],
    ['id' => '6',  'parent_kind_id' => '3', 'name' => 'Camper Trailer' ],
    ['id' => '7',  'parent_kind_id' => '3', 'name' => 'Caravan' ],
    ['id' => '8',  'parent_kind_id' => '3', 'name' => 'Horse Float' ],
    ['id' => '9',  'parent_kind_id' => '3', 'name' => 'Jetski' ],
    ['id' => '10', 'parent_kind_id' => '3', 'name' => 'Light Trailer' ],
    ['id' => '11', 'parent_kind_id' => '3', 'name' => 'Marine Engine' ],
    ['id' => '12', 'parent_kind_id' => '3', 'name' => 'Motorbike (Road Registered)' ],
    ['id' => '13', 'parent_kind_id' => '3', 'name' => 'Motorhome' ],
    ['id' => '14', 'parent_kind_id' => '3', 'name' => 'Trail Bike (Unregistered)' ],

    // Heavy Vehicles Family
    ['id' => '15', 'parent_kind_id' => '1', 'name' => 'Heavy Vehicles'],
    ['id' => '16', 'parent_kind_id' => '15', 'name' => 'Bus'],
    ['id' => '17', 'parent_kind_id' => '15', 'name' => 'Crane'],
    ['id' => '18', 'parent_kind_id' => '15', 'name' => 'Prime Mover'],
    ['id' => '19', 'parent_kind_id' => '15', 'name' => 'Rigid Truck (> 4.5t)'],
    ['id' => '20', 'parent_kind_id' => '15', 'name' => 'Trailer (Truck)'],

    // Agricultural Machinery Family
    ['id' => '21', 'parent_kind_id' => '1', 'name' => 'Agricultural Machinery'],
    ['id' => '22', 'parent_kind_id' => '21', 'name' => 'Agricultural Machinery'], // Duplicate?

    // Yellow Goods Family
    ['id' => '23', 'parent_kind_id' => '1',  'name' => 'Yellow Goods'],
    ['id' => '24', 'parent_kind_id' => '23', 'name' => 'Yellow Goods'], // Duplicate?

    // Other Equipment family
    ['id' => '25', 'parent_kind_id' => '1',  'name' => 'Other Equipment'],
    ['id' => '26', 'parent_kind_id' => '25', 'name' => 'Computer Hardware' ],
    ['id' => '27', 'parent_kind_id' => '25', 'name' => 'Industrial Plant (Lathes etc)' ],
    ['id' => '28', 'parent_kind_id' => '25', 'name' => 'Material Handling (Fork Lifts etc)' ],
    ['id' => '29', 'parent_kind_id' => '25', 'name' => 'Medical Equipment' ],
    ['id' => '30', 'parent_kind_id' => '25', 'name' => 'Office Equipment (Copiers etc)' ],
    ['id' => '31', 'parent_kind_id' => '25', 'name' => 'Other (Not Listed)' ],
    ['id' => '32', 'parent_kind_id' => '25', 'name' => 'POS Systems' ],
    ['id' => '33', 'parent_kind_id' => '25', 'name' => 'Solar Equipment '],

    // Real Estate - Established family
    ['id' => '34', 'parent_kind_id' => '1',  'name' => 'Real Estate - Established'],
    ['id' => '35', 'parent_kind_id' => '34', 'name' => 'Apartment/Unit/Flat' ],
    ['id' => '36', 'parent_kind_id' => '34', 'name' => 'Display Home' ],
    ['id' => '37', 'parent_kind_id' => '34', 'name' => 'Duplex' ],
    ['id' => '38', 'parent_kind_id' => '34', 'name' => 'Fully-Detached House' ],
    ['id' => '39', 'parent_kind_id' => '34', 'name' => 'Hobby Farm' ],
    ['id' => '40', 'parent_kind_id' => '34', 'name' => 'Kit Home' ],
    ['id' => '41', 'parent_kind_id' => '34', 'name' => 'Semi-Detached House' ],
    ['id' => '42', 'parent_kind_id' => '34', 'name' => 'Serviced Apartment' ],
    ['id' => '43', 'parent_kind_id' => '34', 'name' => 'Townhouse' ],
    ['id' => '44', 'parent_kind_id' => '34', 'name' => 'Vacant Land' ],

    ['id' => '45', 'parent_kind_id' => '1',  'name' => 'Real Estate - Construction'],

    // Insurance - GAP Cover family
    // ['id' => '46', 'parent_kind_id' => '1',  'name' => 'Insurance - GAP Cover'],
    // ['id' => '47', 'parent_kind_id' => '46', 'name' => 'GAP Option 1' ],
    // ['id' => '48', 'parent_kind_id' => '46', 'name' => 'GAP Option 2' ],
    // ['id' => '49', 'parent_kind_id' => '46', 'name' => 'GAP Option 3' ],
    // ['id' => '50', 'parent_kind_id' => '46', 'name' => 'GAP Option 4' ],

    // Insurance - CCI Cover family
    // ['id' => '51', 'parent_kind_id' => '1',  'name' => 'Insurance - CCI Cover'],
    // ['id' => '52', 'parent_kind_id' => '51', 'name' => 'Loan Termination Insurance' ],
    // ['id' => '53', 'parent_kind_id' => '51', 'name' => 'Loan Protection Insurance' ],

    // Insurance - Warranty family
    // ['id' => '54', 'parent_kind_id' => '1',  'name' => 'Insurance - Warranty'],
    // ['id' => '55', 'parent_kind_id' => '54', 'name' => 'Warranty Product' ],
);