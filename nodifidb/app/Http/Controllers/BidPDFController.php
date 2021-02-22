<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\SalesforceDataController;

class BidPDFController extends Controller
{
   use BidPDF;
   
   public static function generatePDF($application)
   {
       dd($application);
   }
}
