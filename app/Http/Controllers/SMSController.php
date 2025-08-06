<?php

namespace App\Http\Controllers;

use App\Customer;
use Illuminate\Http\Request;

class SMSController extends Controller
{
    public function singlesmssend()
    {
        return view('marketing.singlesmssend');
    }
}
