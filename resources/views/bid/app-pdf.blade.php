<?php

if (!function_exists('hex2rgba')) {
    function hex2rgba($color, $opacity = false)
    {

        $default = 'rgb(0,0,0)';

        //Return default if no color provided
        if (empty($color))
            return $default;

        //Sanitize $color if "#" is provided 
        if ($color[0] == '#') {
            $color = substr($color, 1);
        }

        //Check if color has 6 or 3 characters and get values
        if (strlen($color) == 6) {
            $hex = [$color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5]];
        } elseif (strlen($color) == 3) {
            $hex = [$color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2]];
        } else {
            return $default;
        }

        //Convert hexadec to rgb
        $rgb =  array_map('hexdec', $hex);

        //Check if opacity is set(rgba or rgb)
        if ($opacity) {
            if (abs($opacity) > 1)
                $opacity = 1.0;
            $output = 'rgba(' . implode(",", $rgb) . ',' . $opacity . ')';
        } else {
            $output = 'rgb(' . implode(",", $rgb) . ')';
        }

        //Return rgb(a) color string
        return $output;
    }
}


// dd($pdfData);

$applicant_index = 0;
$applicants_count = count($pdfData['borrower_summary']);
$hideApp = false;
$hideData = true;

$title = [];

foreach ($pdfData['applicants']['borrower'] as $applicant) {
    array_push($title, $applicant['firstname']);
};

if ($applicants_count > 1) {
    $title = implode(" & ", $title);
} else {
    if (isset($pdfData['applicants']['non-borrower']))
        $title = implode(" & ", $title);
    else
        $title = implode("", $title);
}


// Default base color
// $has_base_color = isset($pdfData['broker']['branding_color']) && $pdfData['broker']['branding_color'];
$base_color = $pdfData['broker']['branding_color'];

// $base_color = "#ff0000";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <!--  -->
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/bid.css' }}" />
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/app.css' }}" />


    <!-- Color Override -->
    <style>
        .text-blue {
            color: <?php echo hex2rgba($base_color, 1);
                    ?>;
        }

        .text-light-blue {
            color: <?php echo hex2rgba($base_color, 0.4);
                    ?>;
        }

        .blue {
            color: #fff;
            background: <?php echo hex2rgba($base_color, 1);
                        ?>;
        }

        .light-blue {
            background: <?php echo hex2rgba($base_color, 0.1);
                        ?>;
        }

        .page-intro .img-wrap {
            background: <?php echo hex2rgba($base_color);
                        ?>;
        }
    </style>


</head>

