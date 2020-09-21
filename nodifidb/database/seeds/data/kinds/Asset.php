<?php

return array(

    'resource' => 'assets',

    // Head
    ['id' => '1', 'name' => '' /* will be added in the seeder */ ],

    // Cash in Bank family
    ['id' => '2', 'parent_kind_id' => '1', 'name' => 'Cash in Bank' ],
    ['id' => '3', 'parent_kind_id' => '2', 'name' => 'Business Account' ],
    ['id' => '4', 'parent_kind_id' => '2', 'name' => 'Personal Account' ],
    ['id' => '5', 'parent_kind_id' => '2', 'name' => 'Term Deposit' ],

    // Home Contents
    ['id' => '6', 'parent_kind_id' => '1', 'name' => 'Home Contents' ],

    // Other Investment family
    ['id' => '7',  'parent_kind_id' => '1', 'name' => 'Other Investment' ],
    ['id' => '8',  'parent_kind_id' => '7', 'name' => 'Business Equity' ],
    ['id' => '9',  'parent_kind_id' => '7', 'name' => 'Goodwill of Business' ],
    ['id' => '10', 'parent_kind_id' => '7', 'name' => 'Managed Funds' ],
    ['id' => '11', 'parent_kind_id' => '7', 'name' => 'Shares' ],
    ['id' => '12', 'parent_kind_id' => '7', 'name' => 'Superannuation' ],

    // Property Invesment Family
    ['id' => '13', 'parent_kind_id' => '1',  'name' => 'Property - Investment' ],
    ['id' => '14', 'parent_kind_id' => '13', 'name' => 'Investment Property' ],

    // Property - Owner Occupied Family
    ['id' => '15', 'parent_kind_id' => '1',  'name' => 'Property - Owner Occupied' ],
    ['id' => '16', 'parent_kind_id' => '15', 'name' => 'Owner Occupied' ],

    // Stock & Equipment family
    ['id' => '17', 'parent_kind_id' => '1', 'name' => 'Stock & Equipment' ],
    // Equiment Family
    ['id' => '18', 'parent_kind_id' => '17', 'name' => 'Equipment' ],
    ['id' => '19', 'parent_kind_id' => '18', 'name' => 'Industrial Plant (Lathes etc)' ],
    ['id' => '20', 'parent_kind_id' => '18', 'name' => 'Material Handling (Fork Lifts etc)' ],
    ['id' => '21', 'parent_kind_id' => '18', 'name' => 'Medical Equipment' ],
    ['id' => '22', 'parent_kind_id' => '18', 'name' => 'Office Equipment (Copiers etc)' ],
    ['id' => '23', 'parent_kind_id' => '18', 'name' => 'Computer Hardware' ],
    ['id' => '24', 'parent_kind_id' => '18', 'name' => 'POS Systems' ],
    ['id' => '25', 'parent_kind_id' => '18', 'name' => 'Solar Equipment' ],
    ['id' => '26', 'parent_kind_id' => '18', 'name' => 'Other (Not Listed)' ],
    // Machinery Family
    ['id' => '27', 'parent_kind_id' => '17', 'name' => 'Machinery' ],
    ['id' => '28', 'parent_kind_id' => '27', 'name' => 'Agricultural Machinery' ],
    ['id' => '29', 'parent_kind_id' => '27', 'name' => 'Yellow Goods' ],
    // Stock
    ['id' => '30', 'parent_kind_id' => '17', 'name' => 'Stock' ],
    // Tools of Trade
    ['id' => '31', 'parent_kind_id' => '17', 'name' => 'Tools of Trade' ],

    // Vehicle - Motor Family
    ['id' => '32', 'parent_kind_id' => '1',  'name' => 'Vehicle - Motor' ],
    ['id' => '33', 'parent_kind_id' => '32', 'name' => 'Motor Vehicle' ],

    // Vehicle - Other Family
    ['id' => '34', 'parent_kind_id' => '1',  'name' => 'Vehicle - Other' ],
    ['id' => '35', 'parent_kind_id' => '34', 'name' => 'Boat' ],
    ['id' => '36', 'parent_kind_id' => '34', 'name' => 'Camper Trailer' ],
    ['id' => '37', 'parent_kind_id' => '34', 'name' => 'Caravan' ],
    // Heavy Vehicles Family
    ['id' => '38', 'parent_kind_id' => '34', 'name' => 'Heavy Vehicles' ],
    ['id' => '39', 'parent_kind_id' => '38', 'name' => 'Prime Mover' ],
    ['id' => '40', 'parent_kind_id' => '38', 'name' => 'Rigid Truck (>4.5t)' ],
    ['id' => '41', 'parent_kind_id' => '38', 'name' => 'Trailer (Truck)' ],
    ['id' => '42', 'parent_kind_id' => '38', 'name' => 'Bus' ],
    ['id' => '43', 'parent_kind_id' => '38', 'name' => 'Crane' ],
    // Vehicle - Other Family Cont.
    ['id' => '44', 'parent_kind_id' => '34', 'name' => 'Motor Bike' ],
    ['id' => '45', 'parent_kind_id' => '34', 'name' => 'Other Vehicle' ],
    ['id' => '46', 'parent_kind_id' => '34', 'name' => 'Jetski' ],
    ['id' => '47', 'parent_kind_id' => '34', 'name' => 'Motor Home' ],
    ['id' => '48', 'parent_kind_id' => '34', 'name' => 'Light Trailer' ],
    ['id' => '49', 'parent_kind_id' => '34', 'name' => 'Horse Float' ],
);