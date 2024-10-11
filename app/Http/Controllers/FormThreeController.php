<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use File;
use Response;

class FormThreeController extends Controller
{

    public function form_three(Request $request)
    {
      //   dd($request->all());

        $implemented_places = $request->implemented_places_copy;
        $request->validate([
            'implementation_duration' => '',
            'implemented_place' => '',
            'geographic_scope' => '',
            'developer_designation' => '',
            'clients' => '',
            'current_users' => '',
            'full_users' => '',
            'no_of_health_workers' => '',
            'developer_date' => '',
            //  'applicant_name'=>'',
            //   'applicant_contact'=>'',
            'proposal_intervention' => 'required',
            'applicant_name' => 'required',
            'applicant_contact' => 'required|numeric|digits:10',
            'applicant_email' => 'required|email',
            'applicant_designation' => 'required',
            'email_of_head' => 'required|email|different:applicant_email',
           // 'date' => 'date_format:y-m-d|required',
            'user_agree' => 'required',
            //'signed'=>'required',
            'outcome' => 'mimes:docx,pdf|max:5120',
            'implemented_details' => 'mimes:docx,pdf|max:5120'
        ]);

        $status = DB::table('form_three')->updateOrInsert(

            [
                'form_two_id' => $request->id,

                // new
                'institution_id' => $request->institution_id,
                'institution_type' => $request->institution_type,
                'institution_location' => $request->institution_location,
                'institution_name' => $request->institution_name,
                'Longitude' => $request->long,
                'Latitude' => $request->lat,
                'system_name' => $request->system_name,
                'focus_area' => $request->focus_area,
                'proposal_intervention' => $request->proposal_intervention,
                'system_category' => $request->system_category,
                'system_challenges' => $request->system_challenges,
                'version' => $request->version,
                'release_year' => $request->release_year,
                'no_of_workers' => $request->no_of_workers,
                'no_of_facilities' => $request->no_of_facilities,
                'main_scope' => $request->main_scope,

                // already exist
                'implementation_duration' => $request->implementation_duration,
                'implemented_place' => $request->implemented_places_copy,
                'geographic_scope' => $request->geographic_scope,
                'developer_designation' => $request->developer_designation,
                'clients' => $request->clients,
                'current_users' => $request->current_users,
                'full_users' => $request->full_users,
                'no_of_health_workers' => $request->no_of_health_workers,
                'developer_date' => $request->developer_date,
                'developer_name'    => $request->developer_name,
                // 'developer_contact' => $request->developer_contact,
                // 'developer_email' => $request->developer_email,
                'applicant_signature' => $request->signed,
                'applicant_name' => $request->applicant_name,
                'applicant_contact' => $request->applicant_contact,
                'applicant_email' => $request->applicant_email,
                'applicant_designation' => $request->applicant_designation,
                'email_of_head' => $request->email_of_head,
                'date' => $request->date,
                'user_id' => session('user_id'),
                'created_date' => now(),
                'lastupdate' => now()
            ]
        );

        if ($status) {
            $form_three_data = DB::table('form_three')->where('form_two_id', $request->id)->first();
            $id = $form_three_data->id;
            if ($id) {

                $places = explode(',', $implemented_places);

                for ($i = 0; $i < count($places); $i += 2) {
                    $institution_id = $places[$i];

                    $institution_name = $places[$i + 1];

                    DB::table('form_three_implemented_place')->insert([
                        "form_three_id" => $id,
                        "institution_id" => $institution_id,
                        "status" => 0,
                        "system_name" => $request->system_name,
                        "implemented_places" => $institution_name,
                    ]);
                }
                //                foreach ($places as $place) {
                //                    DB::table('form_three_implemented_place')->insert([
                //                        "form_three_id" => $id,
                //                        "institution_id" => $request->HIN,
                //                        "status" => 0,
                //                        "system_name" => $request->system_name,
                //                        "implemented_places" => $place,
                //                    ]);
                //                }

                  if ($request->hasFile('csv_file')) {
                        // $this->uploadCSV($request);

                     $filePath = $request->file('csv_file')->getRealPath();

                    // Open and read the CSV file
                    if (($handle = fopen($filePath, 'r')) !== false) {
                        // Skip the first row (headers)
                        fgetcsv($handle, 1000, ',');

                        // Loop through the rows
                        dd($id);
                        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                            // Extract each column from the CSV row
                            $form_three_id = $id;         // 'form_three_id'
                            $institution_id = $row[0];        // 'institution_id'
                            $system_name = $row[1];           // 'system_name'
                            $status = $row[2];                // 'status'
                            $implemented_places = $row[3];    // 'implemented_places'

                            // Insert data into MySQL table
                            DB::table('form_three_implemented_place')->insert([
                                'form_three_id' => $form_three_id,
                                'institution_id' => $institution_id,
                                'status' => $status,
                                'system_name' => $system_name,
                                'implemented_places' => $implemented_places,
                            ]);
                        }

                        // Close the file after reading
                        fclose($handle);
                         }
                    }

                if ($request->hasFile('outcome')) {
                    $file1 = $request->file('outcome');
                    $path1 = "uploads/outcome/";
                    $uploaded1 = $file1->move(public_path($path1), 'outcome_' . $id . '.' . $file1->getClientOriginalExtension());

                    DB::table('form_three_file_upload')->insert([
                        "form_three_id" => $id,
                        "file_type" => $file1->getClientOriginalExtension(),
                        "file_path" => $path1,
                        "file_name" => 'outcome_' . $id . '.' . $file1->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }

                if ($request->hasFile('implemented_details')) {
                    $file2 = $request->file('implemented_details');
                    $path2 = "uploads/implemented_details/";
                    $uploaded2 = $file2->move(public_path($path2), 'implemented_details_' . $id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_three_file_upload')->insert([
                        "form_three_id" => $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'implemented_details_' . $id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),


                    ]);
                }

                $token = Crypt::encryptString($id);
                $institution = $request->institution_name;

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "There was a request to approve Enlistment Application form for SLDHA.
        Please visit and approve this application using the below link.",
                    'institution' => $institution,
                    'token' => $token
                ];

                Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplicationthree($details));

