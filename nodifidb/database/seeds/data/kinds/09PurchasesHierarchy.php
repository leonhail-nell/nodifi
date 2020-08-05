<?php

$models = config('models.tenants');
$name = 'purchases';
$modelClass = null;

foreach ($models as $model) {
    if(($name == $model['name'])){
        $modelClass = $model['class'];
        break;
    }
}

return array([
    'record_type' => (new $modelClass)->getTable(),
    'name' => class_basename($modelClass),
    'children' => array(
        [ 'name' => 'Motor Vehicle' ],
        [
            'name' => 'Leisure Goods',
            'children' => array(
                [ 'name' => 'Boat (Moared)' ],
                [ 'name' => 'Boat (Trailered)' ],
                [ 'name' => 'Camper Trailer' ],
                [ 'name' => 'Caravan' ],
                [ 'name' => 'Horse Float' ],
                [ 'name' => 'Jetski' ],
                [ 'name' => 'Light Trailer' ],
                [ 'name' => 'Marine Engine' ],
                [ 'name' => 'Motorbike (Road Registered)' ],
                [ 'name' => 'Motorhome' ],
                [ 'name' => 'Trail Bike (Unregistered)' ],
            ),
        ],
        [
            'name' => 'Heavy Vehicles',
            'children' => array(
                [ 'name' => 'Bus'],
                [ 'name' => 'Crane'],
                [ 'name' => 'Prime Mover'],
                [ 'name' => 'Rigid Truck (> 4.5t)'],
                [ 'name' => 'Trailer (Truck)'],
            ),
        ],
        [
            'name' => 'Agricultural Machinery',
            'children' => array(
                [ 'name' => 'Agricultural Machinery' ],
            ),
        ],
        [
            'name' => 'Yellow Goods',
            'children' => array(
                [ 'name' => 'Yellow Goods' ],
            ),
        ],
        [
            'name' => 'Other Equipment',
            'children' => array(
                [ 'name' => 'Computer Hardware' ],
                [ 'name' => 'Industrial Plant (Lathes etc)' ],
                [ 'name' => 'Material Handling (Fork Lifts etc)' ],
                [ 'name' => 'Medical Equipment' ],
                [ 'name' => 'Office Equipment (Copiers etc)' ],
                [ 'name' => 'Other (Not Listed)' ],
                [ 'name' => 'POS Systems' ],
                [ 'name' => 'Solar Equipment '],
            ),
        ],
        [
            'name' => 'Real Estate - Established',
            'children' => array(
                [ 'name' => 'Apartment/Unit/Flat' ],
                [ 'name' => 'Display Home' ],
                [ 'name' => 'Duplex' ],
                [ 'name' => 'Fully-Detached House' ],
                [ 'name' => 'Hobby Farm' ],
                [ 'name' => 'Kit Home' ],
                [ 'name' => 'Semi-Detached House' ],
                [ 'name' => 'Serviced Apartment' ],
                [ 'name' => 'Townhouse' ],
                [ 'name' => 'Vacant Land' ],
            ),
        ],
        [
            'name' => 'Real Estate - Construction'
        ],
        [
            'name' => 'Insurance - GAP Cover',
            'children' => array(
                [ 'name' => 'GAP Option 1' ],
                [ 'name' => 'GAP Option 2' ],
                [ 'name' => 'GAP Option 3' ],
                [ 'name' => 'GAP Option 4' ],
            ),
        ],
        [
            'name' => 'Insurance - CCI Cover',
            'children' => array(
                [ 'name' => 'Loan Termination Insurance' ],
                [ 'name' => 'Loan Protection Insurance' ],
            ),
        ],

        [
            'name' => 'Insurance - Warranty',
            'children' => array(
                [ 'name' => 'Warranty Product' ],
            ),
        ],
    )
]);