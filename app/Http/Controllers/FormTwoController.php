<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use File;
use Response;

class FormTwoController extends Controller
{
    public function form_two(Request $request)
    {
       // dd($request->all());

        $devArray = json_decode($request->developer);
      //  dd($devArray);

        $request->validate([
            'security_certificates_file' => 'mimes:docx,pdf|max:5120',
            'techAndinteratibility_file' => 'mimes:docx,pdf|max:5120',
            'database_structure_file' => 'mimes:docx,pdf|max:5120',
            'software_architecture_file' => 'mimes:docx,pdf|max:5120',
            'developer_name' => '',
            'developer_contact' => '',
            'developer_email' => '',
            'principal_contact' => '',
            'principal_email' => '',
            'piloting_duration' => '',
            'piloted_institution' => '',
          //  'applicant_signature' => '',
            'applicant_name' => 'required',
            'applicant_contact' => 'required|numeric|digits:10',
            'applicant_email' => 'required|email',
            'applicant_designation' => 'required',
            'email_of_head' => 'required|email|different:applicant_email',
            'date' => 'date_format:Y-m-d|required',
          //  'signed' => 'required'
            'user_agree' => 'required',
        ]);

        $status = DB::table('form_two')->updateOrInsert(
            ['form_one_id' => $request->id],
            [
                'form_one_id' => $request->id,

                //new
                'institution_id'    => $request->institution_id,
                'institution_type' => $request->institution_type,
                'institution_location' => $request->institution_location,
                'institution_name' => $request->institution_name,
                'Longitude' => $request->long,
                'Latitude' => $request->lat,
                'system_name' => $request->system_name,
                'focus_area' => $request->focus_area,
                'system_category' => $request->system_category,
                'system_challenges' => $request->system_challenges,
                'version' => $request->version,
                'release_year' => $request->release_year,
                'no_of_workers' => $request->no_of_workers,
                'no_of_facilities' => $request->no_of_facilities,
                'main_scope' => $request->main_scope,
                'primary_purpose' => $request->primary_purpose,
                'project_start_date' => $request->project_start_date,
                'current_stage' => $request->current_stage,
                'proposal_intervention' => $request->proposal_intervention,
                'proposed_solution' => $request->proposed_solution,
                'rationale_of_proposed_solution' => $request->rationale_of_proposed_solution,
                'other_systems' => $request->other_systems,
                'data_standards' => $request->data_standards,
                'security_standards' => $request->security_standards,
                'interoperability_standards' => $request->interoperability_standards,
                'implementation_place' => $request->implementation_place,
                'ownership' => $request->ownership,
                'licensing_type' => $request->licensing_type,
                'code_link' => $request->code_link,
                'demo_link' => $request->demo_link,
                'wiki_link' => $request->wiki_link,
                'development_nature' => $request->development_nature,
                'software_nature' => $request->software_nature,
                'development_cost' => $request->development_cost,
                'conflicts' => $request->conflicts,

                // already exist
                'developer_name'    => $request->developer_name,
                'developer_contact' => $request->developer_contact,
                'developer_email' => $request->developer_email,
                'principal_contact' => $request->principal_contact,
                'principal_email' => $request->principal_email,
                'piloting_duration' => $request->piloting_duration,
                'piloted_institution' => $request->piloted_institution,
                // 'software_architecture' => $request->software_architecture_file,
                // 'database_structure' => $request->database_structure_file,
                // 'technical_standards' => $request->techAndinteratibility_file,
                // 'security_certificates' => $request->security_certificates_file,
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
            $form_two_data = DB::table('form_two')->where('form_one_id', $request->id)->first();
            $id = $form_two_data->id;

            if ($id) {

                // update the form_two other tables

                $ocArray = [$request->owners_category_01, $request->owners_category_02, $request->owners_category_03, $request->owners_category_04, $request->owners_category_05];
                foreach ($ocArray as $ownership) {
                    if (!$ownership == null) {
                        DB::table('form_two_owner_category')->insert([
                            'form_two_id' => $id,
                            'field_value' => $ownership,
                        ]);
                    }
                }

                $ucArray = [$request->user_category_01, $request->user_category_02, $request->user_category_03, $request->user_category_04];
                foreach ($ucArray as $user_category) {
                    if (!$user_category == null) {
                        DB::table('form_two_user_category')->insert([
                            'form_two_id' => $id,
                            'field_value' => $user_category,
                        ]);
                    }
                }

                $delArray = [$request->deliverables_01, $request->deliverables_02, $request->deliverables_03, $request->deliverables_04, $request->deliverables_05, $request->deliverables_06, $request->deliverables_07];
                foreach ($delArray as $deliverable) {
                    if (!$deliverable == null) {
                        DB::table('form_two_deliverables')->insert([
                            'form_two_id' => $id,
                            'field_value' => $deliverable,
                        ]);
                    }
                }

                $fundingArray = [$request->funding_source_01, $request->funding_source_02, $request->funding_source_03, $request->funding_source_04];
                foreach ($fundingArray as $funding) {
                    if (!$funding == null) {
                        DB::table('form_two_funding_source')->insert([
                            'form_two_id' => $id,
                            'field_value' => $funding,
                        ]);
                    }
                }

                if ($devArray != null) {
                    $devdeleteresult = DB::table('developer_team')->whereIn('form_two_id', [$id])->delete();
                    foreach ($devArray as $dev) {
                        if (!$dev == null) {
                            // dd($dev->name);
                            DB::table('developer_team')->insert([
                                'member_name' => $dev->member_name,
                                'form_two_id' => $id,
                                'member_email' => $dev->member_email
                            ]);
                        }
                    }
                }

                if ($request->hasFile('software_architecture_file')) {
                    $file1 = $request->file('software_architecture_file');
                    $path1 = "uploads/software_architecture/";
                    $uploaded1 = $file1->move(public_path($path1), 'software_architecture_' . $id . '.' . $file1->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $id,
                        "file_type" => $file1->getClientOriginalExtension(),
                        "file_path" => $path1,
                        "file_name" => 'software_architecture_' . $id . '.' . $file1->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }

                if ($request->hasFile('database_structure_file')) {
                    $file2 = $request->file('database_structure_file');
                    $path2 = "uploads/database_structure/";
                    $uploaded2 = $file2->move(public_path($path2), 'database_structure_' . $id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'database_structure_' . $id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),


                    ]);
                }

                if ($request->hasFile('techAndinteratibility_file')) {
                    $file2 = $request->file('techAndinteratibility_file');
                    $path2 = "uploads/techAndinteratibility/";
                    $uploaded2 = $file2->move(public_path($path2), 'techAndinteratibility_' . $id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'techAndinteratibility_' . $id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),


                    ]);
                }

                if ($request->hasFile('security_certificates_file')) {
                    $file2 = $request->file('security_certificates_file');
                    $path2 = "uploads/security_certificates/";
                    $uploaded2 = $file2->move(public_path($path2), 'security_certificates_' . $id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'security_certificates_' . $id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),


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

            Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplicationtwo($details));

            return back()->with('success', "Form Submitted Successfully...!")->withInput();
        } else {
            return back()->with('fail', "Something went wrong..!")->withInput();
        }
    }

    public function getinstitution(Request $request)
    {

        $institutation = DB::table('institution')->where('id', $request->id)->first();

        return response()->json($institutation);
    }

    public function FileDownload($name, $path)
    {
        $filepath = public_path('uploads/' . $path . '/' . $name);
        return Response::download($filepath);
    }

    public function form_two_approval(Request $request)
    {

       //  dd($request->all());
        $devArray = json_decode($request->developer);

        $request->validate([
            //new
            'licensing_type_file_new'=> 'mimes:docx,pdf|max:5120',
            'rationale_of_proposed_solution_file_new'=> 'mimes:docx,pdf|max:5120',

            'applicant_name' => 'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'applicant_contact' => 'required|numeric|digits:10',
            'applicant_email' => 'required|email|max:255',
            'applicant_designation' => 'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'email_of_head' => 'required|email|different:applicant_email||regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'date' => 'nullable|date_format:Y-m-d|required',

            //already existing
            'form_id' => 'required',
            'name_of_head' => 'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:50',
            'designation_of_head' => 'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',
            'comments_of_head' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'proposal_intervention'=>'required',
            'approve_revert_date' => 'date_format:Y-m-d|required',
            'signed' => 'required',
            'status' => 'required',
            'code_link' => 'nullable|url|max:255',
            'demo_link' => 'nullable|url|max:255',
            'wiki_link' => 'nullable|url|max:255',


//            'HIN' => 'required',
//            'institution_type' => 'required',
//            'institution_name' => 'required',
            'long' => 'required',
            'lat' => 'required',
//            'institution_location' => 'required',
            'system_name' => 'required',
            'focus_area' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category' => 'required',
            'system_challenges' => 'required',
            'version' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year' => 'nullable|date_format:Y',
            'no_of_workers' => 'nullable|integer',
            'no_of_facilities' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'project_start_date' => 'nullable|date_format:Y-m-d',
            'rationale_of_proposed_solution' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'other_systems' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'data_standards' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'security_standards' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_place' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'licensing_type' => 'required',
            'ownership' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category' => '',
            'deliverables' => '',
            'development_nature'=>'',
            'software_nature'=>'',
            'funding_source'=>'',
            'development_cost' => 'nullable|regex:/^[0-9,]+$/|string|max:255',
            'conflicts' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_mechanism' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'training_support' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investment_partner' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investor_contact' => 'nullable|numeric|digits:10',
            'investor_email' => 'nullable|email',
            'implementing_partner' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementor_contact' => 'nullable|numeric|digits:10',
            'implementor_email' => 'nullable|email',
            'rationale_of_proposed_solution_file' => 'mimes:docx,pdf|max:5120',
            'licensing_type_file' => 'mimes:docx,pdf|max:5120',
            'owners_category_05' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category_05' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255'
        ]);


        $id = $request->form_id;

        $result = DB::table('form_two')
            ->where('id', $id)
            ->update([

                'Longitude' => $request->long,
                'Latitude' => $request->lat,
                'system_name' => $request->system_name,
                'focus_area' => $request->focus_area,
                'system_category' => $request->system_category,
                'system_challenges'=>$request->system_challenges,
                'version' => $request->version,
                'release_year' => $request->release_year,
                'no_of_workers' => $request->no_of_workers,
                'no_of_facilities' => $request->no_of_facilities,
                'main_scope' => $request->main_scope,
                'primary_purpose' => $request->primary_purpose,
                'project_start_date' => $request->project_start_date,
                'current_stage' => $request->current_stage,
                'proposal_intervention' => $request->proposal_intervention,
                'proposed_solution' => $request->proposed_solution,
                'rationale_of_proposed_solution' => $request->rationale_of_proposed_solution,
                'other_systems' => $request->other_systems,
                'data_standards' => $request->data_standards,
                'security_standards' => $request->security_standards,
                'interoperability_standards' => $request->interoperability_standards,
                'implementation_place' => $request->implementation_place,
                'ownership' => $request->ownership,
                'licensing_type' => $request->licensing_type,
                'code_link' => $request->code_link,
                'demo_link' => $request->demo_link,
                'wiki_link' => $request->wiki_link,
                'development_nature' => $request->development_nature,
                'software_nature' => $request->software_nature,
                'development_cost' => $request->development_cost,
                'conflicts' => $request->conflicts,

                'developer_name'    => $request->developer_name,
                'developer_contact' => $request->developer_contact,
                'developer_email' => $request->developer_email,
                'principal_contact' => $request->principal_contact,
                'principal_email' => $request->principal_email,
                'piloting_duration' => $request->piloting_duration,
                'piloted_institution' => $request->piloted_institution,

                'applicant_name' => $request->applicant_name,
                'applicant_contact' => $request->applicant_contact,
                'applicant_email' => $request->applicant_email,
                'applicant_designation' => $request->applicant_designation,
                'email_of_head' => $request->email_of_head,
                'date' => $request->date,

                // Approver details
                'signature_of_head' => $request->signed,
                'name_of_head' => $request->name_of_head,
                'designation_of_head' => $request->designation_of_head,
                'approve_revert_date' => $request->approve_revert_date,
                'status' => $request->status,
                'lastupdate' => now()
            ]);

        if (!$request->comments_of_head == null) {
            DB::table('form_two_comment')->insert([
                'form_two_id' => $id,
                'comment' => $request->comments_of_head,
                'created_date' => now()
            ]);
        }

        if ($request->hasFile('licensing_type_file_new')){
            // dd("licensing file attached");
            $file2 = $request->file('licensing_type_file_new');
            $path2 = "uploads/licensing_type/";
            $uploaded2 = $file2->move(public_path($path2),'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id"=> $id,
                "file_type" => $file2->getClientOriginalExtension(),
                "file_path" => $path2,
                "file_name" => 'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension(),
                "upload_time"=> now(),


            ]);

        }
        if ($request->hasFile('rationale_of_proposed_solution_file_new')) {
            $file1 = $request->file('rationale_of_proposed_solution_file_new');
            $path1 = "uploads/proposed_solution/";
            $uploaded1 = $file1->move(public_path($path1),'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id"=> $id,
                "file_type" => $file1->getClientOriginalExtension(),
                "file_path" => $path1,
                "file_name" => 'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension(),
                "upload_time"=> now(),
            ]);
        }

        if ($request->hasFile('software_architecture_file')) {
            $file1 = $request->file('software_architecture_file');
            $path1 = "uploads/software_architecture/";
            $uploaded1 = $file1->move(public_path($path1), 'software_architecture_' . $id . '.' . $file1->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id" => $id,
                "file_type" => $file1->getClientOriginalExtension(),
                "file_path" => $path1,
                "file_name" => 'software_architecture_' . $id . '.' . $file1->getClientOriginalExtension(),
                "upload_time" => now(),
            ]);
        }

        if ($request->hasFile('database_structure_file')) {
            $file2 = $request->file('database_structure_file');
            $path2 = "uploads/database_structure/";
            $uploaded2 = $file2->move(public_path($path2), 'database_structure_' . $id . '.' . $file2->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id" => $id,
                "file_type" => $file2->getClientOriginalExtension(),
                "file_path" => $path2,
                "file_name" => 'database_structure_' . $id . '.' . $file2->getClientOriginalExtension(),
                "upload_time" => now(),


            ]);
        }

        if ($request->hasFile('techAndinteratibility_file')) {
            $file2 = $request->file('techAndinteratibility_file');
            $path2 = "uploads/techAndinteratibility/";
            $uploaded2 = $file2->move(public_path($path2), 'techAndinteratibility_' . $id . '.' . $file2->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id" => $id,
                "file_type" => $file2->getClientOriginalExtension(),
                "file_path" => $path2,
                "file_name" => 'techAndinteratibility_' . $id . '.' . $file2->getClientOriginalExtension(),
                "upload_time" => now(),


            ]);
        }

        if ($request->hasFile('security_certificates_file')) {
            $file2 = $request->file('security_certificates_file');
            $path2 = "uploads/security_certificates/";
            $uploaded2 = $file2->move(public_path($path2), 'security_certificates_' . $id . '.' . $file2->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id" => $id,
                "file_type" => $file2->getClientOriginalExtension(),
                "file_path" => $path2,
                "file_name" => 'security_certificates_' . $id . '.' . $file2->getClientOriginalExtension(),
                "upload_time" => now(),


            ]);
        }

        if ($result) {


            //Deleting and updating to form_one_owner_category table
            $ocArray = [$request->owners_category_01,$request->owners_category_02,$request->owners_category_03,$request->owners_category_04,$request->owners_category_05];

            $Ocdeleteresult = DB::table('form_two_owner_category')->whereIn('form_two_id', [$request->form_id])->delete();
            foreach($ocArray as $ownership){
                if(!$ownership ==null){
                    DB::table('form_two_owner_category')->insert([
                        'form_two_id'=> $request->form_id,
                        'field_value'=> $ownership,
                    ]);
                }
            }

            if ($devArray != null) {
                $devdeleteresult = DB::table('developer_team')->whereIn('form_two_id', [$id])->delete();
                foreach ($devArray as $dev) {
                    if (!$dev == null) {
                        // dd($dev->name);
                        DB::table('developer_team')->insert([
                            'member_name' => $dev->member_name,
                            'form_two_id' => $id,
                            'member_email' => $dev->member_email
                        ]);
                    }
                }
            }

            //Deleting and updating to user_category table
            $ucArray = [$request->user_category_01,$request->user_category_02,$request->user_category_03,$request->user_category_04, $request->user_category_05];
            $Ucdeleteresult = DB::table('form_two_user_category')->whereIn('form_two_id', [$request->form_id])->delete();
            foreach($ucArray as $user_category){
                if(!$user_category ==null){
                    DB::table('form_two_user_category')->insert([
                        'form_two_id'=> $request->form_id,
                        'field_value'=> $user_category,
                    ]);
                }
            }

            //Deleting and updating to form_one_deliverables table
            $delArray = [$request->deliverables_01, $request->deliverables_02, $request->deliverables_03, $request->deliverables_04, $request->deliverables_05, $request->deliverables_06, $request->deliverables_07];
            $deldeleteresult = DB::table('form_two_deliverables')->whereIn('form_two_id', [$request->form_id])->delete();
            foreach($delArray as $deliverable){
                if(!$deliverable ==null){
                    DB::table('form_two_deliverables')->insert([
                        'form_two_id'=> $request->form_id,
                        'field_value'=> $deliverable,
                    ]);
                }
            }

            //Deleting and updating to form_one_funding_sources table
            $funddeleteresult = DB::table('form_two_funding_source')->whereIn('form_two_id', [$request->form_id])->delete();
            $fundingArray = [$request->funding_source_01, $request->funding_source_02, $request->funding_source_03, $request->funding_source_04];
            foreach($fundingArray as $funding){
                if(!$funding ==null){
                    DB::table('form_two_funding_source')->insert([
                        'form_two_id'=> $request->form_id,
                        'field_value'=> $funding,
                    ]);
                }
            }

            if ($request->status == 1) {

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form approved by Head of Institution."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
            } else if($request->status == 2){

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form rejected by Head of Institution.Please try again."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
            }else {
                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form reverted by Head of Institution.Please try again."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
            }

            return back()->with('success', "Form Submitted Successfully...!")->withInput();
        } else {
            return back()->with('fail', "Something went wrong..!")->withInput();
        }
    }



    public function form_two_without_id(Request $request)
    {
        $devArray = json_decode($request->developer);
        //  dd($request->all());

        $request->validate(
            [
                'HIN' => 'required',
                'institution_type' => 'required',
                'institution_name' => 'required',
                'long' => 'required',
                'lat' => 'required',
                'institution_location' => 'required',
                'system_name' => 'required',
                'focus_area' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'system_category' => 'required',
                'system_challenges' => 'required',
                'version' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'release_year' => 'nullable|date_format:Y',
                'no_of_workers' => 'nullable|integer',
                'no_of_facilities' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'main_scope'=>'required',
                // 'primary_purpose'=>'',
                'project_start_date' => 'nullable|date_format:Y-m-d',
                // 'current_stage'=>'',
                'proposal_intervention' => 'required',
                'proposed_solution' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
                'rationale_of_proposed_solution' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'other_systems' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'data_standards' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'security_standards' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'implementation_place' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'licensing_type' => 'required',
                'ownership' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'user_category' => '',
                'deliverables' => '',
                'code_link' => 'nullable|url|max:255',
                'demo_link' => 'nullable|url|max:255',
                'wiki_link' => 'nullable|url|max:255',
                'development_nature'=>'',
                'software_nature'=>'',
                'funding_source'=>'',
                'development_cost' => 'nullable|regex:/^[0-9,]+$/|string|max:255',
                'conflicts' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'implementation_mechanism' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'training_support' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'investment_partner' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'investor_contact' => 'nullable|numeric|digits:10',
                'investor_email' => 'nullable|email',
                'implementing_partner' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'implementor_contact' => 'nullable|numeric|digits:10',
                'implementor_email' => 'nullable|email',
                // 'applicant_signature'=>'',
                'applicant_name' => 'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'applicant_contact' => 'required|numeric|digits:10',
                'applicant_email' => 'required|email|max:255',
                'applicant_designation' => 'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                // 'nameof_head' => 'required|regex:/^[\pL\s]+$/u|string|max:255',
                'email_of_head' => 'required|email|different:applicant_email',
                // 'designation_of_head' => 'required|regex:/^[\pL\s]+$/u|string|max:255',
                'date' => 'nullable|date_format:Y-m-d|required',
                // 'signed'=>'required',
                'user_agree' => 'required',
                'rationale_of_proposed_solution_file' => 'mimes:docx,pdf|max:5120',
                'licensing_type_file' => 'mimes:docx,pdf|max:5120',
                'owners_category_05' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
                'user_category_05' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255'
            ],
            [
                'HIN.required' => 'The institution Name field is Required',
                'long.required' => 'The Longitude field is Required',
                'lat.required' => 'The Latitude field is Required',
                'focus_area.regex' => 'Health Focus Area field may only contain letters.',
                'system_name.required' => 'Health Information System field is required',
                'system_category.regex' => 'Health System Category field may only contain letters.',
                'system_challenges.regex' => 'Health System Challenges field may only contain letters.',
                'main_scope.regex' => 'Main Scope field may only contain letters.',
                'proposal_intervention.regex' => 'Proposal Intervention field may only contain letters and numbers.',
                'proposed_solution.regex' => 'Proposed Solution field may only contain letters and numbers.',
                'rationale_of_proposed_solution.regex' => 'Rationale of the proposed solution field may only contain letters.',
                'other_systems.regex' => 'Other system field may only contain letters and numbers.',
                'data_standards.regex' => 'Data standards field may only contain letters and numbers.',
                'security_standards.regex' => 'Security standards  field may only contain letters and numbers.',
                'implementation_place.regex' => 'Implementation Place field may only contain letters and numbers.',
                'ownership.regex' => 'Ownership field may only contain letters and numbers.',
                'conflicts.regex' => 'Conflicts Of Interests field may only contain letters and numbers.',
                'implementation_mechanism.regex' => 'Implementation Mechanism field may only contain letters and numbers.',
                'training_support.regex' => 'Training Support field may only contain letters and numbers.',
                'investment_partner.regex' => 'Investment Partner field may only contain letters and numbers.',
                'implementing_partner.regex' => 'Implementing Partner field may only contain letters and numbers.',
                'applicant_name.regex' => 'The applicant name field may only contain letters.',
                'applicant_designation.regex' => 'The applicant designation field may only contain letters.',
                'owners_category_05.max' => 'The owners category may not be greater than 255 characters.',
                'user_category_05.max' => 'The front user category may not be greater than 255 characters.',
                'licensing_type_file.mimes' => 'The file must be a DOCX or PDF.',
                'licensing_type_file.max' => 'The file size must not exceed 5MB.',
                'nameof_head.required' => 'Name of Head of the institution field is required'

            ]
        );

//        $status = DB::table('form_two')->updateOrinsert(
        $id = DB::table('form_two')->insertGetId(
            [
                'form_one_id' => $request->form_one_id,

                'institution_id'    => $request->HIN,
                'institution_type' => $request->institution_type,
                'institution_location' => $request->institution_location,
                'institution_name' => $request->institution_name,
                'Longitude' => $request->long,
                'Latitude' => $request->lat,
                'system_name' => $request->system_name,
                'focus_area' => $request->focus_area,
                'system_category' => $request->system_category,
                'system_challenges' => $request->system_challenges,
                'version' => $request->version,
                'release_year' => $request->release_year,
                'no_of_workers' => $request->no_of_workers,
                'no_of_facilities' => $request->no_of_facilities,
                'main_scope' => $request->main_scope,
                'primary_purpose' => $request->primary_purpose,
                'project_start_date' => $request->project_start_date,
                'current_stage' => $request->current_stage,
                'proposal_intervention' => $request->proposal_intervention,
                'proposed_solution' => $request->proposed_solution,
                'rationale_of_proposed_solution' => $request->rationale_of_proposed_solution,
                'other_systems' => $request->other_systems,
                'data_standards' => $request->data_standards,
                'security_standards' => $request->security_standards,
                'interoperability_standards' => $request->interoperability_standards,
                'implementation_place' => $request->implementation_place,
                'ownership' => $request->ownership,
                'licensing_type' => $request->licensing_type,
                'code_link' => $request->code_link,
                'demo_link' => $request->demo_link,
                'wiki_link' => $request->wiki_link,
                'development_nature' => $request->development_nature,
                'software_nature' => $request->software_nature,
                'development_cost' => $request->development_cost,
                'conflicts' => $request->conflicts,

                'developer_name'    => $request->developer_name,
                'developer_contact' => $request->developer_contact,
                'developer_email' => $request->developer_email,
                'principal_contact' => $request->principal_contact,
                'principal_email' => $request->principal_email,
                'piloting_duration' => $request->piloting_duration,
                'piloted_institution' => $request->piloted_institution,

                'software_architecture' => $request->software_architecture_file,
                'database_structure' => $request->database_structure_file,
                'technical_standards' => $request->techAndinteratibility_file,
                'security_certificates' => $request->security_certificates_file,

                'applicant_signature' => $request-> user_agree,
                // 'user_agree' => $request -> user_agree,
                'applicant_name' => $request->applicant_name,
                'applicant_contact' => $request->applicant_contact,
                'applicant_email' => $request->applicant_email,
                'applicant_designation' => $request->applicant_designation,
                'email_of_head' => $request->email_of_head,
                'date' => $request->date,
                'user_id' => session('user_id'),
                'created_date' => now(),
                'lastupdate' => now()
            ],
        //  dd($request->all())
        );


        if ($id) {
            //  $form_two_data = DB::table('form_two')->where('form_one_id', 1)->first();
            //   $id = $form_two_data->id;

            if ($id) {

                $ocArray = [$request->owners_category_01, $request->owners_category_02, $request->owners_category_03, $request->owners_category_04, $request->owners_category_05];
                foreach ($ocArray as $ownership) {
                    if (!$ownership == null) {
                        DB::table('form_two_owner_category')->insert([
                            'form_two_id' => $id,
                            'field_value' => $ownership,
                        ]);
                    }
                }

                $ucArray = [$request->user_category_01, $request->user_category_02, $request->user_category_03, $request->user_category_04];
                foreach ($ucArray as $user_category) {
                    if (!$user_category == null) {
                        DB::table('form_two_user_category')->insert([
                            'form_two_id' => $id,
                            'field_value' => $user_category,
                        ]);
                    }
                }

                $delArray = [$request->deliverables_01, $request->deliverables_02, $request->deliverables_03, $request->deliverables_04, $request->deliverables_05, $request->deliverables_06, $request->deliverables_07];
                foreach ($delArray as $deliverable) {
                    if (!$deliverable == null) {
                        DB::table('form_two_deliverables')->insert([
                            'form_two_id' => $id,
                            'field_value' => $deliverable,
                        ]);
                    }
                }

                $fundingArray = [$request->funding_source_01, $request->funding_source_02, $request->funding_source_03, $request->funding_source_04];
                foreach ($fundingArray as $funding) {
                    if (!$funding == null) {
                        DB::table('form_two_funding_source')->insert([
                            'form_two_id' => $id,
                            'field_value' => $funding,
                        ]);
                    }
                }


                if ($devArray != null) {
                    $devdeleteresult = DB::table('developer_team')->whereIn('form_two_id', [$id])->delete();
                    foreach ($devArray as $dev) {
                        if (!$dev == null) {
                            // dd($dev->name);
                            DB::table('developer_team')->insert([
                                'member_name' => $dev->member_name,
                                'form_two_id' => $id,
                                'member_email' => $dev->member_email
                            ]);
                        }
                    }
                }

                if ($request->hasFile('software_architecture_file')) {
                    $file1 = $request->file('software_architecture_file');
                    $path1 = "uploads/software_architecture/";
                    $uploaded1 = $file1->move(public_path($path1), 'software_architecture_' . $id . '.' . $file1->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $id,
                        "file_type" => $file1->getClientOriginalExtension(),
                        "file_path" => $path1,
                        "file_name" => 'software_architecture_' . $id . '.' . $file1->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }

                if ($request->hasFile('database_structure_file')) {
                    $file2 = $request->file('database_structure_file');
                    $path2 = "uploads/database_structure/";
                    $uploaded2 = $file2->move(public_path($path2), 'database_structure_' . $id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'database_structure_' . $id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),


                    ]);
                }

                if ($request->hasFile('techAndinteratibility_file')) {
                    $file2 = $request->file('techAndinteratibility_file');
                    $path2 = "uploads/techAndinteratibility/";
                    $uploaded2 = $file2->move(public_path($path2), 'techAndinteratibility_' . $id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'techAndinteratibility_' . $id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),


                    ]);
                }

                if ($request->hasFile('security_certificates_file')) {
                    $file2 = $request->file('security_certificates_file');
                    $path2 = "uploads/security_certificates/";
                    $uploaded2 = $file2->move(public_path($path2), 'security_certificates_' . $id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'security_certificates_' . $id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),


                    ]);
                }

                if ($request->hasFile('rationale_of_proposed_solution_file')) {
                    $file1 = $request->file('rationale_of_proposed_solution_file');
                    $path1 = "uploads/proposed_solution/";
                    $uploaded1 = $file1->move(public_path($path1),'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id"=> $id,
                        "file_type" => $file1->getClientOriginalExtension(),
                        "file_path" => $path1,
                        "file_name" => 'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension(),
                        "upload_time"=> now(),
                    ]);
                }

                if ($request->hasFile('licensing_type_file')) {
                    $file2 = $request->file('licensing_type_file');
                    $path2 = "uploads/licensing_type/";
                    $uploaded2 = $file2->move(public_path($path2),'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id"=> $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension(),
                        "upload_time"=> now(),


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

            Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplicationtwo($details));
            // dd("come1");

            return back()->with('success', "Form Submitted Successfully...!")->withInput();
        } else {
            return back()->with('fail', "Something went wrong..!")->withInput();
        }
    }


    public function load_request_approval_form_moh_two($id)
    {

        $id = $id;

        $form_one_data =  DB::table('form_two')
            ->leftjoin('form_two_file_upload', 'form_two_file_upload.form_two_id', '=', 'form_two.id')
            ->leftjoin('form_two_deliverables', 'form_two_deliverables.form_two_id', '=', 'form_two.id')
            ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
            ->where('form_two.id', $id)
            ->orderBy('form_two_comment.id', 'desc')
            ->select('form_two.*', 'form_two_file_upload.file_path', 'form_two_file_upload.file_name', 'form_two_deliverables.field_value', 'form_two_comment.comment')->first();


//        $form_one_data =  DB::table('form_one')
//            ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
//            ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
//            ->where('form_two.id', $id)
//            ->orderBy('form_two_comment.id', 'desc')
//            ->select('form_one.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_two_comment.comment', 'form_two.*')->first();
      //  dd($form_one_data);

        $form_two_developer = DB::table('developer_team')
            ->leftjoin('form_two', 'form_two.id', '=', 'developer_team.form_two_id')
            ->where('form_two.id', $id)
            ->select('developer_team.*')->get();



        //Form one Owner Category
        $form_one_owner_category = DB::table('form_one_owner_category')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_owner_category.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->where('form_two.id', $id)->get();

        if ($form_one_owner_category->isEmpty()){
            $form_one_owner_category = DB::table('form_two_owner_category')->where('form_two_id', $id)->get();

        }

        if (!($form_one_owner_category == Null)) {
            $owners_category_01 = null;
            $owners_category_02 = null;
            $owners_category_03 = null;
            $owners_category_04 = null;
            $owners_category_05 = null;


            foreach ($form_one_owner_category as $form_one_owner) {
                if ($form_one_owner->field_value == "Local government") {
                    $owners_category_01 = "Local government";
                } else if ($form_one_owner->field_value == "NGO") {
                    $owners_category_02 = "NGO";
                } else if ($form_one_owner->field_value == "Provincial Department of Health Services") {
                    $owners_category_03 = "Provincial Department of Health Services";
                } else if ($form_one_owner->field_value == "Private Organisation") {
                    $owners_category_04 = "Private Organisation";
                } else {
                    $owners_category_05 = $form_one_owner->field_value;
                }
            }

            $ownerCategories = [
                "OwnerCate" => [
                    "owners_category_01" => $owners_category_01,
                    "owners_category_02" => $owners_category_02,
                    "owners_category_03" => $owners_category_03,
                    "owners_category_04" => $owners_category_04,
                    "owners_category_05" => $owners_category_05
                ]
            ];
        }

        //Form one user category
//        $form_one_user_category = DB::table('form_one_user_category')
//            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_user_category.form_one_id')
//            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//            ->where('form_two.id', $id)->get();
        $form_one_user_category = DB::table('form_two_user_category')->where('form_two_id', $id)->get();


        if (!($form_one_user_category == Null)) {

            $user_category_01 = Null;
            $user_category_02 = Null;
            $user_category_03 = Null;
            $user_category_04 = Null;
            $user_category_05 = Null;

            foreach ($form_one_user_category as $user_category) {
                if ($user_category->field_value == "Medical Administrators") {
                    $user_category_01 = "Medical Administrators";
                } else if ($user_category->field_value == "Clinicians") {
                    $user_category_02 = "Clinicians";
                } else if ($user_category->field_value == "Nurses") {
                    $user_category_03 = "Nurses";
                } else if ($user_category->field_value == "Paramedical professions supplementary to medicine") {
                    $user_category_04 = "Paramedical professions supplementary to medicine";
                } else {
                    $user_category_05 = $user_category->field_value;
                }
            }

            $userCategories = [
                "UserCate" => [
                    "user_category_01" => $user_category_01,
                    "user_category_02" => $user_category_02,
                    "user_category_03" => $user_category_03,
                    "user_category_04" => $user_category_04,
                    "user_category_05" => $user_category_05
                ]
            ];
        }

        //form 1 deliverables

        $form_one_deliverables = DB::table('form_one_deliverables')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_deliverables.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->where('form_two.id', $id)->get();

        if ($form_one_deliverables->isEmpty()){
            $form_one_deliverables = DB::table('form_two_deliverables')->where('form_two_id', $id)->get();
        }

        if (!($form_one_deliverables == Null)) {
            $deliverables_01 = Null;
            $deliverables_02 = Null;
            $deliverables_03 = Null;
            $deliverables_04 = Null;
            $deliverables_05 = Null;
            $deliverables_06 = Null;
            $deliverables_07 = Null;

            foreach ($form_one_deliverables as $deliverable) {
                if ($deliverable->field_value == 'Executable software') {
                    $deliverables_01 = $deliverable->field_value;
                } else if ($deliverable->field_value == 'Licences') {
                    $deliverables_02 = $deliverable->field_value;
                } else if ($deliverable->field_value == 'User Manual (for front end uses)') {
                    $deliverables_03 = $deliverable->field_value;
                } else if ($deliverable->field_value == 'Development Guide') {
                    $deliverables_04 = $deliverable->field_value;
                } else if ($deliverable->field_value == 'Technical Manual') {
                    $deliverables_05 = $deliverable->field_value;
                } else if ($deliverable->field_value == 'Sustainability Plan') {
                    $deliverables_06 = $deliverable->field_value;
                } else if ($deliverable->field_value == 'Source Code') {
                    $deliverables_07 = $deliverable->field_value;
                }
            }

            $deliverables = [
                "deliverable" => [
                    "deliverables_01" => $deliverables_01,
                    "deliverables_02" => $deliverables_02,
                    "deliverables_03" => $deliverables_03,
                    "deliverables_04" => $deliverables_04,
                    "deliverables_05" => $deliverables_05,
                    "deliverables_06" => $deliverables_06,
                    "deliverables_07" => $deliverables_07
                ]
            ];
        }

        //form one funding sources

        $form_one_funding_sources = DB::table('form_one_funding_source')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_funding_source.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->where('form_two.id', $id)->get();

        if ($form_one_funding_sources->isEmpty()){
            $form_one_funding_sources = DB::table('form_two_funding_source')->where('form_two_id', $id)->get();
        }

        if (!($form_one_funding_sources == Null)) {
            $funding_source_01 = Null;
            $funding_source_02 = Null;
            $funding_source_03 = Null;
            $funding_source_04 = Null;

            foreach ($form_one_funding_sources as $funding) {
                if ($funding->field_value == 'GoSL') {
                    $funding_source_01 = $funding->field_value;
                } else if ($funding->field_value == 'UN body') {
                    $funding_source_02 = $funding->field_value;
                } else if ($funding->field_value == 'Private institute') {
                    $funding_source_03 = $funding->field_value;
                } else if ($funding->field_value == 'Other') {
                    $funding_source_04 = $funding->field_value;
                }
            }

            $funding_sources = [
                "source" => [
                    "funding_source_01" => $funding_source_01,
                    "funding_source_02" => $funding_source_02,
                    "funding_source_03" => $funding_source_03,
                    "funding_source_04" => $funding_source_04
                ]
            ];
        }


        //Get Files
        $AllFiles = DB::table('form_one_file_upload')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_file_upload.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->where('form_two.id', $id)->get();


        if (!($AllFiles == Null)) {
            $licenFile = Null;
            $licenFilePath = Null;
            $proposedSolutionFile = Null;
            $proposedSolutionFilePath = Null;

            foreach ($AllFiles as $file) {
                if ($file->file_path == 'uploads/proposed_solution/') {
                    $proposedSolutionFile = $file->file_name;
                    $proposedSolutionFilePath =  "proposed_solution";
                } else if ($file->file_path == 'uploads/licensing_type/') {
                    $licenFile = $file->file_name;
                    $licenFilePath = "licensing_type";
                }
            }

            $allFiles = [
                "files" => [
                    "licenFile" => $licenFile,
                    "proposedSolutionFile" => $proposedSolutionFile,
                    "licenFilePath" => $licenFilePath,
                    "proposedSolutionFilePath" => $proposedSolutionFilePath
                ]
            ];
        }

        $AllFiles2 = DB::table('form_two_file_upload')
            ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
            ->where('form_two.id', $id)->get();
      //  dd($AllFiles2);

        if (!($AllFiles2 == Null)) {
            $software_architectureFile = Null;
            $software_architecturePath = Null;
            $database_structureFile = Null;
            $database_structurePath = Null;
            $technical_standardsFile = Null;
            $technical_standardsPath = Null;
            $security_certificatesFile = Null;
            $security_certificatesPath = Null;
            $proposedSolutionFile = Null;
            $proposedSolutionFilePath = Null;
            $licenFile = Null;
            $licenFilePath = Null;


            foreach ($AllFiles2 as $file) {
                if ($file->file_path == 'uploads/software_architecture/') {
                    $software_architectureFile = $file->file_name;
                    $software_architecturePath =  "software_architecture";
                } else if ($file->file_path == 'uploads/database_structure/') {
                    $database_structureFile = $file->file_name;
                    $database_structurePath = "database_structure";
                } else if ($file->file_path == 'uploads/techAndinteratibility/') {
                    $technical_standardsFile = $file->file_name;
                    $technical_standardsPath = "techAndinteratibility";
                } else if ($file->file_path == 'uploads/security_certificates/') {
                    $security_certificatesFile = $file->file_name;
                    $security_certificatesPath = "security_certificates";
                }else if($file->file_path == 'uploads/proposed_solution/'){
                    $proposedSolutionFile = $file->file_name;
                    $proposedSolutionFilePath = "proposedSolutionFile";
                }else if($file->file_path == 'uploads/licensing_type/'){
                    $licenFile = $file->file_name;
                    $licenFilePath = "proposedSolutionFile";
                }
            }

            $allFiles2 = [
                "files" => [
                    "software_architectureFile" => $software_architectureFile,
                    "database_structureFile" => $database_structureFile,
                    "technical_standardsFile" => $technical_standardsFile,
                    "security_certificatesFile" => $security_certificatesFile,
                    "proposedSolutionFile" => $proposedSolutionFile,
                    "licenFile" => $licenFile,
                    "software_architecturePath" => $software_architecturePath,
                    "database_structurePath" => $database_structurePath,
                    "technical_standardsPath" => $technical_standardsPath,
                    "security_certificatesPath" => $security_certificatesPath,
                    "proposedSolutionFile" => $proposedSolutionFilePath,
                    "licenFile" => $licenFilePath,
                ]
            ];
          //  dd($allFiles2);
        }

       //  dd($form_one_data);

        // DB::table('form_one')->where('id', $id)->get();

        $digital_health_interventions = DB::select('SELECT * FROM digital_health_interventions');
        $health_system_challenge = DB::select('SELECT * FROM health_system_challenge');

        return view('form_two_pending_moh', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles', 'allFiles2', 'form_two_developer','digital_health_interventions','health_system_challenge'));
    }

    public function form_two_approval_moh(Request $request)
    {
        // dd($request->all());
        $devArray = json_decode($request->developer);

        $request->validate([
            'licensing_type_file_new'=> 'mimes:docx,pdf|max:5120',
            'rationale_of_proposed_solution_file_new'=> 'mimes:docx,pdf|max:5120',

            'applicant_name' => 'required|regex:/^[\pL\s,.]+$/u|string|max:255',
            'applicant_contact' => 'required|numeric|digits:10',
            'applicant_email' => 'required|email|max:255',
            'applicant_designation' => 'required|regex:/^[\pL\s,.]+$/u|string|max:255',
            'email_of_head' => 'required|email|different:applicant_email||regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'date' => 'nullable|date_format:Y-m-d|required',

            'form_id' => 'required',
            'name_of_head' => 'required|regex:/^[\pL\s,.]+$/u|string|max:50',
            'designation_of_head' => 'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',
            'comments_of_head'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'proposal_intervention'=>'required',
            'approve_revert_date' => 'date_format:Y-m-d|required',
            // 'signed' => 'required',
            // 'status' => 'required',
            'code_link' => 'nullable|url|max:255',
            'demo_link' => 'nullable|url|max:255',
            'wiki_link' => 'nullable|url|max:255',

            'moh_status' => 'required',
            'moh_updated' =>  'required',

//            'HIN' => 'required',
//            'institution_type' => 'required',
//            'institution_name' => 'required',
            'long' => 'required',
            'lat' => 'required',
//            'institution_location' => 'required',
            'system_name' => 'required',
            'focus_area' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category' => 'required',
            'system_challenges' => 'required',
            'version' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year' => 'nullable|date_format:Y',
            'no_of_workers' => 'nullable|integer',
            'no_of_facilities' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'project_start_date' => 'nullable|date_format:Y-m-d',
            'rationale_of_proposed_solution' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'other_systems' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'data_standards' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'security_standards' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_place' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'licensing_type' => 'required',
            'ownership' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category' => '',
            'deliverables' => '',
            'development_nature'=>'',
            'software_nature'=>'',
            'funding_source'=>'',
            'development_cost' => 'nullable|regex:/^[0-9,]+$/|string|max:255',
            'conflicts' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_mechanism' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'training_support' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investment_partner' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investor_contact' => 'nullable|numeric|digits:10',
            'investor_email' => 'nullable|email',
            'implementing_partner' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementor_contact' => 'nullable|numeric|digits:10',
            'implementor_email' => 'nullable|email',
            'rationale_of_proposed_solution_file' => 'mimes:docx,pdf|max:5120',
            'licensing_type_file' => 'mimes:docx,pdf|max:5120',
            'owners_category_05' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category_05' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255'
        ]);

        $id = $request->form_id;

        $result = DB::table('form_two')
            ->where('id', $id)
            ->update([

                //new
                'focus_area' => $request->focus_area,
                'system_category' => $request->system_category,
                'system_challenges'=>$request->system_challenges,
                'version' => $request->version,
                'release_year' => $request->release_year,
                'no_of_workers' => $request->no_of_workers,
                'no_of_facilities' => $request->no_of_facilities,
                'main_scope' => $request->main_scope,
                'primary_purpose' => $request->primary_purpose,
                'project_start_date' => $request->project_start_date,
                'current_stage' => $request->current_stage,
                'proposal_intervention' => $request->proposal_intervention,
                'proposed_solution' => $request->proposed_solution,
                'rationale_of_proposed_solution' => $request->rationale_of_proposed_solution,
                'other_systems' => $request->other_systems,
                'data_standards' => $request->data_standards,
                'security_standards' => $request->security_standards,
                'interoperability_standards' => $request->interoperability_standards,
                'implementation_place' => $request->implementation_place,
                'ownership' => $request->ownership,
                'licensing_type' => $request->licensing_type,
                'code_link' => $request->code_link,
                'demo_link' => $request->demo_link,
                'wiki_link' => $request->wiki_link,
                'development_nature' => $request->development_nature,
                'software_nature' => $request->software_nature,
                'development_cost' => $request->development_cost,
                'conflicts' => $request->conflicts,

                'developer_name'    => $request->developer_name,
                'developer_contact' => $request->developer_contact,
                'developer_email' => $request->developer_email,
                'principal_contact' => $request->principal_contact,
                'principal_email' => $request->principal_email,
                'piloting_duration' => $request->piloting_duration,
                'piloted_institution' => $request->piloted_institution,

                'applicant_name' => $request->applicant_name,
                'applicant_contact' => $request->applicant_contact,
                'applicant_email' => $request->applicant_email,
                'applicant_designation' => $request->applicant_designation,
                'email_of_head' => $request->email_of_head,
                'date' => $request->date,

                // Already exist
                'lastupdate_user' => session('user_id'),
                'moh_status' => $request->moh_status,
                'moh_updated' => now()
            ]);

        if ($request->hasFile('licensing_type_file_new')){
            // dd("licensing file attached");
            $file2 = $request->file('licensing_type_file_new');
            $path2 = "uploads/licensing_type/";
            $uploaded2 = $file2->move(public_path($path2),'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id"=> $id,
                "file_type" => $file2->getClientOriginalExtension(),
                "file_path" => $path2,
                "file_name" => 'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension(),
                "upload_time"=> now(),


            ]);

        }
        if ($request->hasFile('rationale_of_proposed_solution_file_new')) {
            $file1 = $request->file('rationale_of_proposed_solution_file_new');
            $path1 = "uploads/proposed_solution/";
            $uploaded1 = $file1->move(public_path($path1),'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id"=> $id,
                "file_type" => $file1->getClientOriginalExtension(),
                "file_path" => $path1,
                "file_name" => 'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension(),
                "upload_time"=> now(),
            ]);
        }

        if ($request->hasFile('software_architecture_file')) {
            $file1 = $request->file('software_architecture_file');
            $path1 = "uploads/software_architecture/";
            $uploaded1 = $file1->move(public_path($path1), 'software_architecture_' . $id . '.' . $file1->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id" => $id,
                "file_type" => $file1->getClientOriginalExtension(),
                "file_path" => $path1,
                "file_name" => 'software_architecture_' . $id . '.' . $file1->getClientOriginalExtension(),
                "upload_time" => now(),
            ]);
        }

        if ($request->hasFile('database_structure_file')) {
            $file2 = $request->file('database_structure_file');
            $path2 = "uploads/database_structure/";
            $uploaded2 = $file2->move(public_path($path2), 'database_structure_' . $id . '.' . $file2->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id" => $id,
                "file_type" => $file2->getClientOriginalExtension(),
                "file_path" => $path2,
                "file_name" => 'database_structure_' . $id . '.' . $file2->getClientOriginalExtension(),
                "upload_time" => now(),


            ]);
        }

        if ($request->hasFile('techAndinteratibility_file')) {
            $file2 = $request->file('techAndinteratibility_file');
            $path2 = "uploads/techAndinteratibility/";
            $uploaded2 = $file2->move(public_path($path2), 'techAndinteratibility_' . $id . '.' . $file2->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id" => $id,
                "file_type" => $file2->getClientOriginalExtension(),
                "file_path" => $path2,
                "file_name" => 'techAndinteratibility_' . $id . '.' . $file2->getClientOriginalExtension(),
                "upload_time" => now(),


            ]);
        }

        if ($request->hasFile('security_certificates_file')) {
            $file2 = $request->file('security_certificates_file');
            $path2 = "uploads/security_certificates/";
            $uploaded2 = $file2->move(public_path($path2), 'security_certificates_' . $id . '.' . $file2->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id" => $id,
                "file_type" => $file2->getClientOriginalExtension(),
                "file_path" => $path2,
                "file_name" => 'security_certificates_' . $id . '.' . $file2->getClientOriginalExtension(),
                "upload_time" => now(),


            ]);
        }

        if ($result) {

            //Deleting and updating to form_one_owner_category table
            $ocArray = [$request->owners_category_01,$request->owners_category_02,$request->owners_category_03,$request->owners_category_04,$request->owners_category_05];

            $Ocdeleteresult = DB::table('form_two_owner_category')->whereIn('form_two_id', [$request->form_id])->delete();
            foreach($ocArray as $ownership){
                if(!$ownership ==null){
                    DB::table('form_two_owner_category')->insert([
                        'form_two_id'=> $request->form_id,
                        'field_value'=> $ownership,
                    ]);
                }
            }

            if ($devArray != null) {
                $devdeleteresult = DB::table('developer_team')->whereIn('form_two_id', [$id])->delete();
                foreach ($devArray as $dev) {
                    if (!$dev == null) {
                        // dd($dev->name);
                        DB::table('developer_team')->insert([
                            'member_name' => $dev->member_name,
                            'form_two_id' => $id,
                            'member_email' => $dev->member_email
                        ]);
                    }
                }
            }

            //Deleting and updating to user_category table
            $ucArray = [$request->user_category_01,$request->user_category_02,$request->user_category_03,$request->user_category_04, $request->user_category_05];
            $Ucdeleteresult = DB::table('form_two_user_category')->whereIn('form_two_id', [$request->form_id])->delete();
            foreach($ucArray as $user_category){
                if(!$user_category ==null){
                    DB::table('form_two_user_category')->insert([
                        'form_two_id'=> $request->form_id,
                        'field_value'=> $user_category,
                    ]);
                }
            }

            //Deleting and updating to form_one_deliverables table
            $delArray = [$request->deliverables_01, $request->deliverables_02, $request->deliverables_03, $request->deliverables_04, $request->deliverables_05, $request->deliverables_06, $request->deliverables_07];
            $deldeleteresult = DB::table('form_two_deliverables')->whereIn('form_two_id', [$request->form_id])->delete();
            foreach($delArray as $deliverable){
                if(!$deliverable ==null){
                    DB::table('form_two_deliverables')->insert([
                        'form_two_id'=> $request->form_id,
                        'field_value'=> $deliverable,
                    ]);
                }
            }

            //Deleting and updating to form_one_funding_sources table
            $funddeleteresult = DB::table('form_two_funding_source')->whereIn('form_two_id', [$request->form_id])->delete();
            $fundingArray = [$request->funding_source_01, $request->funding_source_02, $request->funding_source_03, $request->funding_source_04];
            foreach($fundingArray as $funding){
                if(!$funding ==null){
                    DB::table('form_two_funding_source')->insert([
                        'form_two_id'=> $request->form_id,
                        'field_value'=> $funding,
                    ]);
                }
            }

            if ($request->moh_status == 1) {

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form approved by Ministry of Health.
                        Please continue next level approval process through system"
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
                Mail::to($request->email_of_head)->send(new \App\Mail\ApplicationStatus($details));
            } else if ($request->moh_status == 2){

                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form rejected by Ministry of Health."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
                Mail::to($request->email_of_head)->send(new \App\Mail\ApplicationStatus($details));
            } else {
                $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form reverted by Ministry of Health.
                        Please try again."
                ];

                Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
                Mail::to($request->email_of_head)->send(new \App\Mail\ApplicationStatus($details));
            }

            return back()->with('success', "Form Submitted Successfully...!")->withInput();
        } else {
            return back()->with('fail', "Something went wrong..!")->withInput();
        }
    }

    //Form two Update
    public function form_two_edit(Request $request)
    {
     //   dd($request->all());

        $devArray = json_decode($request->developer);
      //  dd($devArray);
        $id = $request->form_id;
        $request->validate([
            'applicant_signature' => '',
            'applicant_name' => 'required',
            'applicant_contact' => 'required|numeric|digits:10',
            'applicant_email' => 'required|email',
            'applicant_designation' => 'required',
            'email_of_head' => 'required|email',
            'date' => 'date_format:Y-m-d|required',
            'user_agree' => 'required',
            'licensing_type_file_new'=> 'mimes:docx,pdf|max:5120',
            'rationale_of_proposed_solution_file_new'=> 'mimes:docx,pdf|max:5120',
            'security_certificates_file_new' => 'mimes:docx,pdf|max:5120',
            'technical_standards_file_new' => 'mimes:docx,pdf|max:5120',
            'database_structure_new_file' => 'mimes:docx,pdf|max:5120',
            'software_architecture_new_file' => 'mimes:docx,pdf|max:5120',
            'code_link' => 'nullable|url|max:255',
            'demo_link' => 'nullable|url|max:255',
            'wiki_link' => 'nullable|url|max:255',
            'proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'proposal_intervention'=>'required',

            // missing validations
            'system_name' => 'required',
            'focus_area' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category' => 'required',
            'system_challenges' => 'required',
            'version' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year' => 'nullable|date_format:Y',
            'no_of_workers' => 'nullable|integer',
            'no_of_facilities' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'project_start_date' => 'nullable|date_format:Y-m-d',
            'rationale_of_proposed_solution' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'other_systems' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'data_standards' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'security_standards' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_place' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'licensing_type' => 'required',
            'ownership' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category' => '',
            'deliverables' => '',
            'development_nature'=>'',
            'software_nature'=>'',
            'funding_source'=>'',
            'development_cost' => 'nullable|regex:/^[0-9,]+$/|string|max:255',
            'conflicts' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_mechanism' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'training_support' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investment_partner' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investor_contact' => 'nullable|numeric|digits:10',
            'investor_email' => 'nullable|email',
            'implementing_partner' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementor_contact' => 'nullable|numeric|digits:10',
            'implementor_email' => 'nullable|email',
            'rationale_of_proposed_solution_file' => 'mimes:docx,pdf|max:5120',
            'licensing_type_file' => 'mimes:docx,pdf|max:5120',
            'owners_category_05' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category_05' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255'
        ]);

        $data = array();
        //  dd($request->developer_contact);
        // new
        $data['system_name'] = $request->system_name;
        $data['focus_area'] = $request->focus_area;
        $data['system_category'] = $request->system_category;
        $data['system_challenges'] = $request->system_challenges;
        $data['version'] = $request->version;
        $data['release_year'] = $request->release_year;
        $data['no_of_workers'] = $request->no_of_workers;
        $data['no_of_facilities']= $request->no_of_facilities;
        $data['main_scope'] = $request->main_scope;
        $data['primary_purpose'] = $request->primary_purpose;
        $data['project_start_date'] = $request->project_start_date;
        $data['current_stage'] = $request->current_stage;
        $data['proposal_intervention'] = $request->proposal_intervention;
        $data['proposed_solution'] = $request->proposed_solution;
        $data['rationale_of_proposed_solution'] = $request->rationale_of_proposed_solution;
        $data['other_systems'] = $request->other_systems;
        //  $data['data_standards'] = $request->data_standards;
        $data['security_standards'] = $request->security_standards;
        $data['interoperability_standards'] = $request->interoperability_standards;
        $data['implementation_place'] = $request->implementation_place;
        $data['licensing_type'] = $request->licensing_type;
        $data['ownership'] = $request->ownership;
        $data['code_link'] = $request->code_link;
        $data['demo_link'] = $request->demo_link;
        $data['wiki_link'] = $request->wiki_link;
        $data['development_nature'] = $request->development_nature;
        $data['software_nature'] = $request->software_nature;
        $data['development_cost'] = $request->development_cost;
        $data['conflicts'] = $request->conflicts;


        // already exist
        $data['developer_name'] = $request->developer_name;
        $data['developer_contact'] = $request->developer_contact;
        $data['developer_email'] = $request->developer_email;
        $data['principal_contact'] = $request->principal_contact;
        $data['principal_email'] = $request->principal_email;
        $data['piloting_duration'] = $request->piloting_duration;
        $data['piloted_institution'] = $request->piloted_institution;
        $data['applicant_name'] = $request->applicant_name;
        $data['applicant_contact'] = $request->applicant_contact;
        $data['applicant_designation'] = $request->applicant_designation;
        $data['email_of_head'] = $request->email_of_head;
        $data['applicant_signature'] = $request->signed;
        $data['date'] = $request->date;
        $data['status'] = NULL;
        $data['moh_status'] = NULL;

        //dd($data);

        if ($request->hasFile('licensing_type_file_new')){
            // dd("licensing file attached");
            $file2 = $request->file('licensing_type_file_new');
            $path2 = "uploads/licensing_type/";
            $uploaded2 = $file2->move(public_path($path2),'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id"=> $id,
                "file_type" => $file2->getClientOriginalExtension(),
                "file_path" => $path2,
                "file_name" => 'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension(),
                "upload_time"=> now(),


            ]);

        }
        if ($request->hasFile('rationale_of_proposed_solution_file_new')) {
            $file1 = $request->file('rationale_of_proposed_solution_file_new');
            $path1 = "uploads/proposed_solution/";
            $uploaded1 = $file1->move(public_path($path1),'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension());

            DB::table('form_two_file_upload')->insert([
                "form_two_id"=> $id,
                "file_type" => $file1->getClientOriginalExtension(),
                "file_path" => $path1,
                "file_name" => 'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension(),
                "upload_time"=> now(),
            ]);
        }

        if ($devArray != null) {
            $devdeleteresult = DB::table('developer_team')->whereIn('form_two_id', [$id])->delete();
            foreach ($devArray as $dev) {
                if (!$dev == null) {
                    // dd($dev->name);
                    DB::table('developer_team')->insert([
                        'member_name' => $dev->member_name,
                        'form_two_id' => $id,
                        'member_email' => $dev->member_email
                    ]);
                }
            }
        }


        // check if there are new files
        if ($request->hasFile('software_architecture_new_file') || $request->hasFile('database_structure_new_file') || $request->hasFile('technical_standards_file_new') || $request->hasFile('security_certificates_file_new')) {

            //get already exist files from database
            $AllFiles = DB::table('form_two_file_upload')->where('form_two_id', $request->form_id)->get();

            if (!($AllFiles == Null)) {
                $software_architectureFile = Null;
                $software_architecturePath = Null;
                $database_structureFile = Null;
                $database_structurePath = Null;
                $technical_standardsFile = Null;
                $technical_standardsPath = Null;
                $security_certificatesFile = Null;
                $security_certificatesPath = Null;

                foreach ($AllFiles as $file) {
                    if ($file->file_path == 'uploads/software_architecture/') {
                        $software_architectureFile = $file->file_name;
                        $software_architecturePath =  "software_architecture";
                    } else if ($file->file_path == 'uploads/database_structure/') {
                        $database_structureFile = $file->file_name;
                        $database_structurePath = "database_structure";
                    } else if ($file->file_path == 'uploads/techAndinteratibility/') {
                        $technical_standardsFile = $file->file_name;
                        $technical_standardsPath = "techAndinteratibility";
                    } else if ($file->file_path == 'uploads/security_certificates/') {
                        $security_certificatesFile = $file->file_name;
                        $security_certificatesPath = "security_certificates";
                    }
                }

                //create array with file names and file paths
                $allFiles = [
                    "files" => [
                        "software_architectureFile" => $software_architectureFile,
                        "software_architecturePath" => $software_architecturePath,
                        "database_structureFile" => $database_structureFile,
                        "database_structurePath" => $database_structurePath,
                        "technical_standardsFile" => $technical_standardsFile,
                        "technical_standardsPath" => $technical_standardsPath,
                        "security_certificatesFile" => $security_certificatesFile,
                        "security_certificatesPath" => $security_certificatesPath,
                    ]
                ];
            }

            if ($request->hasFile('software_architecture_new_file')) {
                if ($allFiles['files']['software_architectureFile']) {
                    //if already exist file get its public path
                    $oldfile = public_path('uploads' . "\\" . $allFiles['files']['software_architectureFile'] . "\\" . $allFiles['files']['software_architectureFile']);
                    //delete alredy exists file
                    if (File::exists($oldfile)) {
                        File::delete($oldfile);
                    }

                    //delete that record from database
                    $software_architecturedeleteresult = DB::table('form_two_file_upload')->whereIn('file_name', [$allFiles['files']['software_architectureFile']])->delete();

                    //get new file and update
                    $file2 = $request->file('software_architecture_new_file');
                    $path2 = "uploads/software_architecture/";
                    $uploaded2 = $file2->move(public_path($path2), 'software_architecture_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'software_architecture_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                } else {
                    //there are no any exist file normally add file to public_path al well as database
                    $file2 = $request->file('software_architecture_new_file');
                    $path2 = "uploads/software_architecture/";
                    $uploaded2 = $file2->move(public_path($path2), 'software_architecture_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'software_architecture_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }
            }

            if ($request->hasFile('database_structure_new_file')) {
                if ($allFiles['files']['database_structureFile']) {
                    //if already exist file get its public path
                    $oldfile = public_path('uploads' . "\\" . $allFiles['files']['database_structureFile'] . "\\" . $allFiles['files']['database_structureFile']);
                    //delete alredy exists file
                    if (File::exists($oldfile)) {
                        File::delete($oldfile);
                    }

                    //delete that record from database
                    $software_architecturedeleteresult = DB::table('form_two_file_upload')->whereIn('file_name', [$allFiles['files']['database_structureFile']])->delete();

                    //get new file and update
                    $file2 = $request->file('database_structure_new_file');
                    $path2 = "uploads/database_structure/";
                    $uploaded2 = $file2->move(public_path($path2), 'database_structure_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'database_structure_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                } else {
                    //there are no any exist file normally add file to public_path al well as database
                    $file2 = $request->file('database_structure_new_file');
                    $path2 = "uploads/database_structure/";
                    $uploaded2 = $file2->move(public_path($path2), 'database_structure_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'database_structure_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }
            }

            if ($request->hasFile('technical_standards_file_new')) {
                if ($allFiles['files']['technical_standardsFile']) {
                    //if already exist file get its public path
                    $oldfile = public_path('uploads' . "\\" . $allFiles['files']['technical_standardsFile'] . "\\" . $allFiles['files']['technical_standardsFile']);
                    //delete alredy exists file
                    if (File::exists($oldfile)) {
                        File::delete($oldfile);
                    }

                    //delete that record from database
                    $software_architecturedeleteresult = DB::table('form_two_file_upload')->whereIn('file_name', [$allFiles['files']['technical_standardsFile']])->delete();

                    //get new file and update
                    $file2 = $request->file('technical_standards_file_new');
                    $path2 = "uploads/techAndinteratibility/";
                    $uploaded2 = $file2->move(public_path($path2), 'techAndinteratibility_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'techAndinteratibility_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                } else {
                    //there are no any exist file normally add file to public_path al well as database
                    $file2 = $request->file('technical_standards_file_new');
                    $path2 = "uploads/techAndinteratibility/";
                    $uploaded2 = $file2->move(public_path($path2), 'techAndinteratibility_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'techAndinteratibility_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }
            }

            if ($request->hasFile('security_certificates_file_new')) {
                if ($allFiles['files']['security_certificatesFile']) {
                    //if already exist file get its public path
                    $oldfile = public_path('uploads' . "\\" . $allFiles['files']['security_certificatesFile'] . "\\" . $allFiles['files']['security_certificatesFile']);
                    //delete alredy exists file
                    if (File::exists($oldfile)) {
                        File::delete($oldfile);
                    }

                    //delete that record from database
                    $software_architecturedeleteresult = DB::table('form_two_file_upload')->whereIn('file_name', [$allFiles['files']['security_certificatesFile']])->delete();

                    //get new file and update
                    $file2 = $request->file('security_certificates_file_new');
                    $path2 = "uploads/security_certificates/";
                    $uploaded2 = $file2->move(public_path($path2), 'security_certificates_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'security_certificates_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                } else {
                    //there are no any exist file normally add file to public_path al well as database
                    $file2 = $request->file('security_certificates_file_new');
                    $path2 = "uploads/security_certificates/";
                    $uploaded2 = $file2->move(public_path($path2), 'security_certificates_' . $request->form_id . '.' . $file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id" => $request->form_id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'security_certificates_' . $request->form_id . '.' . $file2->getClientOriginalExtension(),
                        "upload_time" => now(),
                    ]);
                }
            }
        }
        $id = $request->form_id;

        //Update genaral elements
        $result = DB::table('form_two')
            ->where('id', '=', $request->form_id)
            ->update($data);

        //Deleting and updating to form_one_owner_category table
        $ocArray = [$request->owners_category_01,$request->owners_category_02,$request->owners_category_03,$request->owners_category_04,$request->owners_category_05];

        $Ocdeleteresult = DB::table('form_two_owner_category')->whereIn('form_two_id', [$request->form_id])->delete();
        foreach($ocArray as $ownership){
            if(!$ownership ==null){
                DB::table('form_two_owner_category')->insert([
                    'form_two_id'=> $request->form_id,
                    'field_value'=> $ownership,
                ]);
            }
        }

        //Deleting and updating to user_category table
        $ucArray = [$request->user_category_01,$request->user_category_02,$request->user_category_03,$request->user_category_04, $request->user_category_05];
        $Ucdeleteresult = DB::table('form_two_user_category')->whereIn('form_two_id', [$request->form_id])->delete();
        foreach($ucArray as $user_category){
            if(!$user_category ==null){
                DB::table('form_two_user_category')->insert([
                    'form_two_id'=> $request->form_id,
                    'field_value'=> $user_category,
                ]);
            }
        }

        //Deleting and updating to form_one_deliverables table
        $delArray = [$request->deliverables_01, $request->deliverables_02, $request->deliverables_03, $request->deliverables_04, $request->deliverables_05, $request->deliverables_06, $request->deliverables_07];
        $deldeleteresult = DB::table('form_two_deliverables')->whereIn('form_two_id', [$request->form_id])->delete();
        foreach($delArray as $deliverable){
            if(!$deliverable ==null){
                DB::table('form_two_deliverables')->insert([
                    'form_two_id'=> $request->form_id,
                    'field_value'=> $deliverable,
                ]);
            }
        }

        //Deleting and updating to form_one_funding_sources table
        $funddeleteresult = DB::table('form_two_funding_source')->whereIn('form_two_id', [$request->form_id])->delete();
        $fundingArray = [$request->funding_source_01, $request->funding_source_02, $request->funding_source_03, $request->funding_source_04];
        foreach($fundingArray as $funding){
            if(!$funding ==null){
                DB::table('form_two_funding_source')->insert([
                    'form_two_id'=> $request->form_id,
                    'field_value'=> $funding,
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
            'token' => $token,
            'institution' => $institution
        ];

        Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplicationtwo($details));

        return back()->with('success', "Form Submitted Successfully...!")->withInput();
    }

    public function checkInstitution(Request $request)
    {
        //dd("hh");
        $institutionId = $request->input('institutionId');
        $systemName = $request->input('systemName');

        $check = DB::table('form_two')
            ->where('institution_id', $institutionId)
            ->where('system_name', $systemName )->exists();

        if ($check)
        {
            $exists = DB::table('form_two')
                ->where('institution_id', $institutionId)
                ->where('system_name', $systemName )
                ->where(function ($query) {
                    $query->where('status', 2)
                        ->orWhere('moh_status', 2);
                })->exists();

            if ($exists)
            {
                return response()->json(['exists' => true]);
            }else {
                return response()->json(['exists' => false]);
            }

        }else {
            return response()->json(['exists' => true]);
        }
    }

    public function checkFormOne(Request $request)
    {
        //dd("hh");
        $institutionId = $request->input('institutionId');
        $systemName = $request->input('systemName');

        // $exists = Institution::where('institution_id', $institutionId)->exists();
        $exists = DB::table('form_one')->where('institution_id', $institutionId)->where('system_name', $systemName)->exists();

        if ($exists){
            //   $formOneId = DB::table('form_one')->where()
            $formOneId = DB::table('form_one')->where('institution_id', $institutionId)
                ->where('system_name', $systemName)->value('id');

            return response()->json(['form_one_id' => $formOneId, 'exists' => $exists]);

        }else{
            return response()->json(['exists' => $exists]);
        }

    }

    public function updatePublish(Request $request)
    {
        $form_two_id = $request->input('form_two_id');
        $status = $request->input('publish_status');
        $applicant_email = $request->input('applicant_email');
        $head_of_email = $request->input('head_of_email');

        $updatePublish = DB::table('form_two')->where('id', $form_two_id)->update(['publish_status' => $status]);

        if ($updatePublish){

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

    public function checkFormOneID(Request $request)
    {
        //dd("hh");
        $formOneId = $request->input('formOneId');


        $check = DB::table('form_two')
            ->where('form_one_id', $formOneId )->exists();

        if ($check)
        {
            return response()->json(['exists' => true]);

        }else {
            return response()->json(['exists' => false]);
        }
    }

    public function getFormTwoData(Request $request)
    {
        $form_one_id = $request->input('formOneId');

        $formTwoData = DB::table('form_two')->where('form_one_id', $form_one_id)->first();

        if ($formTwoData){

            return response()->json(['formTwoData' => $formTwoData]);
        }
    }

    public function getFormOneDataToCheck(Request $request)
    {
        $form_one_id = $request->input('formOneId');

//        $formTwoData = DB::table('form_two')->where('form_one_id', $form_one_id)->first();
        $formOneData = DB::table('form_one')->where('id', $form_one_id)->first();

        if ($formOneData){

            return response()->json(['formOneData' => $formOneData]);
        }
    }

}