                return back()->with('success', "Form Submitted Successfully...!")->withInput();
            }
        } else {
            return back()->with('fail', "Something went wrong..!")->withInput();
        }
    }


    public function form_three_without_id(Request $request)
    {
        //  dd($request->all());
        $implemented_places = $request->implemented_places_copy;
        // dd($implemented_places);
        $request->validate(
            [
                'HIN' => 'required',
                'institution_type' => 'required',
                'institution_name' => 'required',
                'long' => 'required',
                'lat' => 'required',
                'system_name' => 'required',
                // 'institution_location' => 'required',
                'focus_area' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'system_category' => 'required',
                'system_challenges' => 'required',
                'version' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'release_year' => 'nullable|date_format:Y',
                'no_of_workers' => 'nullable|integer',
                'no_of_facilities' => 'nullable|regex:/^[\pL\s\0-9]+$/u|string|max:255',
                'main_scope'=>'required',
                'proposal_intervention' => 'required',
                'implementation_duration' => '',
                'implemented_place' => '',
                'geographic_scope' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'developer_designation' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'developer_name' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'clients' => '',
                'current_users' => '',
                'full_users' => '',
                'no_of_health_workers' => '',
                'developer_date' => '',
                //'applicant_name'=>'',
                //'applicant_contact'=>'',
                'user_agree' => 'required',
                'applicant_name' => 'required',
                'applicant_contact' => 'required|numeric|digits:10',
                'applicant_email' => 'required|email',
                'applicant_designation' => 'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',
                'email_of_head' => 'required|email|different:applicant_email',
                'date' => 'nullable|date_format:Y-m-d|required',
               // 'date' => 'date_format:y-m-d|required',
                //            'signed'=>'required',
                'outcome' => 'mimes:docx,pdf|max:5120',
                'implemented_details' => 'mimes:docx,pdf|max:5120'
            ],
            [
                'long.required' => 'The Longitude field is Required',
                'lat.required' => 'The Latitude field is Required',
                'system_name.required' => 'Health Information System field is required',
                'HIN.required' => 'The Institution name field is Required'
            ]
        );
        //        $status = DB::table('form_three')->updateOrInsert(
        $id = DB::table('form_three')->insertGetId(
            [
                'form_two_id' => $request->form_two_id,
                'institution_id' => $request->HIN,
                'institution_type' => $request->institution_type,
                'institution_location' => $request->institution_location,
                'institution_name' => $request->institution_name,
                'Longitude' => $request->long,
                'Latitude' => $request->lat,
                'system_name' => $request->system_name,
                'focus_area' => $request->focus_area,
                'proposal_intervention' => $request->proposal_intervention,
                'system_category' => $request->system_category,
                'system_challenges' => $request->system_challenges,
                'version' => $request->version,
                'release_year' => $request->release_year,
                'no_of_workers' => $request->no_of_workers,
                'no_of_facilities' => $request->no_of_facilities,
                'main_scope' => $request->main_scope,
                'implementation_duration' => $request->implementation_duration,
                // 'implemented_place'=> json_decode($request->getContent()),
                //'implemented_place'=> $request->selectValue,
                // 'implemented_place' => $request->implemented_places_copy,
                'geographic_scope' => $request->geographic_scope,
                'developer_name' => $request->developer_name,
                'developer_designation' => $request->developer_designation,
                'clients' => $request->clients,
                'current_users' => $request->current_users,
                'full_users' => $request->full_users,
                'no_of_health_workers' => $request->no_of_health_workers,
                'developer_date' => $request->developer_date,
                // 'developer_name'    => $request->developer_name,
                // 'developer_contact' => $request->developer_contact,
                // 'developer_email' => $request->developer_email,
                'applicant_signature' => $request->user_agree,
                'applicant_name' => $request->applicant_name,
                'applicant_contact' => $request->applicant_contact,
                'applicant_email' => $request->applicant_email,
                'applicant_designation' => $request->applicant_designation,
                'email_of_head' => $request->email_of_head,
                'date' => $request->date,
                'user_id' => session('user_id'),
                'created_date' => now(),
                'lastupdate' => now()
            ]
        );
        //save the implemented place to another table
        // $latestId = DB::getPdo()->lastInsertId();
        $places = explode(',', $implemented_places);

        for ($i = 0; $i < count($places); $i += 2) {
            $institution_id = $places[$i];
            $institution_name = $places[$i + 1];

            DB::table('form_three_implemented_place')->insert([
                "form_three_id" => $id,
                "institution_id" => $institution_id,
                "status" => 0,
                "system_name" => $request->system_name,
                "implemented_places" => $institution_name,
            ]);
        }

           if ($request->hasFile('csv_file')) {
                        // $this->uploadCSV($request);

                     $filePath = $request->file('csv_file')->getRealPath();

                    // Open and read the CSV file
                    if (($handle = fopen($filePath, 'r')) !== false) {
                        // Skip the first row (headers)
                        fgetcsv($handle, 1000, ',');

                        // Loop through the rows
                        
                        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                            // Extract each column from the CSV row
                            $form_three_id = $id;         // 'form_three_id'
                            $institution_id = $row[0];        // 'institution_id'
                            $system_name = $row[1];           // 'system_name'
                            $status = $row[2];                // 'status'
                            $implemented_places = $row[3];    // 'implemented_places'

                            // Insert data into MySQL table
                            DB::table('form_three_implemented_place')->insert([
                                'form_three_id' => $form_three_id,
                                'institution_id' => $institution_id,
                                'status' => $status,
                                'system_name' => $system_name,
                                'implemented_places' => $implemented_places,
                            ]);
                        }

                        // Close the file after reading
                        fclose($handle);
                         }
                    }
        // foreach ($places as $place) {
        //     DB::table('form_three_implemented_place')->insert([
        //         "form_three_id" => $id,
        //         "institution_id" => $request->HIN,
        //         "status" => 0,
        //         "system_name" => $request->system_name,
        //         "implemented_places" => $place,
        //     ]);
        // }
        if ($id) {
            //            $form_three_data = DB::table('form_three')->where('form_two_id', 1)->first();
            //            $id = $form_three_data->id;
            if ($id) {
                if ($request->has('implemented_places_copy')) {
                    //                    DB::table('form_three_implemented_place')->insert([
                    //                        "form_three_id"=> $id,
                    //                        "institution_id"=> $request->HIN,
                    //                        "status"=>0,
                    //                        "implemented_places"=> $implemented_places,
                    //                    ]);
                }
                if ($request->hasFile('outcome')) {
                    $file1 = $request->file('outcome');
                    $path1 = "uploads/outcome/";
                    $uploaded1 = $file1->move(public_path($path1), 'outcome_' . $id . '.' . $file1->getClientOriginalExtension());
                    DB::table('form_three_file_upload')->insert([
                        "form_three_id" => $id,
                        "file_type" => $file1->getClientOriginalExtension(),
                        "file_path" => $path1,
                        "file_name" => 'outcome_' . $id . '.' . $file1->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }

                if ($request->hasFile('implemented_details')) {
                    $file2 = $request->file('implemented_details');
                    $path2 = "uploads/implemented_details/";
                    $uploaded2 = $file2->move(public_path($path2), 'implemented_details_' . $id . '.' . $file2->getClientOriginalExtension());
                    DB::table('form_three_file_upload')->insert([
                        "form_three_id" => $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'implemented_details_' . $id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }

                $token = Crypt::encryptString($id);
                $institution = $request->institution_name;

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "There was a request to approve Enlistment Application form for SLDHA.
        Please visit and approve this application using the below link.",
                    'institution' => $institution,
                    'token' => $token
                ];
                $implemented_places = DB::table("form_three_implemented_place")->where("form_three_id", "=", $id)->where("system_name", "=", $request->system_name)->get();
                Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplicationthree($details));
                return redirect()->back()
                    ->with('implemented_places', $implemented_places)
                    ->with('success', "Form Submitted Successfully...!");
            }
        } else {
            return back()->with('fail', "Something went wrong..!")->withInput();
        }
    }



    public function getinstitution(Request $request)
    {

        $institutation = DB::table('institution')->where('id', $request->id)->first();

        return response()->json($institutation);
    }

    public function form_three_approval(Request $request)
    {

        //  dd($request->all());

        $request->validate([
            'form_id' => 'required',
            'applicant_email' => 'required',
            'name_of_head' => 'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:50',
            'designation_of_head' => 'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',
            'comments_of_head' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'approve_revert_date' => 'date_format:Y-m-d|required',
            'signed' => 'required',
            'status' => 'required',

            'email_of_head' => 'required|email|different:applicant_email||regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'date' => 'nullable|date_format:Y-m-d|required',

            //new

//            'HIN' => 'required',
//            'institution_type' => 'required',
//            'institution_name' => 'required',
            'long' => 'required',
            'lat' => 'required',
            'system_name' => 'required',
//            'institution_location' => 'required',
            'focus_area' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category' => 'required',
            'system_challenges' => 'required',
            'version' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year' => 'nullable|date_format:Y',
            'no_of_workers' => 'nullable|integer',
            'no_of_facilities' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'proposal_intervention' => 'required',
            'implementation_duration' => '',
            'implemented_place' => '',
            'geographic_scope' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'developer_designation' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'developer_name' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'clients' => '',
            'current_users' => '',
            'full_users' => '',
            'no_of_health_workers' => '',
            'developer_date' => '',
//            'user_agree' => 'required',
            'applicant_name' => 'required',
            'applicant_contact' => 'required|numeric|digits:10',
            'applicant_designation' => 'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',
            'outcome' => 'mimes:docx,pdf|max:5120',
            'implemented_details' => 'mimes:docx,pdf|max:5120',
        ]);

        $id = $request->form_id;

        $result = DB::table('form_three')
            ->where('id', $id)
            ->update([
                'system_name' => $request->system_name,
                'focus_area' => $request->focus_area,
                'proposal_intervention' => $request->proposal_intervention,
                'system_category' => $request->system_category,
                'system_challenges' => $request->system_challenges,
                'version' => $request->version,
                'release_year' => $request->release_year,
                'no_of_workers' => $request->no_of_workers,
                'no_of_facilities' => $request->no_of_facilities,
                'main_scope' => $request->main_scope,
                'implementation_duration' => $request->implementation_duration,
                'implemented_place' => $request->implemented_places_copy,
                'geographic_scope' => $request->geographic_scope,
                'developer_name' => $request->developer_name,
                'developer_designation' => $request->developer_designation,
                'clients' => $request->clients,
                'current_users' => $request->current_users,
                'full_users' => $request->full_users,
                'no_of_health_workers' => $request->no_of_health_workers,
                'developer_date' => $request->developer_date,
                // 'developer_contact' => $request->developer_contact,
                // 'developer_email' => $request->developer_email,
                // 'applicant_signature' => $request->user_agree,
                'applicant_name' => $request->applicant_name,
                'applicant_contact' => $request->applicant_contact,
                'applicant_email' => $request->applicant_email,
                'applicant_designation' => $request->applicant_designation,
                'email_of_head' => $request->email_of_head,

                'signature_of_head' => $request->signed,
                'name_of_head' => $request->name_of_head,
                'designation_of_head' => $request->designation_of_head,
                'approve_revert_date' => $request->approve_revert_date,
                'status' => $request->status,
                'lastupdate' => now()
            ]);

        if (!$request->comments_of_head == null) {
            DB::table('form_three_comment')->insert([
                'form_three_id' => $id,
                'comment' => $request->comments_of_head,
                'created_date' => now()
            ]);
        }

        if ($result) {
            $implemented_places = $request->implemented_places_copy;
            $places = explode(',', $implemented_places);
            $unique_places = array_unique($places); // Remove duplicates

            DB::table('form_three_implemented_place')->where('form_three_id', $id)->where('system_name', $request->system_name)->delete();

            for ($i = 0; $i < count($places); $i += 2) {
                $institution_id = $places[$i];
                $institution_name = $places[$i + 1];

                DB::table('form_three_implemented_place')->insert([
                    "form_three_id" => $id,
                    "institution_id" => $institution_id,
                    "status" => 0,
                    "system_name" => $request->system_name,
                    "implemented_places" => $institution_name,
                ]);
            }

            if ($request->hasFile('outcome')) {
                $file1 = $request->file('outcome');
                $path1 = "uploads/outcome/";
                $uploaded1 = $file1->move(public_path($path1), 'outcome_' . $id . '.' . $file1->getClientOriginalExtension());
                DB::table('form_three_file_upload')->insert([
                    "form_three_id" => $id,
                    "file_type" => $file1->getClientOriginalExtension(),
                    "file_path" => $path1,
                    "file_name" => 'outcome_' . $id . '.' . $file1->getClientOriginalExtension(),
                    "upload_time" => now(),
                ]);
            }
            if ($request->hasFile('implemented_details')) {
                $file2 = $request->file('implemented_details');
                $path2 = "uploads/implemented_details/";
                $uploaded2 = $file2->move(public_path($path2), 'implemented_details_' . $id . '.' . $file2->getClientOriginalExtension());
                DB::table('form_three_file_upload')->insert([
                    "form_three_id" => $id,
                    "file_type" => $file2->getClientOriginalExtension(),
                    "file_path" => $path2,
                    "file_name" => 'implemented_details_' . $id . '.' . $file2->getClientOriginalExtension(),
                    "upload_time" => now(),
                ]);
            }


            if ($request->status == 1) {

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form approved by Head of Institution."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
            } else {

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form rejected by Head of Institution.Please try again."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
            }

            $implemented_places = DB::table("form_three_implemented_place")->where("form_three_id", "=", $id)->where("system_name", "=", $request->system_name)->get();

            return redirect()->back()
                ->with('implemented_places', $implemented_places)
                ->with('success', "Form Submitted Successfully...!");
        } else {
            return back()->with('fail', "Something went wrong..!")->withInput();
        }
    }

    public function load_request_approval_form_moh_three($id)
    {
        // dd($id);
        $id = $id;

        $form_one_data =  DB::table('form_three')
            ->leftjoin('form_three_comment', 'form_three_comment.form_three_id', '=', 'form_three.id')
            ->leftjoin('form_three_file_upload', 'form_three_file_upload.form_three_id', '=', 'form_three.id')
            ->where('form_three.id', $id)
            ->orderBy('form_three_comment.id', 'desc')
            ->select('form_three.*', 'form_three_comment.comment')->first();

        //       $form_one_data =  DB::table('form_one')
        //            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
        //            ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
        //            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
        //            ->leftjoin('form_three_comment', 'form_three_comment.form_three_id', '=', 'form_three.id')
        //              ->leftjoin('form_three_file_upload', 'form_three_file_upload.form_three_id', '=', 'form_three.id')
        //            ->where('form_three.id', $id)
        //             ->orderBy('form_three_comment.id','desc')
        //            ->select('form_one.*','form_two.*','form_three.*','form_three_comment.comment')->first();
        //  dd($form_one_data);
        if ($form_one_data == null) {
            // $form_one_data = DB::table('form_three')->where('form_three.id', $id)->first();
        }


        $AllFiles2 = DB::table('form_two_file_upload')
            ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
            ->where('form_two.id', $id)->get();

        $AllFiles = DB::table('form_three_file_upload')
            ->leftjoin('form_three', 'form_three.id', '=', 'form_three_file_upload.form_three_id')
            ->leftjoin('form_two', 'form_two.id', '=', 'form_three.form_two_id')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
            ->where('form_three.id', $id)->get();


        if (!($AllFiles == Null)) {
            $outcomeFile = Null;
            $outcomeFilePath = Null;
            $implemented_detailsFile = Null;
            $implemented_detailsFilePath = Null;

            foreach ($AllFiles as $file) {
                if ($file->file_path == 'uploads/outcome/') {
                    $outcomeFile = $file->file_name;
                    $outcomeFilePath =  "outcome";
                } else if ($file->file_path == 'uploads/implemented_details/') {
                    $implemented_detailsFile = $file->file_name;
                    $implemented_detailsFilePath = "implemented_details";
                }
            }

            $allFiles = [
                "files" => [
                    "outcomeFile" => $outcomeFile,
                    "implemented_detailsFile" => $implemented_detailsFile,
                    "outcomeFilePath" => $outcomeFilePath,
                    "implemented_detailsFilePath" => $implemented_detailsFilePath
                ]
            ];
        }

        //  dd($form_one_data);

        // DB::table('form_one')->where('id', $id)->get();

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=1+%3D+1&f=json&outFields=objectid_1%2Chospital_n%2Chospital_i%2Chospital_c%2Caddress%2Cx_coordina%2Cy_coordina&returnGeometry=false", // your preferred link
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_TIMEOUT => 30000,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                // Set Here Your Requesred Headers
                'Content-Type: application/json',
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {

            $institutions_list = json_decode($response, true);

            $allInstitutions = $institutions_list["features"];
        }

        $implemented_places = DB::table('form_three_implemented_place')->where('form_three_id', $id)->where('system_name', $form_one_data->system_name)->get();

        $digital_health_interventions = DB::select('SELECT * FROM digital_health_interventions');
        $health_system_challenge = DB::select('SELECT * FROM health_system_challenge');
        // dd($implemented_places);
        return view('form_three_pending_moh', compact('form_one_data', 'allFiles', 'allInstitutions', 'implemented_places','digital_health_interventions','health_system_challenge'));
    }

    public function form_three_approval_moh(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'form_id' => 'required',
            'moh_status' => 'required',
            'moh_updated' =>  'required',

            'comments_of_head' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',

            'applicant_email' => 'required|email',
            'email_of_head' => 'required|email|different:applicant_email||regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'date' => 'nullable|date_format:Y-m-d|required',
            'name_of_head' => 'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:50',
            'designation_of_head' => 'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',

            //new

//            'HIN' => 'required',
//            'institution_type' => 'required',
//            'institution_name' => 'required',
            'long' => 'required',
            'lat' => 'required',
            'system_name' => 'required',
//            'institution_location' => 'required',
            'focus_area' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category' => 'required',
            'system_challenges' => 'required',
            'version' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year' => 'nullable|date_format:Y',
            'no_of_workers' => 'nullable|integer',
            'no_of_facilities' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'proposal_intervention' => 'required',
            'implementation_duration' => '',
            'implemented_place' => '',
            'geographic_scope' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'developer_designation' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'developer_name' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'clients' => '',
            'current_users' => '',
            'full_users' => '',
            'no_of_health_workers' => '',
            'developer_date' => '',
//            'user_agree' => 'required',
            'applicant_name' => 'required',
            'applicant_contact' => 'required|numeric|digits:10',
            'applicant_designation' => 'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',
            'outcome' => 'mimes:docx,pdf|max:5120',
            'implemented_details' => 'mimes:docx,pdf|max:5120'
        ]);

        $id = $request->form_id;

        $result = DB::table('form_three')
            ->where('id', $id)
            ->update([
                //new
                'system_name' => $request->system_name,
                'focus_area' => $request->focus_area,
                'proposal_intervention' => $request->proposal_intervention,
                'system_category' => $request->system_category,
                'system_challenges' => $request->system_challenges,
                'version' => $request->version,
                'release_year' => $request->release_year,
                'no_of_workers' => $request->no_of_workers,
                'no_of_facilities' => $request->no_of_facilities,
                'main_scope' => $request->main_scope,
                'implementation_duration' => $request->implementation_duration,
                //   'implemented_place'=> $request->implemented_places_copy,
                'geographic_scope' => $request->geographic_scope,
                'developer_name' => $request->developer_name,
                'developer_designation' => $request->developer_designation,
                'clients' => $request->clients,
                'current_users' => $request->current_users,
                'full_users' => $request->full_users,
                'no_of_health_workers' => $request->no_of_health_workers,
                'developer_date' => $request->developer_date,
                // 'developer_contact' => $request->developer_contact,
                // 'developer_email' => $request->developer_email,
                // 'applicant_signature' => $request->user_agree,
                'applicant_name' => $request->applicant_name,
                'applicant_contact' => $request->applicant_contact,
                'applicant_email' => $request->applicant_email,
                'applicant_designation' => $request->applicant_designation,
                'email_of_head' => $request->email_of_head,

                // already existing
                'lastupdate_user' => session('user_id'),
                'moh_status' => $request->moh_status,
                'moh_updated' => now()
            ]);

        if ($result) {

            $implemented_places = $request->implemented_places_copy;
            $places = explode(',', $implemented_places);
            $unique_places = array_unique($places); // Remove duplicates

            DB::table('form_three_implemented_place')->where('form_three_id', $id)->where('system_name', $request->system_name)->delete();

            for ($i = 0; $i < count($places); $i += 2) {
                $institution_id = $places[$i];
                $institution_name = $places[$i + 1];

                DB::table('form_three_implemented_place')->insert([
                    "form_three_id" => $id,
                    "institution_id" => $institution_id,
                    "status" => 0,
                    "system_name" => $request->system_name,
                    "implemented_places" => $institution_name,
                ]);
            }
            //            foreach ($unique_places as $place)
            //            {
            //                DB::table('form_three_implemented_place')->insert([
            //                    "form_three_id"=> $id,
            //                    "institution_id"=> $request->institution_id,
            //                    "system_name" => $request->system_name,
            //                    "status"=>0,
            //                    "implemented_places"=> $place,
            //                ]);
            //            }

            if ($request->moh_status == 1) {

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form approved by Ministry of Health. Thank you for using Sri Lanka Digital Health Atlas."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
                Mail::to($request->email_of_head)->send(new \App\Mail\ApplicationStatus($details));
            } else if ($request->moh_status == 2) {

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form rejected by Ministry of Health."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
                Mail::to($request->email_of_head)->send(new \App\Mail\ApplicationStatus($details));
            }else {
                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form reverted by Ministry of Health.
                        Please try again."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
                Mail::to($request->email_of_head)->send(new \App\Mail\ApplicationStatus($details));
            }

            $implemented_places = DB::table("form_three_implemented_place")->where("form_three_id", "=", $id)->where("system_name", "=", $request->system_name)->get();
            return redirect()->back()
                ->with('implemented_places', $implemented_places)
                ->with('success', "Form Submitted Successfully...!");
        } else {
            return back()->with('fail', "Something went wrong..!")->withInput();
        }
    }

    //Form three Update
    public function form_three_edit(Request $request)
    {
        //  dd($request->all());

        $id = $request->form_id;

        $request->validate([
            //  'applicant_signature'=>'',
            //  'signed'=>'required',
            'user_agree' => 'required',
            'outcome_file_new' => 'mimes:docx,pdf|max:5120',
            'implemented_details_file_new' => 'mimes:docx,pdf|max:5120',

            'applicant_email' => 'required|email',
            'email_of_head' => 'required|email|different:applicant_email',
            'date' => 'nullable|date_format:Y-m-d|required',
            'name_of_head' => 'required',
            'designation_of_head' => 'required',

            //new

//            'HIN' => 'required',
//            'institution_type' => 'required',
//            'institution_name' => 'required',
//            'long' => 'required',
//            'lat' => 'required',
            'system_name' => 'required',
//            'institution_location' => 'required',
            'focus_area' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category' => 'required',
            'system_challenges' => 'required',
            'version' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year' => 'nullable|date_format:Y',
            'no_of_workers' => 'nullable|integer',
            'no_of_facilities' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'proposal_intervention' => 'required',
            'implementation_duration' => '',
            'implemented_place' => '',
            'geographic_scope' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'developer_designation' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'developer_name' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'clients' => '',
            'current_users' => '',
            'full_users' => '',
            'no_of_health_workers' => '',
            'developer_date' => '',
            'applicant_name' => 'required',
            'applicant_contact' => 'required|numeric|digits:10',
            'applicant_designation' => 'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',
            'outcome' => 'mimes:docx,pdf|max:5120',
            'implemented_details' => 'mimes:docx,pdf|max:5120'
        ]);

        $data = array();
        $data['system_name'] = $request->system_name;
        $data['focus_area'] = $request->focus_area;
        $data['proposal_intervention'] = $request->proposal_intervention;
        $data['system_category'] = $request->system_category;
        $data['system_challenges'] = $request->system_challenges;
        $data['version'] = $request->version;
        $data['release_year'] = $request->release_year;
        $data['no_of_workers'] = $request->no_of_workers;
        $data['no_of_facilities'] = $request->no_of_facilities;
        $data['main_scope'] = $request->main_scope;
        $data['implementation_duration'] = $request->implementation_duration;
        $data['implemented_place'] = $request->implemented_place;
        $data['geographic_scope'] = $request->geographic_scope;
        $data['no_of_health_workers'] = $request->no_of_health_workers;
        $data['clients'] = $request->clients;
        $data['current_users'] = $request->current_users;
        $data['full_users'] = $request->full_users;
        $data['developer_date'] = $request->developer_date;
        $data['developer_designation'] = $request->developer_designation;
        $data['applicant_name'] = $request->applicant_name;
        $data['applicant_contact'] = $request->applicant_contact;
        $data['applicant_email'] = $request->applicant_email;
        $data['applicant_designation'] = $request->applicant_designation;
        $data['email_of_head'] = $request->email_of_head;
        $data['applicant_signature'] = $request->signed;
        $data['date'] = $request->date;
        $data['status'] = NULL;
        $data['moh_status'] = NULL;


        // check if there are new files
        if ($request->hasFile('outcome_file_new') || $request->hasFile('implemented_details_file_new')) {

            //get already exist files from database
            $AllFiles = DB::table('form_three_file_upload')->where('form_three_id', $request->form_id)->get();

            if (!($AllFiles == Null)) {
                $outcomeFile = Null;
                $outcomeFilePath = Null;
                $implemented_detailsFile = Null;
                $implemented_detailsFilePath = Null;

                foreach ($AllFiles as $file) {
                    if ($file->file_path == 'uploads/outcome/') {
                        $outcomeFile = $file->file_name;
                        $outcomeFilePath =  "outcome";
                    } else if ($file->file_path == 'uploads/implemented_details/') {
                        $implemented_detailsFile = $file->file_name;
                        $implemented_detailsFilePath = "implemented_details";
                    }
                }

                //create array with file names and file paths
                $allFiles = [
                    "files" => [
                        "outcomeFile" => $outcomeFile,
                        "outcomeFilePath" => $outcomeFilePath,
                        "implemented_detailsFile" => $implemented_detailsFile,
                        "implemented_detailsFilePath" => $implemented_detailsFilePath
                    ]
                ];
            }

            if ($request->hasFile('outcome_file_new')) {
                if ($allFiles['files']['outcomeFile']) {
                    //if already exist file get its public path
                    $oldfile = public_path('uploads' . "\\" . $allFiles['files']['outcomeFile'] . "\\" . $allFiles['files']['outcomeFile']);
                    //delete alredy exists file
                    if (File::exists($oldfile)) {
                        File::delete($oldfile);
                    }

                    //delete that record from database
                    $outcomedeleteresult = DB::table('form_three_file_upload')->whereIn('file_name', [$allFiles['files']['outcomeFile']])->delete();

                    //get new file and update
                    $file2 = $request->file('outcome_file_new');
                    $path2 = "uploads/outcome/";
                    $uploaded2 = $file2->move(public_path($path2), 'outcome_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_three_file_upload')->insert([
                        "form_three_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'outcome_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                } else {
                    //there are no any exist file normally add file to public_path al well as database
                    $file2 = $request->file('outcome_file_new');
                    $path2 = "uploads/outcome/";
                    $uploaded2 = $file2->move(public_path($path2), 'outcome_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_three_file_upload')->insert([
                        "form_three_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'outcome_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }
            }

            if ($request->hasFile('implemented_details_file_new')) {
                if ($allFiles['files']['implemented_detailsFile']) {
                    //if already exist file get its public path
                    $oldfile = public_path('uploads' . "\\" . $allFiles['files']['implemented_detailsFile'] . "\\" . $allFiles['files']['implemented_detailsFile']);
                    //delete alredy exists file
                    if (File::exists($oldfile)) {
                        File::delete($oldfile);
                    }

                    //delete that record from database
                    $implemented_detailsdeleteresult = DB::table('form_three_file_upload')->whereIn('file_name', [$allFiles['files']['implemented_detailsFile']])->delete();

                    //get new file and update
                    $file2 = $request->file('implemented_details_file_new');
                    $path2 = "uploads/implemented_details/";
                    $uploaded2 = $file2->move(public_path($path2), 'implemented_details_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_three_file_upload')->insert([
                        "form_three_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'implemented_details_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                } else {
                    //there are no any exist file normally add file to public_path al well as database
                    $file2 = $request->file('implemented_details_file_new');
                    $path2 = "uploads/implemented_details/";
                    $uploaded2 = $file2->move(public_path($path2), 'implemented_details_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_three_file_upload')->insert([
                        "form_three_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'implemented_details_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }
            }
        }

        //Update genaral elements
        $result = DB::table('form_three')
            ->where('id', '=', $request->form_id)
            ->update($data);

        if ($result) {
            $implemented_places = $request->implemented_places_copy;
            $places = explode(',', $implemented_places);
            $unique_places = array_unique($places); // Remove duplicates

            DB::table('form_three_implemented_place')->where('form_three_id', $id)->where('system_name', $request->system_name)->delete();

            for ($i = 0; $i < count($places); $i += 2) {
                $institution_id = $places[$i];
                $institution_name = $places[$i + 1];

                DB::table('form_three_implemented_place')->insert([
                    "form_three_id" => $id,
                    "institution_id" => $institution_id,
                    "status" => 0,
                    "system_name" => $request->system_name,
                    "implemented_places" => $institution_name,
                ]);
            }
        }

        $token = Crypt::encryptString($id);
        $institution = $request->institution_name;

        $details = [
            'title' => "Enlistment Application Status for SLDHA",
            'user' => "Dear sir,",
            'body' => "There was a request to approve Enlistment Application form for SLDHA.
        Please visit and approve this application using the below link.",
            'institution' => $institution,
            'token' => $token
        ];

        Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplicationthree($details));

        $implemented_places = DB::table("form_three_implemented_place")->where("form_three_id", "=", $id)->where("system_name", "=", $request->system_name)->get();
        return redirect()->back()
            ->with('implemented_places', $implemented_places)
            ->with('success', "Form Submitted Successfully...!");
    }

    public function checkInstitution(Request $request)
    {
        //dd("hh");
        $institutionId = $request->input('institutionId');
        $systemName = $request->input('systemName');

        $check = DB::table('form_three')
            ->where('institution_id', $institutionId)
            ->where('system_name', $systemName)->exists();

        if ($check) {
            $exists = DB::table('form_three')
                ->where('institution_id', $institutionId)
                ->where('system_name', $systemName)
                ->where(function ($query) {
                    $query->where('status', 2)
                        ->orWhere('moh_status', 2);
                })->exists();

            if ($exists) {
                return response()->json(['exists' => true]);
            } else {
                return response()->json(['exists' => false]);
            }
        } else {
            return response()->json(['exists' => true]);
        }
    }

    public function checkFormTwo(Request $request)
    {
        //dd("hh");
        $institutionId = $request->input('institutionId');
        $systemName = $request->input('systemName');

        // $exists = Institution::where('institution_id', $institutionId)->exists();
        $exists = DB::table('form_two')->where('institution_id', $institutionId)->where('system_name', $systemName)->exists();

        if ($exists) {
            //   $formOneId = DB::table('form_one')->where()
            $formOneId = DB::table('form_two')->where('institution_id', $institutionId)
                ->where('system_name', $systemName)->value('id');

            return response()->json(['form_two_id' => $formOneId, 'exists' => $exists]);
        } else {
            return response()->json(['exists' => $exists]);
        }
    }

    public function updatePublish(Request $request)
    {
        $form_three_id = $request->input('form_three_id');
        $status = $request->input('publish_status');
        $applicant_email = $request->input('applicant_email');
        $head_of_email = $request->input('head_of_email');

        $updatePublish = DB::table('form_three')
            ->where('id', $form_three_id)
            ->update(['publish_status' => $status]);

        $updatePublishImplemented = DB::table('form_three_implemented_place')
            ->where('form_three_id', $form_three_id)
            ->update(['status' => $status]);

        if ($updatePublish && $updatePublishImplemented) {

            if ($status == 1) {
                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form Published by Ministry of Health.
                        You can check in the SLDHA system."
                ];

                Mail::to($applicant_email)->send(new \App\Mail\ApplicationStatus($details));
                Mail::to($head_of_email)->send(new \App\Mail\ApplicationStatus($details));
            }else if($status == 0) {
                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form Unpublished by Ministry of Health.
                        If you have any problem please contact Ministry of Health."
                ];

                Mail::to($applicant_email)->send(new \App\Mail\ApplicationStatus($details));
                Mail::to($head_of_email)->send(new \App\Mail\ApplicationStatus($details));
            }

            return response()->json(['publish' => true]);
        }
    }

    public function getFormThreeData(Request $request)
    {
        $form_two_id = $request->input('formTwoId');

        $formThreeData = DB::table('form_three')->where('form_two_id', $form_two_id)->first();

        if ($formThreeData) {

            return response()->json(['formThreeData' => $formThreeData]);
        }
    }
}
