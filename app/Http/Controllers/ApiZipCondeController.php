<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiZipCondeController extends Controller
{
    public function getPostalCodeByDistrictId(){
        return DB::table('tbl_districts')->pluck('name', 'id');
    }
}
