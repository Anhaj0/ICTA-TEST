<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Csv\Writer;

class ReportGenerateController extends Controller
{
    // public function report_generate_system()
    // {
    //     return view ('report_system', compact('data'));
    // }

    public function report_hospital_submit(Request $request)
    {
        $institution_type = $request->input('institution_type');
        $institution_location = $request->input('institution_location');
        $HIN = $request->input('HIN');
        $system_name = $request->input('system_name');

        $data = DB::table("form_two")->where('system_name','=' ,$system_name)->get();

        return response()->json(['success' => true, 'message' => 'Data submitted successfully', 'data' => $data]);
    }
}
