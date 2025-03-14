<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\Pdserver;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PdserverApiController extends BaseController
{
    public function index(Request $request)
    {
        // Build the query to fetch all Pdserver
        $pdserver = DB::table('pdservers')->orderBy('position')->get();
        return response()->json($pdserver);
    }
}
