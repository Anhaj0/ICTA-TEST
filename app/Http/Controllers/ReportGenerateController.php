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

        $data = DB::table("form_two")->where('system_name', '=', $system_name)->get();

        return response()->json(['success' => true, 'message' => 'Data submitted successfully', 'data' => $data]);
    }

    public function report_approved_software_submit(Request $request)
    {

        $request->validate(
            [
                "form_name" => 'required',
                "system_name" => 'required'
            ],
            [
                "form_name.required" => 'This field is required to genereate report',
                "system_name.required" => 'This field is required to genereate report'
            ],
        );
        $form = $request->input('form_name');
        $system_name = $request->input('system_name');
        $form_status = $request->input('form_status');
        $location = $request->input('institution_location');

        switch ($form_status) {
            case 'Approved':
                $form_status = 1;
                break;
            case 'Pending':
                $form_status = NULL;
                break;
            case 'Rejected':
                $form_status = 2;
                break;
            case 'Reverted':
                $form_status = 3;
                break;
        }

        if ($location && $form_status) {

            $data = DB::table($form)->where('system_name', '=', $system_name)->where('moh_status', '=', $form_status)->where('institution_location', '=', $location)->get();
        
        } else if ($location) {

            $data = DB::table($form)->where('system_name', '=', $system_name)->where('institution_location', '=', $location)->get();
        
        } else if ($form_status ) {

            $data = DB::table($form)->where('system_name', '=', $system_name)->where('moh_status', '=', $form_status)->get();

        }else {

            $data = DB::table($form)->where('system_name', '=', $system_name)->get();

        }



        return response()->json(['success' => true, 'message' => 'Data submitted successfully', 'data' => $data]);
    }
}