<body>

    <!-- Page 1 -->
    <div class="document page-intro blue">
        <div class="img-wrap">

            @if( isset($pdfData['broker']['logo_url']) && $pdfData['broker']['logo_url'] )

            <img src="{{ $pdfData['broker']['logo_url'] }}" width="160">

            @endif

        </div>
        <div class="wrap">
            <div class="overline">{{ substr($title, -1) == 's' ? $title."'" : $title . "'s"  }}</div>
            <div class="title">{{ $pdfData['broker']['document_name'] }}</div>
        </div>
        <div class="mt-5 text-center">

            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="180px" height="180px" viewBox="-2.75 -0.5 140 140" enable-background="new -2.75 -0.5 140 140" xml:space="preserve">
                <g>
                    <path fill="#FFFFFF" d="M118.332,81.93l-10.949-10.951c-0.188-0.188-0.441-0.293-0.707-0.293s-0.52,0.105-0.707,0.293 l-32.864,32.858c-0.085,0.085-0.146,0.187-0.195,0.295c-0.012,0.024-0.022,0.047-0.031,0.072c-0.009,0.022-0.021,0.042-0.028,0.065 l-4.381,15.331c-0.1,0.35-0.002,0.726,0.255,0.982c0.19,0.19,0.445,0.293,0.707,0.293c0.092,0,0.184-0.013,0.274-0.039l15.333-4.38 c0.022-0.006,0.042-0.02,0.063-0.027c0.026-0.009,0.051-0.021,0.076-0.032c0.107-0.049,0.209-0.11,0.293-0.194l32.861-32.859 C118.723,82.953,118.723,82.32,118.332,81.93z M84.764,114.082l-9.538-9.537l22.688-22.684l9.537,9.536L84.764,114.082z M74.307,106.453l8.549,8.548l-11.969,3.419L74.307,106.453z M108.864,89.983l-9.537-9.536l7.349-7.348l9.535,9.537L108.864,89.983 z" />
                    <path fill="#FFFFFF" d="M58.488,110.115H25.634c-4.278,0-7.759-3.481-7.759-7.762V33.266h15.521v6.761h-7.763c-0.553,0-1,0.448-1,1 v61.327c0,0.553,0.447,1,1,1H56.3c0.553,0,1-0.447,1-1c0-0.552-0.447-1-1-1H26.634V42.026h6.763v3.381c0,0.553,0.447,1,1,1H69.44 c0.553,0,1-0.447,1-1v-3.381h6.76v18.713c0,0.552,0.447,1,1,1s1-0.448,1-1V41.026c0-0.552-0.447-1-1-1h-7.76v-6.761h15.522v27.474 c0,0.552,0.447,1,1,1s1-0.448,1-1V32.266c0-0.553-0.447-1-1-1H70.44v-3.381c0-0.552-0.447-1-1-1h-7.806 c-0.404-4.391-3.483-8.761-9.718-8.761c-6.231,0-9.309,4.37-9.713,8.761h-7.808c-0.553,0-1,0.448-1,1v3.381H16.875 c-0.553,0-1,0.447-1,1v70.088c0,5.383,4.378,9.762,9.759,9.762h32.854c0.553,0,1-0.448,1-1 C59.488,110.563,59.041,110.115,58.488,110.115z M35.396,28.885h7.762c0.553,0,1-0.447,1-1c0-2.882,1.634-7.761,7.759-7.761 c6.129,0,7.764,4.879,7.764,7.761c0,0.553,0.447,1,1,1h7.76v15.522H35.396V28.885z" />
                    <path fill="#FFFFFF" d="M60.681,57.549H38.775c-0.553,0-1,0.447-1,1c0,0.552,0.447,1,1,1h21.905c0.553,0,1-0.448,1-1 C61.681,57.996,61.233,57.549,60.681,57.549z" />
                    <path fill="#FFFFFF" d="M60.681,66.31H38.775c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1h21.905c0.553,0,1-0.447,1-1 C61.681,66.758,61.233,66.31,60.681,66.31z" />
                    <path fill="#FFFFFF" d="M60.681,75.071H38.775c-0.553,0-1,0.447-1,1c0,0.552,0.447,1,1,1h21.905c0.553,0,1-0.448,1-1 C61.681,75.519,61.233,75.071,60.681,75.071z" />
                    <path fill="#FFFFFF" d="M51.917,85.832c0.553,0,1-0.447,1-1c0-0.552-0.447-1-1-1H38.775c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1 H51.917z" />
                </g>
            </svg>

        </div>
    </div>

    <!-- Page 2 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">A message from</div>
            <div class="title text-blue"><strong>Your broker</strong></div>
        </header>

        <div class="mb-3">
            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="100px" height="100px" viewBox="-2.75 -0.5 140 140" enable-background="new -2.75 -0.5 140 140" xml:space="preserve">
                <g>
                    <path fill="{{$base_color}}" d="M113.4,67.465c-0.006-0.089-0.03-0.174-0.064-0.26c-0.017-0.043-0.028-0.086-0.051-0.126 c-0.009-0.016-0.01-0.033-0.02-0.048c-0.052-0.077-0.122-0.132-0.19-0.188c-0.02-0.016-0.028-0.042-0.05-0.056L97.674,56.231 V24.238c0-0.5-0.404-0.905-0.905-0.905H37.731c-0.5,0-0.905,0.405-0.905,0.905v31.994l-15.35,10.554 c-0.019,0.013-0.026,0.035-0.044,0.049c-0.071,0.057-0.143,0.115-0.196,0.195c-0.01,0.015-0.011,0.033-0.02,0.048 c-0.023,0.04-0.034,0.083-0.051,0.126c-0.034,0.086-0.058,0.171-0.064,0.261c-0.002,0.023-0.017,0.043-0.017,0.067v41.326 c0,3.755,3.055,6.809,6.808,6.809h78.717c3.753,0,6.809-3.054,6.809-6.809V67.532C113.417,67.508,113.402,67.488,113.4,67.465z M110.897,67.521l-13.223,8.816V58.429L110.897,67.521z M36.826,76.336l-13.222-8.815l13.222-9.091V76.336z M106.608,113.856 H27.892c-2.756,0-4.998-2.242-4.998-4.998V69.224L45.1,84.029c0.153,0.103,0.329,0.152,0.503,0.152 c0.291,0,0.578-0.142,0.752-0.403c0.277-0.415,0.166-0.978-0.25-1.256l-7.5-5c0.009-0.051,0.031-0.098,0.031-0.152V25.144h57.228 v52.228c0,0.054,0.021,0.101,0.03,0.152l-7.499,5c-0.416,0.278-0.528,0.841-0.25,1.256c0.174,0.262,0.461,0.403,0.753,0.403 c0.173,0,0.348-0.05,0.502-0.152l22.207-14.806v39.635C111.607,111.614,109.365,113.856,106.608,113.856z" />
                    <path fill="{{$base_color}}" d="M81.593,86.505c-0.161-0.128-0.361-0.198-0.566-0.198H53.474c-0.206,0-0.405,0.07-0.566,0.198 l-19.678,15.742c-0.39,0.313-0.452,0.883-0.141,1.273c0.313,0.393,0.879,0.453,1.273,0.142l19.43-15.545h26.917l19.43,15.545 c0.169,0.133,0.367,0.197,0.565,0.197c0.266,0,0.529-0.116,0.708-0.339c0.312-0.391,0.25-0.96-0.141-1.273L81.593,86.505z" />
                    <path fill="{{$base_color}}" d="M49.538,36.95h7.873c0.5,0,0.906-0.404,0.906-0.905c0-0.5-0.405-0.904-0.906-0.904h-7.873 c-0.5,0-0.905,0.404-0.905,0.904C48.633,36.546,49.038,36.95,49.538,36.95z" />
                    <path fill="{{$base_color}}" d="M56.506,47.854c0,0.5,0.405,0.905,0.905,0.905h27.551c0.5,0,0.905-0.405,0.905-0.905 c0-0.501-0.405-0.906-0.905-0.906H57.411C56.911,46.947,56.506,47.353,56.506,47.854z" />
                    <path fill="{{$base_color}}" d="M49.538,60.566h35.424c0.5,0,0.905-0.405,0.905-0.905c0-0.501-0.405-0.905-0.905-0.905H49.538 c-0.5,0-0.905,0.404-0.905,0.905C48.633,60.161,49.038,60.566,49.538,60.566z" />
                    <path fill="{{$base_color}}" d="M49.538,72.373h35.424c0.5,0,0.905-0.405,0.905-0.905s-0.405-0.905-0.905-0.905H49.538 c-0.5,0-0.905,0.405-0.905,0.905S49.038,72.373,49.538,72.373z" />
                </g>
            </svg>
        </div>

        <div class="px-3 body-2">
            <p>Hi {{ $pdfData['your_broker']['Client Name'] }},</p>
            <P>Thank you for this opportunity to help you achieve your goals - I'm excited to go on this journey with
                you!</P>

            <P><strong class="body-2-title">What you can expect from me</strong>. I'm your personal negotiator with over
                20 lenders. My focus is on finding and presenting you with options that meet your current needs, keeping
                the process simple, and importantly, helping you reach your financial goals.</P>

            <p><strong class="body-2-title">Your personalised {{ $pdfData['broker']['document_name'] }}</strong>
                features a range of competitive options for your new loan (based on your current financial situation).
                It outlines:</p>

            <ul>
                <li>what we have discussed; the information provided by you on your requirements, objectives and goals
                </li>
                <li>what I recommend; and why I believe these recommendations are in your best interests</li>
                <li>what it will cost you; we are transparent so any fees, commissions, interest or charges relating to
                    the products and services are laid out for you to see</li>
            </ul>

            <p><strong class="body-2-title">What's next?</strong> Please check all your information in this
                {{ $pdfData['broker']['document_name'] }} is correct. Take some time to review your options, and
                understand what it means to proceed.
            </p>

            <p>Once you are ready, I will make it happen.</p>
            <p>I'm just a phone call or email away for any questions you may have.</p>
            <br>
            <div>{{ $pdfData['your_broker']['Broker Name'] }}</div>
            <div>{{ $pdfData['your_broker']['Broker Mobile'] }}</div>
        </div>

    </div>

    <!-- Page 3 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Let's review</div>
            <div class="title text-blue"><strong>Your goals</strong></div>
        </header>

        <div class="mb-5">
            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="100px" height="100px" viewBox="0 0 140 140" enable-background="new 0 0 140 140" xml:space="preserve">
                <g>
                    <path fill="{{$base_color}}" d="M72.188,79.581c3.16,0,5.732,2.57,5.732,5.73c0,0.466,0.375,0.842,0.84,0.842s0.842-0.376,0.842-0.842 c0-3.803-2.879-6.942-6.572-7.362v-3.594c0-0.464-0.377-0.84-0.842-0.84c-0.463,0-0.841,0.376-0.841,0.84v3.595 c-3.692,0.419-6.571,3.559-6.571,7.361c0,4.088,3.325,7.414,7.412,7.414c3.16,0,5.732,2.57,5.732,5.729s-2.572,5.73-5.732,5.73 c-3.158,0-5.73-2.571-5.73-5.73c0-0.464-0.376-0.841-0.841-0.841c-0.465,0-0.841,0.377-0.841,0.841 c0,3.804,2.879,6.942,6.571,7.362v3.59c0,0.465,0.378,0.842,0.841,0.842c0.465,0,0.842-0.377,0.842-0.842v-3.59 c3.693-0.42,6.572-3.559,6.572-7.362c0-4.088-3.324-7.412-7.414-7.412c-3.158,0-5.73-2.571-5.73-5.731S69.029,79.581,72.188,79.581 z" />
                    <path fill="{{$base_color}}" d="M82.68,62.727c-0.145-0.107-0.32-0.164-0.498-0.164H57.816c-0.18,0-0.355,0.057-0.5,0.164 c-10.332,7.625-21.017,22.251-21.017,33.537C36.299,113.51,46.692,121.2,70,121.2c23.307,0,33.701-7.69,33.701-24.937 C103.701,84.977,93.014,70.349,82.68,62.727z M70,119.519c-22.443,0-32.02-6.955-32.02-23.255 c0-10.673,10.188-24.601,20.112-32.018h23.812c9.926,7.417,20.115,21.343,20.115,32.018C102.02,112.563,92.443,119.519,70,119.519z " />
                    <path fill="{{$base_color}}" d="M54.665,53.8c-0.465,0-0.842,0.376-0.842,0.841c0,0.465,0.376,0.841,0.842,0.841h30.667 c0.465,0,0.842-0.376,0.842-0.841c0-0.465-0.377-0.841-0.842-0.841H54.665z" />
                    <path fill="{{$base_color}}" d="M58.204,45.879c0,0.465,0.376,0.841,0.841,0.841h21.908c0.463,0,0.84-0.376,0.84-0.841 c0-8.405,8.535-21.312,8.621-21.44c0.207-0.31,0.184-0.719-0.053-1.005c-0.24-0.286-0.641-0.382-0.979-0.235l-14.541,6.232 l-4.063-10.152c-0.253-0.639-1.308-0.639-1.562,0l-4.063,10.152l-14.54-6.232c-0.343-0.147-0.742-0.051-0.979,0.235 c-0.236,0.286-0.26,0.696-0.054,1.005C49.667,24.567,58.204,37.474,58.204,45.879z M65.285,31.317 c0.21,0.089,0.443,0.09,0.654,0.004c0.208-0.087,0.374-0.254,0.458-0.465l3.602-9.001l3.601,9.001 c0.084,0.211,0.25,0.378,0.459,0.465c0.21,0.086,0.443,0.084,0.653-0.004l12.86-5.512c-2.422,4.036-7.063,12.563-7.436,19.233 H59.861c-0.374-6.67-5.014-15.197-7.438-19.233L65.285,31.317z" />
                </g>
            </svg>
        </div>

        <div class="px-4 body-2">

            @foreach($pdfData['your_goals'] as $key => $value)
            <div class="text-blue body-3">{{$key}}</div>
            <p>{{ $value }}</p>
            <br>
            @endforeach

        </div>

    </div>

    <!-- Page 4 -->
    <div class="document light-blue">

        <header class="mt-9 mb-5 text-center">
            <div class="subtitle-1 text-light-blue">Solution summary</div>
            <div class="subtitle-2 text-blue"><strong>Our Recommendation</strong></div>
        </header>

        <div class="mb-4 text-center">
            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="160px" height="160px" viewBox="0 0 140 140" enable-background="new 0 0 140 140" xml:space="preserve">
                <path fill="{{$base_color}}" d="M121.189,61.463c0-4.194-3.413-7.607-7.607-7.607H79.634c1.027-4.076,4.114-16.938,4.114-24.464
            c0-7.838-4.385-11.347-8.73-11.347c-3.696,0-6.484,2.569-6.484,5.977c0,20.177-16.884,34.238-32.037,34.238H23.283
            c-0.552,0-1,0.448-1,1v39.646c0,0.553,0.448,1,1,1c20.437,0,27.468,3.019,33.118,5.445c4.202,1.804,7.832,3.362,15.336,3.362h28.631
            c4.194,0,7.607-3.412,7.607-7.606c0-2.233-0.968-4.246-2.506-5.639c3.868-0.354,6.909-3.616,6.909-7.576
            c0-2.233-0.968-4.246-2.506-5.639c3.87-0.352,6.912-3.615,6.912-7.575c0-2.234-0.968-4.247-2.506-5.64
            C118.147,68.686,121.189,65.423,121.189,61.463z M113.582,67.07h-4.404c-0.553,0-1,0.448-1,1s0.447,1,1,1
            c3.092,0,5.606,2.516,5.606,5.608c0,3.092-2.515,5.606-5.606,5.606h-4.406c-0.553,0-1,0.447-1,1s0.447,1,1,1
            c3.092,0,5.606,2.516,5.606,5.607s-2.515,5.607-5.606,5.607h-4.404c-0.553,0-1,0.447-1,1s0.447,1,1,1
            c3.092,0,5.607,2.516,5.607,5.607s-2.516,5.606-5.607,5.606H71.736c-7.093,0-10.547-1.483-14.547-3.2
            c-5.724-2.458-12.826-5.507-32.907-5.605V60.26h12.214c16.099,0,34.036-14.882,34.036-36.238c0-2.611,2.257-3.977,4.484-3.977
            c3.351,0,6.73,2.89,6.73,9.347c0,8.578-4.327,25.043-4.371,25.208c-0.079,0.3-0.015,0.62,0.175,0.866
            c0.189,0.246,0.481,0.39,0.792,0.39h35.238c3.092,0,5.607,2.515,5.607,5.607S116.674,67.07,113.582,67.07z" />
            </svg>
        </div>

    </div>

    <!-- Page 5 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Solution summary</div>
            <div class="title text-blue"><strong>Selected product & recommendation rationale</strong></div>
        </header>


        <?php

        $body = [];

        foreach ($pdfData['selected_product'] as $key => $value) {
            $body[$key] = $value;
        };

        $summary = [
            "body" => $body
        ];

        $lender_class = isset($pdfData['selected_product']['Lender Class']) ? $pdfData['selected_product']['Lender Class'] : false;

        ?>

        @if($lender_class)
        <div class="mb-2">
            <div class="lender-section title text-white text-left">
                <div class="lender-logo {{$lender_class}}"></div>
            </div>
        </div>
        @endif

        <table class="tbl-fancy">
            <tr>
                <td class="px-1 light-gray">
                    <div class="inner">
                        <table class="tbl-basic">
                            <tr>
                                <td class="text-gray"> Lender </td>
                                <td>{{ $pdfData['selected_product']['Lender Name'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-gray"> Finance Term </td>
                                <td>{{ $pdfData['selected_product']['Loan Term'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-gray"> Estimated Interest Rate </td>
                                <td>{{ $pdfData['selected_product']['Estimated Interest Rate'] }}%</td>
                            </tr>
                            <tr>
                                <td class="text-gray">Required Amount </td>
                                <td>{{ $pdfData['selected_product']['Required Loan Amount'] }}</td>
                            </tr>
                            <!-- <tr>
                                <td class="text-gray"> Total Loan Amount </td>
                                <td>{{ $pdfData['selected_product']['Total Loan Amount'] }}</td>
                            </tr> -->
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="px-1">
                    <div class="inner">
                        <table class="tbl-basic-2">
                            <tr>
                                <td class="text-blue"> Estimated Repayment </td>
                                <td>{{ $pdfData['selected_product']['Estimated Repayment'] }} per month</td>
                            </tr>
                            <!-- <tr>
                                <td class="text-blue">Total Cost Range</td>
                                <td><strong>{{ $pdfData['selected_product']['Total Cost Range From'] }} - {{ $pdfData['selected_product']['Total Cost Range To'] }}</strong></td>
                            </tr> -->
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="px-1 text-gray">
                        <p><small>In some circumstances the final rate/repayment may be lower or higher than disclosed
                                here. However, you will be fully informed. Please ensure you read the loan
                                contract.</small></p>
                        <p><small>The above details are correct at the time we have lodged your application with the
                                lender. The final terms, conditions, and fees may differ from the information in this
                                document. Before you accept your loan offer, you should check the offer carefully to
                                ensure that the terms of the loan meet your requirements. If the lender changes we will
                                issue a new {{ $pdfData['broker']['document_name'] }} credit proposal document.</small>
                        </p>
                    </div>
                </td>
            </tr>
        </table>

        <div class="body-1">

            <p class="text-blue mb-0">In making my recommendation I have considered:</p>
            <ul>
                <li>Your needs and objectives, as stated on page 3</li>
                <li>Your personal circumstances and financial situation, as stated in the Appendix.</li>
                <li>Costs, including fees and interest charges</li>
                <li>Reasonably foreseeable changes to your circumstances, as documented on page 18</li>
                <li>The extensive lender panel I have access to</li>
                <li>My experience and ability to make an informed recommendation based on your individual circumstances
                </li>
            </ul>

            <p>Taking into account these considerations, I believe the recommended solution is in your best interest.
            </p>

        </div>

        <div class="body-1">

            <p class="text-blue mb-0">Design and Distribution Obligations</p>

            <p class="text-gray">Design and distribution obligations are intended to help consumers obtain financial
                products that are appropriate for them. Each product must have a Target Market Determination (TMD) which
                specifies the product issuer’s distribution conditions including who the target market of the product
                is. For more information, or to see the TMD for the recommended product, please ask your broker.</p>

        </div>

    </div>

    <!-- Page 6 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Solution summary</div>
            <div class="title text-blue"><strong>Selected product & recommendation rationale</strong></div>
        </header>

        <?php

        $hasAlternative = count($pdfData['alternative']) > 0;

        ?>

        <div class="body-1">

            <p class="text-blue mb-2">The summary rationale for my recommendation</p>

            @foreach($pdfData['rationale_recommendation'] as $key => $value)
            <div class="text-gray mb-0">{{ $key }}</div>
            <p>{{ $value }}</p>
            @endforeach

        </div>

        @section('rate_info')
        <div class="text-blue mb-1 body-3">Rate Information</div>
        <div class="light-gray pa-2">
            <div><small><strong>Interest rates and repayments:</strong> Interest rates and repayments may change from
                    those disclosed in this document if the lender changes its interest rate. Before you accept your
                    loan offer, you should check the offer carefully to ensure that the terms of the loan meet your
                    requirements. The terms of the loan offer may be different from the terms set out in this document.
                    <strong>Comparison Rates:</strong> A comparison rate is a tool to help consumers identify the true
                    cost of a loan. It factors in the interest rate, loan amount, repayment term and ongoing fees and
                    charges and displays this as a single percentage rate that can be used to compare various loans from
                    different lenders. <strong>Fixed Rate Warning:</strong> Fixed rates have many advantages however if
                    you exit a fixed rate loan before the term expires, you may need to pay a "Break Cost" which is
                    determined by your lender at the time. You should fix your loan term with your personal objectives
                    in mind. (eg: if you intend to sell your asset in 2 years then you would likely not request a 5 year
                    fixed rate term).</small></div>
        </div>
        @stop

        @if(!$hasAlternative)
        @yield('rate_info')
        @endif

    </div>

    <!-- Page 6 -->
    @if($hasAlternative)
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Solution summary</div>
            <div class="title text-blue"><strong>Selected product & recommendation rationale</strong></div>
        </header>

        <div class="text-blue mb-1 body-3">Alternative recommendation</div>
        <table class="tbl-fancy">
            <tr>
                <td class="px-1 light-gray">
                    <div class="inner">
                        <table class="tbl-basic">
                            <tr>
                                <td class="text-gray"> Lender </td>
                                <td>{{ $pdfData['alternative']['Lender Name'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-gray"> Finance Term </td>
                                <td>{{ $pdfData['alternative']['Loan Term'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-gray"> Estimated Interest Rate </td>
                                <td>{{ $pdfData['alternative']['Estimated Interest Rate'] }}%</td>
                            </tr>
                            <tr>
                                <td class="text-gray">Required Amount </td>
                                <td>{{ $pdfData['alternative']['Required Loan Amount'] }}</td>
                            </tr>
                            <!-- <tr>
                                <td class="text-gray"> Total Loan Amount </td>
                                <td>{{ $pdfData['alternative']['Total Loan Amount'] }}</td>
                            </tr> -->
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="px-1">
                    <div class="inner">
                        <table class="tbl-basic-2">
                            <tr>
                                <td class="text-blue"> Estimated Repayment </td>
                                <td>{{ $pdfData['alternative']['Estimated Repayment'] }} per month</td>
                            </tr>
                            <!-- <tr>
                                <td class="text-blue">Total Cost Range</td>
                                <td><strong>{{ $pdfData['alternative']['Total Cost Range From'] }} - {{ $pdfData['alternative']['Total Cost Range To'] }}</strong></td>
                            </tr> -->
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="px-1 text-gray">
                        <p><small>I believe the solution I have recommended is more in your best interest than the
                                alternative option, however you may elect to accept this, or any other,
                                alternative.</small></p>
                    </div>
                </td>
            </tr>
        </table>

        <div class="body-1">

            <p class="text-blue mb-2">Why I think this option is not in your best interest</p>
            <p>{{ $pdfData['alternative']['Alternative Summary'] }}</p>

        </div>


        @yield('rate_info')

    </div>
    @endif

    <!-- Page 7 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Solution summary</div>
            <div class="title text-blue"><strong>Your loan preferences</strong></div>
        </header>

        <div class="body-2 mb-2">
            <p class="text-blue">Your preferences have driven our recommendation.</p>
            <p>The overall solution and product recommendations have been driven by your preference. These factors have
                helped me narrow down options available. I understand why these preferences are important to you and
                considered any special requirements in my recommendations. It's important you understand the potential
                impact of your particular preferences and product features, so I've included important information
                related to your loan preferences. If you have any questions about this don't hesitate to ask. </p>
        </div>

        <table class="tbl-fancy">
            <tr>
                <td colspan="2" class="box light-gray">
                    <div class="inner">
                        <h5>Lender Preference</h5>
                        <table class="tbl-basic">
                            <tr>
                                <td>
                                    <div class="text-gray"> Lender </div>
                                    <div>{{$pdfData['loan_preferences']['Lender Preference']}}</div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="text-gray">Why this lender?</span>
                                    <div>{{$pdfData['loan_preferences']['Why this Lender?']}}</div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="box light-gray left">
                    <div class="inner">
                        <h5>Repayment Preferences</h5>
                        <table class="tbl-basic">
                            @if($pdfData['loan_product'] != 'Personal Loan')
                            <tr>
                                <td>
                                    <div class="text-gray"> Budgeted Payment Amount </div>
                                    <div>{{$pdfData['loan_preferences']['Budgeted Payment Amount']}}</div>
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td>
                                    <div class="text-gray"> Repayment Frequency </div>
                                    <div>{{$pdfData['loan_preferences']['Repayment Frequency']}}</div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="text-gray"> Preferred Loan Term </div>
                                    <div>{{$pdfData['loan_preferences']['Preferred Loan Term']}}</div>
                                </td>
                            </tr>
                            @if($pdfData['loan_product'] != 'Personal Loan')
                            <tr>
                                <td>
                                    <div class="text-gray"> Balloon Amount </div>
                                    <div>{{$pdfData['loan_preferences']['Balloon Amount']}}</div>
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td>
                                    <div class="text-gray"> Additional Payments </div>
                                    <div>{{$pdfData['loan_preferences']['Additional Payments']}}</div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td class="box light-gray right">
                    <div class="inner">
                        <h5>Other Requirements</h5>
                        <table class="tbl-basic">
                            <tr>
                                <td>
                                    @if($pdfData['loan_product'] == 'Personal Loan')
                                    <div class="text-gray"> When do you need the money </div>
                                    @else
                                    <div class="text-gray"> When do you need the money/vehicle </div>
                                    @endif
                                    <div>{{ $pdfData['loan_preferences']['When do you need the money/vehicle'] }}</div>
                                </td>
                            </tr>
                            @if($pdfData['loan_product'] != 'Personal Loan')
                            <tr>
                                <td>
                                    <div class="text-gray"> Private sale or dealership sale </div>
                                    <div>{{ $pdfData['loan_preferences']["Private sale/dealership sale"] }}</div>
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="box light-gray">
                    <div class="inner">
                        <h5>Your Priorities</h5>
                        <table class="tbl-basic">
                            <tr>
                                <td>
                                    <div class="text-gray"> Please rate your priorities based on the categories below.
                                    </div>
                                    <div>
                                        <?php
                                        // dd($pdfData['loan_preferences']['Rate your priorities']);
                                        $priorities = '';

                                        if ($pdfData['loan_preferences']['Rate your priorities']) {
                                            $processString = str_replace(['[', ']'], '', $pdfData['loan_preferences']['Rate your priorities']);
                                            $processString = str_replace([','], ', ', $processString);
                                            $priorities = $processString;
                                        }

                                        ?>
                                        {{ $priorities }}
                                    </div>
                                </td>
                            </tr>
                        </table>
                        <hr class="tbl-line mb-2">
                        <div>
                            <span class="h5">Other Priorities</span>
                        </div>
                        <table class="tbl-basic">
                            <tr>
                                <td>
                                    <div class="text-gray">Do you have other priorities for us to consider?</div>
                                    <div>{{$pdfData['loan_preferences']['Other priorities']}}</div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

    </div>

    <!-- Page 8 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Solution summary</div>
            <div class="title text-blue"><strong>Full transparency on fees & commissions</strong></div>
        </header>

        <div class="mb-4">
            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="100px" height="100px" viewBox="0 0 140 140" enable-background="new 0 0 140 140" xml:space="preserve">
                <g>
                    <path fill="{{$base_color}}" d="M70,27.472c-25.843,0-46.868,16.896-46.868,37.662c0,10.025,4.814,19.414,13.574,26.51l-10.031,19.622 c-0.168,0.328-0.11,0.728,0.146,0.995c0.168,0.175,0.396,0.268,0.627,0.268c0.122,0,0.245-0.025,0.36-0.078l26.141-11.924 c5.131,1.503,10.529,2.265,16.052,2.265c25.843,0,46.868-16.894,46.868-37.658C116.868,44.368,95.843,27.472,70,27.472z M70,101.056c-5.467,0-10.805-0.768-15.867-2.283c-0.203-0.063-0.419-0.048-0.608,0.04l-24.17,11.023l9.219-18.034 c0.187-0.37,0.089-0.823-0.238-1.078c-8.685-6.81-13.468-15.898-13.468-25.59c0-19.81,20.246-35.926,45.132-35.926 s45.132,16.116,45.132,35.926C115.132,84.941,94.887,101.056,70,101.056z" />
                    <path fill="{{$base_color}}" d="M79.548,79.548h-6.076V56.113c0-0.479-0.388-0.868-0.868-0.868h-8.679c-0.479,0-0.868,0.389-0.868,0.868 c0,0.48,0.389,0.868,0.868,0.868h7.812v22.567h-7.812c-0.479,0-0.868,0.388-0.868,0.867s0.389,0.868,0.868,0.868h15.624 c0.479,0,0.867-0.389,0.867-0.868S80.026,79.548,79.548,79.548z" />
                    <path fill="{{$base_color}}" d="M70.868,46.566c1.437,0,2.604-1.168,2.604-2.604c0-1.436-1.167-2.604-2.604-2.604s-2.604,1.168-2.604,2.604 C68.264,45.398,69.432,46.566,70.868,46.566z M70.868,43.094c0.478,0,0.868,0.39,0.868,0.868c0,0.479-0.391,0.868-0.868,0.868 C70.39,44.83,70,44.44,70,43.962C70,43.484,70.39,43.094,70.868,43.094z" />
                </g>
            </svg>

        </div>

        <div class="body-1 px-3">

            <p class="text-blue mb-0">An overview of the service a mortgage broker provides</p>

            <p>The service a mortgage broker provides is called Credit Assistance. At the point of issuing you this
                {{ $pdfData['broker']['document_name'] }}, I've undertaken extensive research, talked to you to
                understand your needs and objectives and collected information on your current financial circumstances.
                This has given me the information I need to make a recommendation that is aligned to your best
                interests.
            </p>
            <p>I have many legislative obligations I must adhere to that ensure your needs and requirements are at the
                centre of my work. These laws, including but not limited to the <i>National Consumer Credit Protection
                    Act 2009 (Responsible Lending), The Privacy Act 1988, Anti-Money Laundering and Counter Terrorism
                    Financing Act 2006 (AML/CTF)</i>, are designed for your protection.</p>

            <p class="text-blue mb-0">How brokers get paid for the work they do</p>
            <p>Generally as your mortgage broker, I'll be paid by the lender (with no additional cost to you) in the
                following ways:</p>

            <p class="text-gray mb-0">Origination Fee</p>
            <p>As disclosed in the Credit Guide and Quote document signed by you, I charge a fee for providing credit
                assistance. This fee is commonly referred to as an Origination Fee. This fee is only payable once per
                loan I provide assistance with. It is not payable if your application for finance is declined, or if you
                choose not to accept an approval. This fee is usually included in the financed amount of your loan and
                payable over the life of the loan. If financed, the fee will be disclosed in the disbursements section
                of the loan contract. The fee payable based on the lender and product selected is <span class="nowrap">{{ $pdfData['full_transparency_p1']['Origination Fee'] }}</span></p>

            <p class="text-gray mb-0">Brokerage Commission</p>

            <p> {{ $pdfData['full_transparency_p1']['Business Name'] }} and/or its employees, or Directors, or its
                related entities, may receive commissions from a
                credit provider where it has provided credit assistance to the applicant. These commissions are not fees
                payable by you. This commission may at times be passed on in full, or in part, to our related entities.
            </p>

            <p>In certain cases, some lenders may also provide additional incentives to
                {{ $pdfData['full_transparency_p1']['Business Name'] }}. These incentives may be in the form of volume
                bonuses, conferences, training and marketing allowances, or other forms of incentives. The possible
                incentives are not ascertainable at this time.
            </p>

            <p>For more information relating to how the commission is calculated, including a reasonable estimate of
                commission payable, please see the information in the Brokerage Commission section of page 10.</p>

        </div>

    </div>

    <!-- Page 9 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Solution summary</div>
            <div class="title text-blue"><strong>Full transparency on fees & commissions</strong></div>
        </header>

        <div class="mb-4">
            <!-- Spacer -->
        </div>

        <div class="body-1 px-3">

            @if($pdfData['loan_product'] != 'Personal Loan')
            <p class="text-blue mb-0">What is a balloon?</p>
            <p>A balloon payment is a lump sum payment to the lender at the end of a loan term after all regular monthly
                repayments have been made. This allows you to repay only part of the principal of your loan over its
                term, reducing your monthly repayments in exchange for owing the lender a lump sum at the end of the
                loan term. Please be aware that balloon payments will accrue interest for the life of the loan until
                they are paid in full.</p>
            @endif

            <p class="text-blue mb-0">What is a break fee?</p>
            <p>A break fee is a lender charge that may occur when a fixed-rate loan is paid out early, or where
                additional payments have been made onto the loan outside of the contract amounts. In some circumstances,
                they may be quite high. Generally speaking, a break fee is payable when the financier's cost of funds
                has come down since the inception of the loan. Break fees are different from early termination fees and
                discharge fees.</p>

            <p class="text-blue mb-0">How are break fees calculated?</p>
            <p>The reason there is a cost associated with breaking your fixed rate is that the lender will make a
                financial loss. Lenders calculate break costs is by calculating the difference between the wholesale
                interest rate at the establishment of the loan and at the time of breaking, along with accounting for
                how much time remains on the fixed term. If the wholesale interest rate has not decreased, you may avoid
                paying break costs.</p>
            <p>Break costs are calculated on these primary factors:</p>

            <ul>
                <li>How much time was left remaining in the fixed term.</li>
                <li>The difference in the lender's cost of funds at the time of breaking in comparison to when the loan
                    initially settled.</li>
            </ul>

            <p class="text-blue mb-0">What is an early termination fee?</p>
            <p>Some lenders will make you pay a penalty or early termination fee if you pay off your loan ahead of
                schedule. This would be in addition to any applicable Break Fee. This is to compensate them for the
                interest payments they don't get to collect. Details of the early termination fee will be disclosed on
                your loan contract in most circumstances. The amount is usually a combination of a small set amount plus
                an amount that is prorated over the life of the loan.</p>

            <p class="text-blue mb-0">What is a Risk Fee?</p>

            <p>A risk fee is a fee some lenders may charge when they decide to approve an application for a customer who
                has an application profile that fits into a riskier bucket. This can be caused due to many factors,
                including credit history, banking conduct, and previous loan repayment history.</p>
        </div>

    </div>

    <!-- Page 10 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Solution summary</div>
            <div class="title text-blue"><strong>Full transparency on fees & commissions</strong></div>
        </header>

        <div class="mb-3">
            <!-- Spacer -->
        </div>

        <table class="tbl-fancy">
            <tr>
                <td class="box light-gray">
                    <div class="inner body-4">
                        <h6 class="text-gray">Estimated fees payable by you to the financier</h6>
                        <table class="tbl-basic">
                            <tr>
                                <td>
                                    Setup and Risk Fees
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['Setup and Risk Fees'] }}
                                </td>
                            </tr>
                            @if($pdfData['loan_product'] != 'Personal Loan')
                            <tr>
                                <td>
                                    PPSR Fee
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['PPSR Fee'] }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Other Bank Fees
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['Other Bank Fees'] }}
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td>
                                    <strong class="title-2">Total Bank Fees</strong>
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['Total Bank Fees'] }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong class="title-2">Credit Available After All Fees</strong>
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['Credit available after all fees'] }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong class="title-2">Monthly Account Keeping Fee</strong>
                                    <div>Included in the loan repayments</div>
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['Monthly AKF'] }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <strong>Disclaimer:</strong><small style="font-size:9px;">We are required to
                                        disclose the above fees to you. These figures are estimates based on the lender
                                        and product selected. There may be other fees payable to the financer and/or
                                        other parties. Some or all of these fees may be financed into the loan or you
                                        elect to pay some or all of these fees upfront. The exact fees and charges
                                        applicable to your loan will be disclosed on the loan contractor for you to
                                        consider before accepting.</small>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="box light-gray">
                    <div class="inner">
                        <h6 class="text-gray">Payments to your mortgage broker {{ $pdfData['full_transparency_p2']['Origination Fee Financed'] ? '(payable by you, disbursed from the loan
                            proceeds)' : '(payable by you)'}}</h6>
                        <table class="tbl-basic">
                            <tr>
                                <td>
                                    Origination Fee
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['Origination Fee'] }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="box light-gray">
                    <div class="inner">
                        <table class="tbl-basic">
                            <tr>
                                <td>
                                    <strong class="title-2">Brokerage Commission Estimate</strong>
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['Brokerage Commission Estimate'] }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" class="body-4">
                                    <small>This estimated range of brokerage commission is based on the information we
                                        currently have.</small>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="box light-gray">
                    <div class="inner body-4">
                        <h6 class="text-gray">Referral Fees</h6>
                        <table class="tbl-basic">
                            <tr>
                                <td colspan="2">
                                    Your business was referred to us by one of our referral partners. As per the
                                    agreement between us and our partner, we will pay them a referral fee. In some
                                    occassions, the master agreement may be with the aggregator or dealer group which
                                    the referring partner belongs to. If that is the case, the referral fee will be paid
                                    to the aggregator or dealer group first for them to pass on. Below are the details
                                    of the partner who is entitled to the referral fee and an estimate of the fee. This
                                    fee is not payable by you.
                                </td>
                            </tr>
                        </table>
                        <table class="tbl-basic">
                            <tr>
                                <td>
                                    Referral Partner
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['Partner Name'] }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Fee Estimate
                                </td>
                                <td>
                                    {{ $pdfData['full_transparency_p2']['Referral Fee Estimate'] }}
                                </td>
                            </tr>
                        </table>
                        <table class="tbl-basic">
                            <tr>
                                <td class="pa-0 py-0">
                                    <small>Where the estimate is a percentage, that percentage will be in relation to
                                        all commission and fees we have or will receive in return for the assisstance
                                        provided. For example, if the fee estimate is 100% and the total commission and
                                        fees we received were $3,000, then the referral fee would equate to
                                        $3,000.</small>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="box light-gray">
                    <div class="inner">
                        <h6 class="text-gray">Additional fees charged by your Mortgage Broker</h6>
                        <table class="tbl-basic">
                            <tr>
                                <td colspan="2" class="body-4">
                                    <small>In rare circumstances, your mortgage broker may discuss an additional fee.
                                        This would be for more complex arrangements requiring additional work or where
                                        the nature of the recommendation is that there will be no loan or only a small
                                        loan at the end of the work, meaning that your broker will receive little or no
                                        commission.</small>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
        <div class="px-1 pb-1 body-4">
            <small><strong>Note:</strong> All numbers quoted above includes GST which will be added in any actual
                calculation.</small>
        </div>

    </div>

    <!-- Page 11 -->
    <div class="document light-blue">

        <header class="mt-9 mb-5 text-center">
            <div class="subtitle-1 text-light-blue">Let's review</div>
            <div class="subtitle-2 text-blue"><strong>How we calculated how much you need to borrow</strong></div>
        </header>

        <div class="mb-4 text-center">
            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="160px" height="160px" viewBox="0 0 140 140" enable-background="new 0 0 140 140" xml:space="preserve">
                <g>
                    <path fill="{{$base_color}}" d="M94.375,23.937h-54.25c-2.688,0-4.875,2.188-4.875,4.875v81.375c0,2.688,2.187,4.877,4.875,4.877h54.25 c2.688,0,4.875-2.188,4.875-4.877V28.812C99.25,26.124,97.063,23.937,94.375,23.937z M97.25,110.188 c0,1.586-1.29,2.877-2.875,2.877h-54.25c-1.585,0-2.875-1.291-2.875-2.877V28.812c0-1.585,1.29-2.875,2.875-2.875h54.25 c1.585,0,2.875,1.29,2.875,2.875V110.188z" />
                    <path fill="{{$base_color}}" d="M90.501,31.688h-46.5c-0.553,0-1,0.447-1,1v19.374c0,0.553,0.447,1,1,1h46.5c0.554,0,1-0.447,1-1V32.688 C91.501,32.135,91.055,31.688,90.501,31.688z M89.501,51.062h-44.5V33.688h44.5V51.062z" />
                    <path fill="{{$base_color}}" d="M82.752,45.313c0.553,0,1-0.448,1-1v-3.876c0-0.552-0.447-1-1-1s-1,0.448-1,1v3.876 C81.752,44.864,82.199,45.313,82.752,45.313z" />
                    <path fill="{{$base_color}}" d="M51.749,66.562h-3.875c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1h3.875c0.553,0,1-0.447,1-1 C52.749,67.01,52.302,66.562,51.749,66.562z" />
                    <path fill="{{$base_color}}" d="M63.374,66.562H59.5c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1h3.874c0.553,0,1-0.447,1-1 C64.374,67.01,63.927,66.562,63.374,66.562z" />
                    <path fill="{{$base_color}}" d="M71.125,68.562H75c0.553,0,1-0.447,1-1c0-0.552-0.447-1-1-1h-3.875c-0.553,0-1,0.448-1,1 S70.572,68.562,71.125,68.562z" />
                    <path fill="{{$base_color}}" d="M86.625,66.562h-3.873c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1h3.873c0.553,0,1-0.447,1-1 C87.625,67.01,87.178,66.562,86.625,66.562z" />
                    <path fill="{{$base_color}}" d="M51.749,78.188h-3.875c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.875c0.553,0,1-0.446,1-1 C52.749,78.636,52.302,78.188,51.749,78.188z" />
                    <path fill="{{$base_color}}" d="M63.374,78.188H59.5c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.874c0.553,0,1-0.446,1-1 C64.374,78.636,63.927,78.188,63.374,78.188z" />
                    <path fill="{{$base_color}}" d="M71.125,80.188H75c0.553,0,1-0.446,1-1c0-0.552-0.447-1-1-1h-3.875c-0.553,0-1,0.448-1,1 C70.125,79.74,70.572,80.188,71.125,80.188z" />
                    <path fill="{{$base_color}}" d="M86.625,78.188h-3.873c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.873c0.553,0,1-0.446,1-1 C87.625,78.636,87.178,78.188,86.625,78.188z" />
                    <path fill="{{$base_color}}" d="M51.749,89.813h-3.875c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.875c0.553,0,1-0.446,1-1 C52.749,90.261,52.302,89.813,51.749,89.813z" />
                    <path fill="{{$base_color}}" d="M63.374,89.813H59.5c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.874c0.553,0,1-0.446,1-1 C64.374,90.261,63.927,89.813,63.374,89.813z" />
                    <path fill="{{$base_color}}" d="M71.125,91.813H75c0.553,0,1-0.446,1-1c0-0.552-0.447-1-1-1h-3.875c-0.553,0-1,0.448-1,1 C70.125,91.365,70.572,91.813,71.125,91.813z" />
                    <path fill="{{$base_color}}" d="M86.625,89.813h-3.873c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.873c0.553,0,1-0.446,1-1 C87.625,90.261,87.178,89.813,86.625,89.813z" />
                    <path fill="{{$base_color}}" d="M51.749,101.438h-3.875c-0.553,0-1,0.447-1,1s0.447,1,1,1h3.875c0.553,0,1-0.447,1-1 C52.749,101.886,52.302,101.438,51.749,101.438z" />
                    <path fill="{{$base_color}}" d="M63.374,101.438H59.5c-0.553,0-1,0.447-1,1s0.447,1,1,1h3.874c0.553,0,1-0.447,1-1 C64.374,101.886,63.927,101.438,63.374,101.438z" />
                    <path fill="{{$base_color}}" d="M86.625,101.438h-15.5c-0.553,0-1,0.447-1,1s0.447,1,1,1h15.5c0.553,0,1-0.447,1-1 C87.625,101.886,87.178,101.438,86.625,101.438z" />
                </g>
            </svg>
        </div>

    </div>

    <!-- Page 12 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Let’s review</div>
            <div class="title text-blue"><strong>How we calculated how much you need to borrow</strong></div>
        </header>

        <div class="mb-4">
            <!-- Spacer -->
        </div>
        @if($pdfData['loan_product'] != 'Personal Loan')
        <table width="100%">
            <tr>
                <td class="text-blue">
                    <div class="pr-3">
                        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="80px" height="80px" viewBox="0 0 140 140" enable-background="new 0 0 140 140" xml:space="preserve">
                            <g>
                                <path fill="{{$base_color}}" d="M94.375,23.937h-54.25c-2.688,0-4.875,2.188-4.875,4.875v81.375c0,2.688,2.187,4.877,4.875,4.877h54.25 c2.688,0,4.875-2.188,4.875-4.877V28.812C99.25,26.124,97.063,23.937,94.375,23.937z M97.25,110.188 c0,1.586-1.29,2.877-2.875,2.877h-54.25c-1.585,0-2.875-1.291-2.875-2.877V28.812c0-1.585,1.29-2.875,2.875-2.875h54.25 c1.585,0,2.875,1.29,2.875,2.875V110.188z" />
                                <path fill="{{$base_color}}" d="M90.501,31.688h-46.5c-0.553,0-1,0.447-1,1v19.374c0,0.553,0.447,1,1,1h46.5c0.554,0,1-0.447,1-1V32.688 C91.501,32.135,91.055,31.688,90.501,31.688z M89.501,51.062h-44.5V33.688h44.5V51.062z" />
                                <path fill="{{$base_color}}" d="M82.752,45.313c0.553,0,1-0.448,1-1v-3.876c0-0.552-0.447-1-1-1s-1,0.448-1,1v3.876 C81.752,44.864,82.199,45.313,82.752,45.313z" />
                                <path fill="{{$base_color}}" d="M51.749,66.562h-3.875c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1h3.875c0.553,0,1-0.447,1-1 C52.749,67.01,52.302,66.562,51.749,66.562z" />
                                <path fill="{{$base_color}}" d="M63.374,66.562H59.5c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1h3.874c0.553,0,1-0.447,1-1 C64.374,67.01,63.927,66.562,63.374,66.562z" />
                                <path fill="{{$base_color}}" d="M71.125,68.562H75c0.553,0,1-0.447,1-1c0-0.552-0.447-1-1-1h-3.875c-0.553,0-1,0.448-1,1 S70.572,68.562,71.125,68.562z" />
                                <path fill="{{$base_color}}" d="M86.625,66.562h-3.873c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1h3.873c0.553,0,1-0.447,1-1 C87.625,67.01,87.178,66.562,86.625,66.562z" />
                                <path fill="{{$base_color}}" d="M51.749,78.188h-3.875c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.875c0.553,0,1-0.446,1-1 C52.749,78.636,52.302,78.188,51.749,78.188z" />
                                <path fill="{{$base_color}}" d="M63.374,78.188H59.5c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.874c0.553,0,1-0.446,1-1 C64.374,78.636,63.927,78.188,63.374,78.188z" />
                                <path fill="{{$base_color}}" d="M71.125,80.188H75c0.553,0,1-0.446,1-1c0-0.552-0.447-1-1-1h-3.875c-0.553,0-1,0.448-1,1 C70.125,79.74,70.572,80.188,71.125,80.188z" />
                                <path fill="{{$base_color}}" d="M86.625,78.188h-3.873c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.873c0.553,0,1-0.446,1-1 C87.625,78.636,87.178,78.188,86.625,78.188z" />
                                <path fill="{{$base_color}}" d="M51.749,89.813h-3.875c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.875c0.553,0,1-0.446,1-1 C52.749,90.261,52.302,89.813,51.749,89.813z" />
                                <path fill="{{$base_color}}" d="M63.374,89.813H59.5c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.874c0.553,0,1-0.446,1-1 C64.374,90.261,63.927,89.813,63.374,89.813z" />
                                <path fill="{{$base_color}}" d="M71.125,91.813H75c0.553,0,1-0.446,1-1c0-0.552-0.447-1-1-1h-3.875c-0.553,0-1,0.448-1,1 C70.125,91.365,70.572,91.813,71.125,91.813z" />
                                <path fill="{{$base_color}}" d="M86.625,89.813h-3.873c-0.553,0-1,0.448-1,1c0,0.554,0.447,1,1,1h3.873c0.553,0,1-0.446,1-1 C87.625,90.261,87.178,89.813,86.625,89.813z" />
                                <path fill="{{$base_color}}" d="M51.749,101.438h-3.875c-0.553,0-1,0.447-1,1s0.447,1,1,1h3.875c0.553,0,1-0.447,1-1 C52.749,101.886,52.302,101.438,51.749,101.438z" />
                                <path fill="{{$base_color}}" d="M63.374,101.438H59.5c-0.553,0-1,0.447-1,1s0.447,1,1,1h3.874c0.553,0,1-0.447,1-1 C64.374,101.886,63.927,101.438,63.374,101.438z" />
                                <path fill="{{$base_color}}" d="M86.625,101.438h-15.5c-0.553,0-1,0.447-1,1s0.447,1,1,1h15.5c0.553,0,1-0.447,1-1 C87.625,101.886,87.178,101.438,86.625,101.438z" />
                            </g>
                        </svg>
                    </div>
                </td>
                <td>
                    <div class="body-1 text-blue">Purchase & Payment Amount</div>
                    <div class="body-2 text-bold">{{$pdfData['how_we_calculated']['Purchase & Payout Amount']}}</div>
                </td>
                <td>
                    <div class="px-3 text-bolder dash">__</div>
                </td>
                <td>
                    <div class="body-1 text-blue">Deposit & Trade In Amount</div>
                    <div class="body-2 text-bold">{{$pdfData['how_we_calculated']['Deposit & Trade in Amount']}}</div>
                </td>
                <td>
                    <div class="px-3 text-bolder dash" style="line-height: 8px;">__</div>
                    <div class="px-3 text-bolder dash" style="line-height: 8px;">__</div>
                </td>
                <td>
                    <div class="body-1 text-blue">Required Loan Amount</div>
                    <div class="body-2 text-bold">{{$pdfData['how_we_calculated']['Required Loan Amount']}}</div>
                </td>
            </tr>
        </table>
        @endif
        <div class="mb-4">
            <!-- Spacer -->
        </div>

        <?php
        $summary = [
           "body" => array_merge(
                [
                    "Required loan amount" => $pdfData['how_we_calculated']['Required Loan Amount'],
                    "Bank Fees" => $pdfData['how_we_calculated']['Total Bank Fees'],
                ], 
                $pdfData['how_we_calculated']['Origination Fee Financed'] 
                    ? ["Origination Fee" => $pdfData['how_we_calculated']['Origination Fee']] 
                    : [],
                [
                    "Total amount financed" => $pdfData['how_we_calculated']['Total Amount Financed']
                ]
            ),
            
            "body2" => [
                "Preferred supplier type" => $pdfData['how_we_calculated']['Preferred Supplier Type'],
                "Have found the asset?" => $pdfData['how_we_calculated']['Have found the asset?'],
            ]
        ];
        ?>

        <table class="tbl-fancy">
            <tr>
                <td class="box light-gray">
                    <div class="inner">
                        <h5>Funds required</h5>
                        <table class="tbl-basic">
                            @foreach($summary['body'] as $key => $value)
                            <tr>
                                <td class="text-gray" style="width: 50%">
                                    {{ ucwords($key) }}
                                </td>
                                <td style="width: 40%">
                                    {{ $value }}
                                </td>
                                <td style="width: 10%"></td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </td>
            </tr>
            @if($pdfData['loan_product'] != 'Personal Loan')
            <tr>
                <td class="box light-gray">
                    <div class="inner">
                        <h5 class="mb-1">Asset to fund</h5>
                        <div class="white pa-1">
                            <table class="tbl-basic-2 white">
                                @foreach($summary['body2'] as $key => $value)
                                <tr>
                                    <td class="text-gray" style="width: 50%; padding:6px;">
                                        {{ ucwords($key) }}
                                    </td>
                                    <td style="width: 40%">
                                        {{ $value }}
                                    </td>
                                    <td style="width: 10%"></td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                </td>
            </tr>
            @endif
            <tr>
                <td class="box light-gray">
                    <div class="inner">
                        <h5>Disclaimer</h5>
                        <table class="tbl-basic">
                            <tr>
                                <td colspan="2">
                                    We have tried to be as accurate as possible in providing the above information;
                                    however no material contained within should be construed or relied upon as providing
                                    terms and conditions in relation to the funding requirements of any customer. No
                                    responsibility is taken for errors or omissions within and you should check the
                                    terms and conditions of the loan contract for full details of product features and
                                    related costs.
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Page 13 -->
    <!-- <div class="document light-blue hidden">

        <header class="mt-9 mb-5 text-center">
            <div class="subtitle-1 text-light-blue">Our research process</div>
            <div class="subtitle-2 text-blue"><strong>The options we considered</strong></div>
        </header>

        <div class="mb-4">
            <img src="{{ url('assets/pdf/balance-bg.png') }}" width="100%">
        </div>

    </div> -->

    <!-- TBD : Page 14 -->
    <!-- <div class="document hidden">
    </div> -->

    <!-- Page 15 -->
    <div class="document light-blue">

        <header class="mt-9 mb-5 text-center">
            <div class="subtitle-1 text-light-blue">Appendix</div>
            <div class="subtitle-2 text-blue"><strong>The information that informed our research</strong></div>
        </header>

        <div class="mb-4 text-center">
            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="180px" height="180px" viewBox="-2.75 -0.5 140 140" enable-background="new -2.75 -0.5 140 140" xml:space="preserve">
                <g>
                    <path fill="{{$base_color}}" d="M118.332,81.93l-10.949-10.951c-0.188-0.188-0.441-0.293-0.707-0.293s-0.52,0.105-0.707,0.293 l-32.864,32.858c-0.085,0.085-0.146,0.187-0.195,0.295c-0.012,0.024-0.022,0.047-0.031,0.072c-0.009,0.022-0.021,0.042-0.028,0.065 l-4.381,15.331c-0.1,0.35-0.002,0.726,0.255,0.982c0.19,0.19,0.445,0.293,0.707,0.293c0.092,0,0.184-0.013,0.274-0.039l15.333-4.38 c0.022-0.006,0.042-0.02,0.063-0.027c0.026-0.009,0.051-0.021,0.076-0.032c0.107-0.049,0.209-0.11,0.293-0.194l32.861-32.859 C118.723,82.953,118.723,82.32,118.332,81.93z M84.764,114.082l-9.538-9.537l22.688-22.684l9.537,9.536L84.764,114.082z M74.307,106.453l8.549,8.548l-11.969,3.419L74.307,106.453z M108.864,89.983l-9.537-9.536l7.349-7.348l9.535,9.537L108.864,89.983 z" />
                    <path fill="{{$base_color}}" d="M58.488,110.115H25.634c-4.278,0-7.759-3.481-7.759-7.762V33.266h15.521v6.761h-7.763c-0.553,0-1,0.448-1,1 v61.327c0,0.553,0.447,1,1,1H56.3c0.553,0,1-0.447,1-1c0-0.552-0.447-1-1-1H26.634V42.026h6.763v3.381c0,0.553,0.447,1,1,1H69.44 c0.553,0,1-0.447,1-1v-3.381h6.76v18.713c0,0.552,0.447,1,1,1s1-0.448,1-1V41.026c0-0.552-0.447-1-1-1h-7.76v-6.761h15.522v27.474 c0,0.552,0.447,1,1,1s1-0.448,1-1V32.266c0-0.553-0.447-1-1-1H70.44v-3.381c0-0.552-0.447-1-1-1h-7.806 c-0.404-4.391-3.483-8.761-9.718-8.761c-6.231,0-9.309,4.37-9.713,8.761h-7.808c-0.553,0-1,0.448-1,1v3.381H16.875 c-0.553,0-1,0.447-1,1v70.088c0,5.383,4.378,9.762,9.759,9.762h32.854c0.553,0,1-0.448,1-1 C59.488,110.563,59.041,110.115,58.488,110.115z M35.396,28.885h7.762c0.553,0,1-0.447,1-1c0-2.882,1.634-7.761,7.759-7.761 c6.129,0,7.764,4.879,7.764,7.761c0,0.553,0.447,1,1,1h7.76v15.522H35.396V28.885z" />
                    <path fill="{{$base_color}}" d="M60.681,57.549H38.775c-0.553,0-1,0.447-1,1c0,0.552,0.447,1,1,1h21.905c0.553,0,1-0.448,1-1 C61.681,57.996,61.233,57.549,60.681,57.549z" />
                    <path fill="{{$base_color}}" d="M60.681,66.31H38.775c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1h21.905c0.553,0,1-0.447,1-1 C61.681,66.758,61.233,66.31,60.681,66.31z" />
                    <path fill="{{$base_color}}" d="M60.681,75.071H38.775c-0.553,0-1,0.447-1,1c0,0.552,0.447,1,1,1h21.905c0.553,0,1-0.448,1-1 C61.681,75.519,61.233,75.071,60.681,75.071z" />
                    <path fill="{{$base_color}}" d="M51.917,85.832c0.553,0,1-0.447,1-1c0-0.552-0.447-1-1-1H38.775c-0.553,0-1,0.448-1,1c0,0.553,0.447,1,1,1 H51.917z" />
                </g>
            </svg>

        </div>
    </div>

    <!-- Page 16 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Appendix</div>
            <div class="title text-blue"><strong>Summary</strong></div>
        </header>

        <div class="body-2 mb-2">
            <p class="text-blue">Important information</p>
            <p>Our assessment have been based on the information which you have provided to us. You should check
                carefully that the information provided is accurate and up to date and doesn’t leave out any material
                details which may impact your ability to meet the repayment requirements in the credit contract outlined
                in the solution. This includes any foreseeable changes to your circumstances that may otherwise impact
                on your ability to meet your contractual obligations.</p>
        </div>

        <div class="mb-4">
            <!-- Spacer -->
        </div>

        <p class="text-blue body-2">The applicants</p>

        <table class="tbl-fancy">
            <tr>
                <td class="box light-blue" colspan="2">
                    <div class="inner">
                        <h5>Borrowers</h5>
                        <table class="tbl-basic">
                            @foreach($pdfData['applicants']['borrower'] as $key => $borrower)
                            <tr>
                                <td style="width:18%">
                                    {{ $borrower['firstname'] . ' ' . $borrower['lastname']  }}
                                </td>
                                <td>
                                    {{ $borrower['address'] }}
                                </td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </td>
            </tr>
        </table>
        @if(isset($pdfData['applicants']['non-borrower']))
        <table class="tbl-fancy">
            <tr>
                <td class="box light-blue" colspan="2">
                    <div class="inner">
                        <h5>Non-Borrowing Spousing</h5>
                        <table class="tbl-basic">
                            @foreach($pdfData['applicants']['non-borrower'] as $key => $non_borrower)
                            <tr>
                                <td style="width:18%">
                                    {{ $non_borrower['firstname'] . ' ' . $non_borrower['lastname']  }}
                                </td>
                                <td>
                                    {{ $non_borrower['address'] }}
                                </td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </td>
            </tr>
        </table>
        @endif
        <div class="mb-4">
            <!-- Spacer -->
        </div>

        <p class="text-blue body-2">Broker details</p>

        <table class="tbl-fancy">
            <tr>
                <td class="box left light-gray">
                    <div class="inner">
                        <h5 class="mb-1">{{$pdfData['broker']['account']['name']}}</h5>
                        <div class="pa-1">
                            <table class="tbl-basic-2">
                                <tr>
                                    <td>{{$pdfData['broker']['account']['partner_name']}}</td>
                                </tr>
                                <tr>
                                    <td>Address: {{$pdfData['broker']['account']['full_address']}}</td>
                                </tr>
                                <tr>
                                    <td>{{$pdfData['broker']['account']['credit_auth_details']}}</td>
                                </tr>

                                <tr>
                                    <td>ABN: {{$pdfData['broker']['account']['abn']}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </td>

                @if($pdfData['broker']['licensee'] != null)
                <td class="box left light-gray">
                    <div class="inner">
                        <h5 class="mb-1">{{$pdfData['broker']['licensee']['name']}}</h5>
                        <div class="pa-1">
                            <table class="tbl-basic-2">
                                <tr>
                                    <td>Address: {{$pdfData['broker']['licensee']['full_address']}}</td>
                                </tr>
                                @if($pdfData['broker']['licensee']['number'] != null)
                                <tr>
                                    <td>{{$pdfData['broker']['licensee']['number']}}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td>ABN: {{$pdfData['broker']['licensee']['abn']}}</td>
                                </tr>
                                <tr>
                                    <td>{{$pdfData['broker']['licensee']['email']}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </td>
                @endif

            </tr>
        </table>
    </div>


    <!-- Pages 17 - 18 -->
    <!-- Borrower/s Summary -->
    @foreach($pdfData['borrower_summary'] as $key => $borrower)
    <?php $applicant_index++; ?>
    <div class="document {{$hideApp ? 'hidden' : ''}}" style="background-color:white;">
        <header class="mb-2">
            <div class="overline text-light-blue">
                {{ $applicants_count == 1 ? 'Borrower Summary' : 'Borrower '. $applicant_index .' Summary'}}
            </div>
            <div class="title text-blue"><strong>{{$borrower['personal_details']['name']}}</strong></div>
        </header>
        <table class="tbl-fancy">
            <tr>
                <td class="box light-blue left">
                    <div class="inner">

                        <h5>Personal Details</h5>

                        <table class="tbl-basic">
                            <tr>
                                <td class="text-gray">
                                    Name
                                </td>
                                <td>
                                    {{$borrower['personal_details']['name']}}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray">
                                    DOB
                                </td>
                                <td>
                                    {{$borrower['personal_details']['dob']}}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray">
                                    Gender
                                </td>
                                <td>
                                    {{$borrower['personal_details']['gender']}}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray">
                                    Marital Status
                                </td>
                                <td>
                                    {{$borrower['personal_details']['marital_status']}}
                                </td>
                            </tr>
                        </table>

                    </div>
                </td>
                <td class="box light-blue right">
                    <div class="inner">
                        <h5>Identification</h5>
                        <table class="tbl-basic">
                            <tr>
                                <td class="text-gray">
                                    Drivers licence
                                </td>
                                <td>
                                    {{$borrower['identification']['drivers_licence_number']}}
                                </td>
                            </tr>
                            <!-- <tr>
                                <td class="text-gray">                            
                                Bank account
                                </td>
                                <td>          
                                {{$borrower['identification']['bank_account']}}
                                </td>
                            </tr> -->
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="box light-blue left">
                    <div class="inner">
                        <h5>Contact</h5>
                        <table class="tbl-basic">
                            <tr>
                                <td class="text-gray" style="width: 20%">
                                    Home
                                </td>
                                <td>
                                    {{$borrower['contact']['home']}}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray" style="width: 20%">
                                    Business
                                </td>
                                <td>
                                    {{ $borrower['contact']['business'] ? $borrower['contact']['business'] : 'Not Specified' }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray" style="width: 20%">
                                    Mobile
                                </td>
                                <td>
                                    {{$borrower['contact']['mobile']}}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray" style="width: 20%">
                                    Email
                                </td>
                                <td>
                                    {{$borrower['contact']['email']}}
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="box light-blue left">
                    <div class="inner">
                        <h5>Citizenship</h5>
                        <table class="tbl-basic">
                            <tr>
                                <td class="text-gray">
                                    Citizenship
                                </td>
                                <td>
                                    {{$borrower['citizenship']['citizenship']}}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray">
                                    Visa Sub-Class
                                </td>
                                <td>
                                    {{$borrower['citizenship']['visa']}}
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td class="box light-blue right">
                    <div class="inner">
                        <h5>Dependant Ages</h5>
                        <table class="tbl-basic">
                            <tr>
                                <td>
                                    {{$borrower['dependants']['dependants']}}
                                </td>
                                <td>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="box light-gray">
                    <div class="inner">
                        <h5>Address History</h5>
                        <table class="tbl-basic">
                            @foreach($borrower['address_history'] ?? [] as $address)
                            <tr>
                                <td>
                                    {{$address['address']}}
                                </td>
                                <td>
                                    {{$address['status'] == 'Current' ? $address['date'] . ' - Current' :  $address['date'] }}
                                </td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="document {{$hideApp ? 'hidden' : ''}}" style="background-color:white;">
        <header class="mb-2">
            <div class="overline text-light-blue">
                {{ $applicants_count == 1 ? 'Borrower Summary' : 'Borrower '. $applicant_index .' Summary'}}
            </div>
            <div class="title text-blue"><strong>{{$borrower['personal_details']['name']}}</strong></div>
        </header>
        <table class="tbl-fancy">
            <tr>
                <td colspan="2" class="box light-gray">
                    <div class="inner">
                        <h5>Employment History</h5>
                        <table class="tbl-basic">
                            @foreach($borrower['employment_history'] as $employments)
                            @foreach ($employments as $employment)
                            <tr>
                                <td>
                                    {{-- @foreach($employment['address'] as $address)
                                                {{ $address }} <br />
                                    @endforeach --}}
                                    <span class="text-gray">Income Situation:
                                    </span>{{ $employment['employment_situation'] }}<br />
                                    <span class="text-gray">Type: </span>{{ $employment['record_type'] }}<br />
                                    <span class="text-gray">Employer Name:
                                    </span>{{ $employment['employer_name'] }}<br />
                                    <!-- On Probation: No. -->
                                </td>
                                <td>
                                    <span class="text-gray">From: </span>{{ $employment['from'] }}<br />
                                    <span class="text-gray">Job Status:
                                    </span>{{ ($employment['employer_job_status']!=null) ? $employment['employer_job_status'] : "N/A" }}<br />
                                    <!-- Status: Primary Employment<br/>
                                            Employer type: Private -->
                                </td>
                            </tr>
                            @endforeach
                            @endforeach
                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    @endforeach

    <!-- Page 19 -->
    <div class="document {{$hideApp ? 'hidden' : ''}}" style="background-color:white;">

        <?php

        $title = [];
        $body = [];
        $total = '0';

        foreach ($pdfData['incomes'] as $key => $incomes) {
            //dd($incomes)
            if ($key != 'Monthly Total') {
                //dd($incomes);
                array_push($title, $key);

                foreach ($incomes as $income) {

                    $arr = [
                        $income['Type'],
                        $income['Who'],
                        $income['Frequency'],
                        $income['Amount']
                    ];

                    array_push($body, $arr);
                };
            } else {
                $total = $incomes;
            }
        };


        if ($applicants_count > 1) {
            $title = implode(" & ", $title);
        } else {
            if (isset($pdfData['applicants']['non-borrower']))
                $title = implode(" & ", $title);
            else
                $title = implode("", $title);
        }

        $income = [
            "size" => [
                "50%",
                "20%",
                "15%",
                "15%"
            ],
            "header" => [
                "Type",
                "Who",
                "Frequency",
                "Amount",
            ],
            "body" => $body

        ];

        ?>

        <header class="mb-2">
            <div class="overline text-light-blue">
                {{ $applicants_count == 1 ? 'Application statement' : 'Joint application statement'}}
            </div>
            <div class="title text-blue"><strong>{{$title}}</strong></div>
        </header>

        <!-- Incomes -->
        <table class="tbl-fancy">
            <tr>
                <td colspan="2" class="box light-gray">
                    <div class="inner">
                        <h5>Income</h5>
                        <table class="tbl-basic">
                            <tr>
                                @foreach($income['header'] as $key => $item)
                                <td class="text-gray" style="width:{{ $income['size'][$key] }}">
                                    {{ $item }}
                                </td>
                                @endforeach
                            </tr>
                            @foreach($income['body'] as $items)
                            <tr>
                                @foreach($items as $key => $item)
                                <td>
                                    {{ $item }}
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                            <tr>
                                <td colspan="2">
                                </td>
                                <td>
                                    <strong>Monthly total </strong>
                                </td>
                                <td>
                                    <strong>{{$total}}</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

    </div>

    <!-- Page 20 -->
    <div class="document {{$hideApp ? 'hidden' : ''}}" style="background-color:white;">
        <!-- Expenses -->
        <?php

        $body = [];
        $total = '0';
        $count = 0;
        $arrs = [];

        $total = $pdfData['expenses']['Monthly Total'];
        unset($pdfData['expenses']['Monthly Total']);

        foreach ($pdfData['expenses'] as $key => $expense) {

            $arr = [
                $expense['Type'],
                $expense['Amount']
            ];

            array_push($body, $arr);
        }

        $expenses = [
            "size" => [
                "85%",
                "15%"
            ],
            "header" => [
                "Type",
                "Amount",
            ],
            "body" => $body

        ];

        ?>
        <table class="tbl-fancy">
            <tr>
                <td colspan="2" class="box light-gray">
                    <div class="inner">
                        <h5>Monthly Household Living Expenses</h5>
                        <table class="tbl-basic">
                            <tr>
                                @foreach($expenses['header'] as $key => $item)
                                <td class="text-gray" style="width: {{ $expenses['size'][$key] }}">
                                    {{ $item }}
                                </td>
                                @endforeach
                            </tr>

                            @foreach($expenses['body'] as $items)
                            <tr>
                                @foreach($items as $key => $item)
                                <td>
                                    {{ $item }}
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                            <tr>
                                <td style="text-align: right;">
                                    <strong>Monthly total</strong>
                                </td>
                                <td>
                                    <strong>{{$total}}</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="document {{$hideApp ? 'hidden' : ''}}" style="background-color:white;">

        <!-- Assets -->
        <?php

        $body = [];
        $total = '0';

        foreach ($pdfData['assets'] as $key => $assets) {

            if ($key != 'Total') {

                foreach ($assets as $asset) {

                    $arr = [
                        $asset['Type'],
                        $asset['Who'],
                        $asset['Value']
                    ];

                    array_push($body, $arr);
                };
            } else {
                $total = $assets;
            }
        };

        $assets = [
            "size" => [
                "60%",
                "25%",
                "15%"
            ],
            "header" => [
                "Type",
                "Who",
                "Value"
            ],
            "body" => $body

        ];

        ?>
        <table class="tbl-fancy">
            <tr>
                <td colspan="2" class="box light-gray">
                    <div class="inner">
                        <h5>Assets</h5>
                        <table class="tbl-basic">
                            <tr>
                                @foreach($assets['header'] as $key => $item)
                                <td class="text-gray" style="width: {{ $assets['size'][$key] }}">
                                    {{ $item }}
                                </td>
                                @endforeach
                            </tr>
                            @foreach($assets['body'] as $items)
                            <tr>
                                @foreach($items as $key => $item)
                                <td>
                                    {{ $item }}
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                            <tr>
                                <td>
                                </td>
                                <td style="text-align: right;">
                                    <strong>Total</strong>
                                </td>
                                <td>
                                    <strong>{{$total}}</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Page 20 -->

    <!-- Liabilities -->
    <?php

    $body = [];
    $owners = [];
    $total_amount_owing = '0';
    $total_credit_limit = '0';
    $total_monthly_payment = '0';

    foreach ($pdfData['liabilities'] as $key => $liabilities) {

        if ($key != 'Total Amount Owing' || $key != 'Total Credit Limit' || $key != 'Monthly Total Expense') {

            if (is_array($liabilities)) {
                foreach ($liabilities as $liability) {
                    $arr = [
                        "Type" => $liability['Type'],
                        "Who" => $liability['Who'],
                        "Financial Institution" => $liability['Financial Institution'],
                        "Amount Owing" => $liability['Amount Owing'],
                        "Credit Limit" => $liability['Credit Limit'],
                        "Monthly Payment" => $liability['Monthly Payment'],
                        "TBPO" => $liability['TBPO']
                    ];

                    array_push($body, $arr);
                };
            }
        }
    };

    $total_amount_owing = $pdfData['liabilities']['Total Amount Owing'];
    $total_credit_limit = $pdfData['liabilities']['Total Credit Limit'];
    $total_monthly_payment = $pdfData['liabilities']['Monthly Total Expense'];

    $liabilities = [
        "body" => array_chunk($body, 10)
    ];

    $lastKey = array_key_last($liabilities['body']);

    // dd($liabilities);

    ?>

    @foreach($liabilities['body'] as $mainKey => $body)
    <div class="document {{$hideApp ? 'hidden' : ''}}" style="background-color:white;">
        <table class="tbl-fancy">
            <tr>
                <td colspan="2" class="box light-gray">
                    <div class="inner">
                        <h5>Liabilities</h5>
                        <table class="tbl-basic">
                            @foreach($body as $key => $item)
                            <tr>
                                <td colspan="6">
                                    <span class="text-gray">Type: </span>{{ $item['Type'] }}<br />
                                    <span class="text-gray">Who: </span>{{ $item['Who'] }}<br />
                                    <span class="text-gray">Financial Institution:
                                    </span>{{ $item['Financial Institution'] }}<br />
                                    <span class="text-gray">TBPO: </span>{{ $item['TBPO'] }}<br />
                                </td>
                                <td colspan="2">
                                    <span class="text-gray">Amount Owing: </span>{{ $item['Amount Owing'] }}<br />
                                    <span class="text-gray">Credit Limit: </span>{{ $item['Credit Limit'] }}<br />
                                    <span class="text-gray">Monthly Payment: </span>{{ $item['Monthly Payment'] }}<br />
                                </td>
                            </tr>
                            @endforeach
                            @if($lastKey == $mainKey)
                            <tr class="mb-0">
                                <td colspan="3">
                                    <small><strong>Total Amount Owing: </strong>{{$total_amount_owing}}</small>
                                </td>
                                <td colspan="3" style="text-align: center">
                                    <small><strong>Total Credit Limit: </strong>{{$total_credit_limit}}</small>
                                </td>
                                <td colspan="2">
                                    <small><strong>Monthly Total Expense: </strong>{{$total_monthly_payment}}</small>
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </td>
            </tr>
        </table>
        @if($lastKey == $mainKey)
        <div class="text-center mt-0">
            <p style="font-size: 12px;">*TBPO means To Be Paid Out. These figures are excluded from the total as these
                liabilities will be paid out as part of this loan</p>
        </div>
        @endif
    </div>
    @endforeach

    <!-- Page 21 -->
    <div class="document light-blue">

        <header class="mt-9 mb-5 text-center">
            <div class="subtitle-1 text-light-blue">Approval to proceed</div>
            <div class="subtitle-2 text-blue"><strong>Time to sign. Let’s do this.</strong></div>
        </header>

        <div class="mb-4 text-center">
            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="180px" height="180px" viewBox="0 0 140 140" enable-background="new 0 0 140 140" xml:space="preserve">
                <g>
                    <path fill="{{$base_color}}" d="M124.238,69.696h-21.225v2h20.225v41.574H16.761V71.695h29.656v-2H15.761c-0.552,0-1,0.448-1,1v43.574 c0,0.553,0.448,1,1,1h108.477c0.553,0,1-0.447,1-1V70.695C125.238,70.144,124.791,69.696,124.238,69.696z" />
                    <path fill="{{$base_color}}" d="M52.135,93.484c0.136,0,0.273-0.027,0.402-0.086l23.339-10.264c0.119-0.051,0.225-0.125,0.314-0.217 l41.689-42.798c0.379-0.388,0.379-1.007,0-1.396l-13.338-13.691c-0.188-0.193-0.447-0.302-0.717-0.302s-0.527,0.109-0.715,0.302 L61.422,67.822c-0.088,0.09-0.158,0.196-0.207,0.313L51.212,92.1c-0.158,0.377-0.069,0.813,0.223,1.098 C51.626,93.385,51.878,93.484,52.135,93.484z M103.826,27.164l11.941,12.258l-7.262,7.455L96.563,34.62L103.826,27.164z M95.166,36.053l11.945,12.257L75.475,80.787L63.535,68.52L95.166,36.053z M62.478,70.302l11.276,11.583l-19.733,8.678 L62.478,70.302z" />
                </g>
            </svg>
        </div>
    </div>


    <!-- Page 22 -->
    <div class="document" style="background-color:white;">

        <header class="mb-1">
            <div class="overline text-light-blue">Appendix</div>
            <div class="title text-blue"><strong>Summary</strong></div>
        </header>

        <div class="pa-2 pt-0 summary-appendix">

            <p><strong class="title-2">This {{ $pdfData['broker']['document_name'] }}* includes a recommendation for a
                    lender and a specific product</strong></p>

            <p>The recommendation in this {{ $pdfData['broker']['document_name'] }} has been prepared by your Mortgage
                Broker under Responsible Lending laws as part of the National Consumer Credit Protection Act 2009 (the
                National Credit Act). The National Credit Act provides legal protection for consumers when seeking
                credit assistance, like receiving a product recommendation from a Mortgage Broker.</p>

            <P>Responsible Lending requires your Mortgage Broker to make an assessment that any recommended loan is “not
                unsuitable”. In making this assessment Mortgage Brokers have an obligation to:</P>

            <ol>
                <li>make reasonable inquiries about your financial situation and requirements, including your goals,
                    objectives and preferences</li>
                <li>take reasonable steps to verify your current financial situation; and</li>
                <li>make a preliminary assessment on the suitability of this product for you and provide this in
                    writing.</li>
            </ol>

            <p>This {{ $pdfData['broker']['document_name'] }} is your Mortgage Broker’s preliminary assessment of the
                suitability of the product for you.</p>

            <p>* Note: this {{ $pdfData['broker']['document_name'] }} is valid for 90 days from signature date.
                Information on loan products is supplied by lenders and is subject to frequent changes (ie as interest
                rates change). Any material changes will be raised with you by your Mortgage Broker and may result in a
                revised {{ $pdfData['broker']['document_name'] }}.</p>

            <p><strong class="title-2">The information you have provided to your Mortgage Broker</strong></p>

            <p class="body-1">By signing this Customer Acknowledgement and Declaration you are confirming that you have
                checked the information you provided is accurately represented in the
                {{ $pdfData['broker']['document_name'] }} and as far as you know there are no omissions or inaccuracies.
            </p>

            <p>The information used in the {{ $pdfData['broker']['document_name'] }} has been recorded and used in
                accordance with information provided by you. You should check the information in your
                {{ $pdfData['broker']['document_name'] }} for any inaccuracies and/or omissions (including any
                foreseeable changes) which may impact on your ability to meet loan repayments in the future and advise
                your broker immediately as this may alter the assessment and recommendation.
            </p>

            <p><strong class="title-2">Agreeing to this recommendation instructs your Mortgage Broker to apply for the
                    loan</strong></p>

            <p class="body-1">By signing this Notice, you agree that we may collect, hold, use and disclose your
                personal information in accordance with our privacy policy. You are also instructing your Mortgage
                Broker to proceed to lodge a loan with the recommended lender and product.</p>
            <p>Some important things to note as you move forward to lodging a loan application:</p>

            <ul>
                <li><strong class="title-2">Your broker will assist you to verify the payout costs</strong> with your
                    current lender when refinancing an existing credit contract</li>
                <li><strong class="title-2">A loan is a credit contract with the lender,</strong> you should read the
                    details carefully before signing, checking that it matches your requirements</li>
                <li>Your Mortgage Broker represents you and has obligations to the Lenders. This means not to provide
                    any information we or you know is misleading or deceptive. We also have obligations under the law to
                    report any fraud, forgery, or other illegal activities. By signing this agreement you confirm that
                    you understand that we have these obligations to the lender and under the law. If you have any
                    questions about our role, ask before you sign.</li>
            </ul>

            <p><strong class="title-2">We do not provide legal and/or financial advice,</strong> unless specified in a
                separate contract. Accordingly, it is important you ensure you understand your legal obligations under
                the loan, and the financial consequences. If you have any doubts, you should obtain independent legal
                and financial advice. We do not determine or recommend the conditions of the credit contract (such as
                interest rates, fees, or the term of the loan).</p>

            <p>We confirm the process to produce and lodge the loan application will be commenced immediately following
                your confirmation. This will include the provision of information that you have provided to us and that
                we have collated, information obtained in accordance with your consent from external parties ie credit
                history, financial statements, contracts of sale and any other related or Lender requested
                documentation.</p>

        </div>

    </div>


    <!-- Page 23 -->
    <div class="document" style="background-color:white;">

        <header class="mb-3">
            <div class="overline text-light-blue">Time to sign</div>
            <div class="title text-blue"><strong>Ready to proceed?</strong></div>
        </header>

        <div class="px-3">

            <div class="mb-3">
                <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="80px" height="80px" viewBox="0 0 140 140" enable-background="new 0 0 140 140" xml:space="preserve">
                    <g>
                        <path fill="{{$base_color}}" d="M124.238,69.696h-21.225v2h20.225v41.574H16.761V71.695h29.656v-2H15.761c-0.552,0-1,0.448-1,1v43.574 c0,0.553,0.448,1,1,1h108.477c0.553,0,1-0.447,1-1V70.695C125.238,70.144,124.791,69.696,124.238,69.696z" />
                        <path fill="{{$base_color}}" d="M52.135,93.484c0.136,0,0.273-0.027,0.402-0.086l23.339-10.264c0.119-0.051,0.225-0.125,0.314-0.217 l41.689-42.798c0.379-0.388,0.379-1.007,0-1.396l-13.338-13.691c-0.188-0.193-0.447-0.302-0.717-0.302s-0.527,0.109-0.715,0.302 L61.422,67.822c-0.088,0.09-0.158,0.196-0.207,0.313L51.212,92.1c-0.158,0.377-0.069,0.813,0.223,1.098 C51.626,93.385,51.878,93.484,52.135,93.484z M103.826,27.164l11.941,12.258l-7.262,7.455L96.563,34.62L103.826,27.164z M95.166,36.053l11.945,12.257L75.475,80.787L63.535,68.52L95.166,36.053z M62.478,70.302l11.276,11.583l-19.733,8.678 L62.478,70.302z" />
                    </g>
                </svg>
            </div>

            <div class="h4 text-bolder mb-1">Borrower acceptance</div>

            <table class="tbl-fancy">
                <tr>
                    @foreach( $pdfData['applicants']['borrower'] as $key => $borrower)
                    <td class="box light-blue left pb-2">
                        <div class="inner">
                            <h5 class="mb-2">{{ $borrower['firstname'] . ' ' . $borrower['lastname']  }}</h5>
                            <table class="tbl-basic">
                                <tr>
                                    <td class="pt-2">
                                        Signature <font style="font-size:40px;color:transparent">[[s|{{($key+1)}} ]]
                                        </font>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="pt-2">
                                        Date <font style="font-size:15px;color:transparent">[[d|1 ]]</font>
                                    </td>
                                </tr>
                                <tr></tr>
                            </table>

                        </div>
                    </td>
                    @endforeach
                </tr>
            </table>

            <div class="h4 text-bolder mt-4 mb-1">Broker signature</div>

            <table class="tbl-fancy">
                <tr>
                    <td class="box light-gray left pb-2">
                        <div class="inner">
                            <h5 class="mb-2">{{$pdfData['broker']['account']['name']}}</h5>
                            <table class="tbl-basic">
                                <tr>
                                    <td class="pt-2">
                                        Signature <font style="font-size:40px;color:transparent">[[s|0 ]]</font>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="pt-2">
                                        Date <font style="font-size:15px;color:transparent">[[d|0 ]]</font>
                                    </td>
                                </tr>
                                <tr></tr>
                            </table>

                        </div>
                    </td>
                    <td class="box right">
                        &nbsp;
                    </td>
                </tr>
            </table>


        </div>


        <div class="pa-2 warning" style="position: absolute; bottom: 30px; right: 30px; left: 30px;">
            <strong>Disclaimer:</strong> By signing this document you agree to the terms, disclaimers, and
            acknowledgements set out on the previous page.
        </div>

    </div>


    <!-- Data -->
    <!-- <div class="document  {{$hideData ? 'hidden' : ''}}">
        <pre>
            {{ print_r($pdfData) }}
        </pre>
    </div> -->

</body>

</html>