<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use File;
use Response;

class FormOneController extends Controller
{
    public function form_one(Request $request){
       // dd($request->all());

        $request->validate([
            'HIN' => 'required',
            'institution_type' => 'required',
            'institution_name' => 'required',
            'long' => 'required',
            'lat' => 'required',
            // 'institution_location' => 'required',
            'system_name'=>'required',
            'focus_area'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category'=>'required',
            'system_challenges'=>'required',
            'version'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year'=>'nullable|date_format:Y',
            'no_of_workers'=>'nullable|integer',
            'no_of_facilities'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'primary_purpose'=>'',
            'project_start_date'=>'nullable|date_format:Y-m-d',
            'current_stage'=>'',
            'proposal_intervention'=>'required',
            'proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'rationale_of_proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'other_systems'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'data_standards'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'security_standards'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_place'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'licensing_type'=>'required',
            'ownership'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category'=>'',
            'deliverables'=>'',
            'code_link'=>'nullable|url|max:255',
            'demo_link'=>'nullable|url|max:255',
            'wiki_link'=>'nullable|url|max:255',
            'development_nature'=>'',
            'software_nature'=>'',
            'funding_source'=>'',
            'development_cost'=>'nullable|regex:/^[0-9,]+$/|string|max:255',
            'conflicts' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_mechanism'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'training_support'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investment_partner'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investor_contact'=>'nullable|numeric|digits:10',
            'investor_email'=>'nullable|email',
            'implementing_partner'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementor_contact'=>'nullable|numeric|digits:10',
            'implementor_email'=>'nullable|email',
            // 'applicant_signature'=>'',
            'applicant_name'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'applicant_contact'=>'required|numeric|digits:10',
            'applicant_email'=>'required|email|max:255',
            'applicant_designation'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'email_of_head'=>'required|email|different:applicant_email',
            'date'=>'nullable|date_format:Y-m-d|required',
            // 'signed'=>'required',
            'user_agree' => 'required',
            'rationale_of_proposed_solution_file'=> 'mimes:docx,pdf|max:5120',
            'licensing_type_file'=> 'mimes:docx,pdf|max:5120',
            'owners_category_05'=> 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category_05'=> 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255'
        ],
        [
             'HIN.required'=> 'The institution Name field is Required',
             'long.required'=> 'The Longitude field is Required',
             'lat.required'=> 'The Latitude field is Required',
             'focus_area.regex'=> 'Health Focus Area field may only contain letters.',
             'system_name.required' => 'Health Information System field is required',
             'system_category.regex'=> 'Health System Category field may only contain letters.',
             'system_challenges.regex'=> 'Health System Challenges field may only contain letters.',
             'main_scope.regex'=> 'Main Scope field may only contain letters.',
             'proposal_intervention.regex'=> 'Proposal Intervention field may only contain letters and numbers.',
             'proposed_solution.regex'=> 'Proposed Solution field may only contain letters and numbers.',
             'rationale_of_proposed_solution.regex'=> 'Rationale of the proposed solution field may only contain letters.',
             'other_systems.regex'=> 'Other system field may only contain letters and numbers.',
             'data_standards.regex'=> 'Data standards field may only contain letters and numbers.',
             'security_standards.regex'=> 'Security standards  field may only contain letters and numbers.',
              'implementation_place.regex'=> 'Implementation Place field may only contain letters and numbers.',
             'ownership.regex'=> 'Ownership field may only contain letters and numbers.',
             'conflicts.regex'=> 'Conflicts Of Interests field may only contain letters and numbers.',
              'implementation_mechanism.regex'=> 'Implementation Mechanism field may only contain letters and numbers.',
             'training_support.regex'=> 'Training Support field may only contain letters and numbers.',
             'investment_partner.regex'=> 'Investment Partner field may only contain letters and numbers.',
             'implementing_partner.regex'=> 'Implementing Partner field may only contain letters and numbers.',
             'applicant_name.regex'=> 'The applicant name field may only contain letters.',
             'applicant_designation.regex'=> 'The applicant designation field may only contain letters.',
             'owners_category_05.max'=>'The owners category may not be greater than 255 characters.',
             'user_category_05.max'=>'The front user category may not be greater than 255 characters.',
            'rationale_of_proposed_solution_file.max' => 'maximum 5MB'

        ]);


       $id = DB::table('form_one')->insertGetId([
            'institution_id'    => $request->HIN,
            'institution_type' => $request->institution_type,
            'institution_location' => $request->institution_location,
            'institution_name' => $request->institution_name,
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
            'implementation_mechanism' => $request->implementation_mechanism,
            'training_support' => $request->training_support,
            'investment_partner' => $request->investment_partner,
            'investor_contact' => $request->investor_contact,
            'investor_email' => $request->investor_email,
            'implementing_partner'=> $request->implementing_partner,
            'implementor_contact' => $request->implementor_contact,
            'implementor_email' => $request->implementor_email,
            // 'applicant_signature' => $request->signed,
            // 'user_agree' => $request -> user_agree,
            'applicant_name' => $request->applicant_name,
            'applicant_contact' => $request->applicant_contact,
            'applicant_email' => $request->applicant_email,
            'applicant_designation' => $request->applicant_designation,
            'email_of_head' => $request->email_of_head,
            'date' => $request->date,
            'user_id'=> session('user_id'),
            'created_date' => now(),
            'lastupdate'=> now()
        ]);

        if($id){
            $ocArray = [$request->owners_category_01,$request->owners_category_02,$request->owners_category_03,$request->owners_category_04,$request->owners_category_05];

            foreach($ocArray as $ownership){
                if(!$ownership ==null){
                     DB::table('form_one_owner_category')->insert([
                        'form_one_id'=> $id,
                        'field_value'=> $ownership,
                    ]);
                }
            }

            $ucArray = [$request->user_category_01,$request->user_category_02,$request->user_category_03,$request->user_category_04,$request->user_category_05];
            foreach($ucArray as $user_category){
                if(!$user_category ==null){
                     DB::table('form_one_user_category')->insert([
                        'form_one_id'=> $id,
                        'field_value'=> $user_category,
                    ]);
                }
            }

            $delArray = [$request->deliverables_01, $request->deliverables_02, $request->deliverables_03, $request->deliverables_04, $request->deliverables_05, $request->deliverables_06, $request->deliverables_07];
            foreach($delArray as $deliverable){
                if(!$deliverable ==null){
                     DB::table('form_one_deliverables')->insert([
                        'form_one_id'=> $id,
                        'field_value'=> $deliverable,
                    ]);
                }
            }

            $fundingArray = [$request->funding_source_01, $request->funding_source_02, $request->funding_source_03, $request->funding_source_04];
            foreach($fundingArray as $funding){
                if(!$funding ==null){
                     DB::table('form_one_funding_source')->insert([
                        'form_one_id'=> $id,
                        'field_value'=> $funding,
                    ]);
                }
            }

            if ($request->hasFile('rationale_of_proposed_solution_file')) {
                $file1 = $request->file('rationale_of_proposed_solution_file');
                $path1 = "uploads/proposed_solution/";
                $uploaded1 = $file1->move(public_path($path1),'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension());

                DB::table('form_one_file_upload')->insert([
                    "form_one_id"=> $id,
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

                DB::table('form_one_file_upload')->insert([
                    "form_one_id"=> $id,
                    "file_type" => $file2->getClientOriginalExtension(),
                    "file_path" => $path2,
                    "file_name" => 'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension(),
                    "upload_time"=> now(),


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



               Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplication($details));

            return back()->with('success',"Form Submitted Successfully...!")->withInput();
        }else{
            return back()->with('fail',"Something went wrong..!")->withInput();

        }

    }


    public function form_one_approval(Request $request){
      //  dd($request->all());

        $request->validate([
            //new
            'licensing_type_file_new'=> 'mimes:docx,pdf|max:5120',
            'rationale_of_proposed_solution_file_new'=> 'mimes:docx,pdf|max:5120',

            'applicant_name'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'applicant_contact'=>'required|numeric|digits:10',
            'applicant_email'=>'required|email|max:255',
            'applicant_designation'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'email_of_head'=>'required|email|different:applicant_email||regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'date'=>'nullable|date_format:Y-m-d|required',

            //already existing
            'form_id' => 'required',
            'name_of_head'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:50',
            'comments_of_head'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'proposal_intervention'=>'required',
            'designation_of_head'=>'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',
            'approve_revert_date'=>'date_format:Y-m-d|required',
            'signed'=>'required',
            'status'=>'required',


          //  'HIN' => 'required',
           // 'institution_type' => 'required',
          //  'institution_name' => 'required',
            'long' => 'required',
            'lat' => 'required',
         //   'institution_location' => 'required',
            'system_name'=>'required',
            'focus_area'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category'=>'required',
            'system_challenges'=>'required',
            'version'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year'=>'nullable|date_format:Y',
            'no_of_workers'=>'nullable|integer',
            'no_of_facilities'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'primary_purpose'=>'',
            'project_start_date'=>'nullable|date_format:Y-m-d',
            'current_stage'=>'',
            'rationale_of_proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'other_systems'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'data_standards'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'security_standards'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_place'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'licensing_type'=>'required',
            'ownership'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category'=>'',
            'deliverables'=>'',
            'code_link'=>'nullable|url|max:255',
            'demo_link'=>'nullable|url|max:255',
            'wiki_link'=>'nullable|url|max:255',
            'development_nature'=>'',
            'software_nature'=>'',
            'funding_source'=>'',
            'development_cost'=>'nullable|regex:/^[0-9,]+$/|string|max:255',
            'conflicts' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_mechanism'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'training_support'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investment_partner'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investor_contact'=>'nullable|numeric|digits:10',
            'investor_email'=>'nullable|email',
            'implementing_partner'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementor_contact'=>'nullable|numeric|digits:10',
            'implementor_email'=>'nullable|email',
            'rationale_of_proposed_solution_file'=> 'mimes:docx,pdf|max:5120',
            'licensing_type_file'=> 'mimes:docx,pdf|max:5120',
            'owners_category_05'=> 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category_05'=> 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255'
        ]);

        $id = $request->form_id;

       $result = DB::table('form_one')
            ->where('id', $id)
            ->update([

//                'institution_id'    => $request->HIN,
//                'institution_type' => $request->institution_type,
//                'institution_location' => $request->institution_location,
//                'institution_name' => $request->institution_name,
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
                'implementation_mechanism' => $request->implementation_mechanism,
                'training_support' => $request->training_support,
                'investment_partner' => $request->investment_partner,
                'investor_contact' => $request->investor_contact,
                'investor_email' => $request->investor_email,
                'implementing_partner'=> $request->implementing_partner,
                'implementor_contact' => $request->implementor_contact,
                'implementor_email' => $request->implementor_email,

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
            'lastupdate'=> now(),
        ]);

              if(!$request->comments_of_head ==null){
                     DB::table('form_one_comment')->insert([
                        'form_one_id'=> $id,
                        'comment'=> $request->comments_of_head,
                        'created_date'=> now()
                    ]);
                }

              if ($request->hasFile('licensing_type_file_new')){
                 // dd("licensing file attached");
                  $file2 = $request->file('licensing_type_file_new');
                  $path2 = "uploads/licensing_type/";
                  $uploaded2 = $file2->move(public_path($path2),'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension());

                  DB::table('form_one_file_upload')->insert([
                      "form_one_id"=> $id,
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

            DB::table('form_one_file_upload')->insert([
                "form_one_id"=> $id,
                "file_type" => $file1->getClientOriginalExtension(),
                "file_path" => $path1,
                "file_name" => 'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension(),
                "upload_time"=> now(),
            ]);
        }


        if($result){

            $id = $request->form_id;

            $ocArray = [$request->owners_category_01,$request->owners_category_02,$request->owners_category_03,$request->owners_category_04,$request->owners_category_05];

            //Deleting and updating to form_one_owner_category table
            $Ocdeleteresult = DB::table('form_one_owner_category')->whereIn('form_one_id', [$request->form_id])->delete();
            foreach($ocArray as $ownership){
                if(!$ownership ==null){
                    DB::table('form_one_owner_category')->insert([
                        'form_one_id'=> $request->form_id,
                        'field_value'=> $ownership,
                    ]);
                }
            }

            //Deleting and updating to user_category table
            $ucArray = [$request->user_category_01,$request->user_category_02,$request->user_category_03,$request->user_category_04, $request->user_category_05];
            $Ucdeleteresult = DB::table('form_one_user_category')->whereIn('form_one_id', [$request->form_id])->delete();
            foreach($ucArray as $user_category){
                if(!$user_category ==null){
                    DB::table('form_one_user_category')->insert([
                        'form_one_id'=> $request->form_id,
                        'field_value'=> $user_category,
                    ]);
                }
            }

            //Deleting and updating to form_one_deliverables table
            $delArray = [$request->deliverables_01, $request->deliverables_02, $request->deliverables_03, $request->deliverables_04, $request->deliverables_05, $request->deliverables_06, $request->deliverables_07];
            $deldeleteresult = DB::table('form_one_deliverables')->whereIn('form_one_id', [$request->form_id])->delete();
            foreach($delArray as $deliverable){
                if(!$deliverable ==null){
                    DB::table('form_one_deliverables')->insert([
                        'form_one_id'=> $request->form_id,
                        'field_value'=> $deliverable,
                    ]);
                }
            }

            //Deleting and updating to form_one_funding_sources table
            $funddeleteresult = DB::table('form_one_funding_source')->whereIn('form_one_id', [$request->form_id])->delete();
            $fundingArray = [$request->funding_source_01, $request->funding_source_02, $request->funding_source_03, $request->funding_source_04];
            foreach($fundingArray as $funding){
                if(!$funding ==null){
                    DB::table('form_one_funding_source')->insert([
                        'form_one_id'=> $request->form_id,
                        'field_value'=> $funding,
                    ]);
                }
            }




        if($request->status == 1){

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
                    'body' => "Your Enlistment Application form rejected by Head of Institution."
                ];

               Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));

         } else {
            $details = [
                'title' => "Enlistment Application Status for SLDHA",
                'user' => "Dear sir,",
                'body' => "Your Enlistment Application form reverted by Head of Institution. Please try again."
            ];

            Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
        }

            return back()->with('success',"Form Submitted Successfully...!")->withInput();
        }else{
            return back()->with('fail',"Something went wrong..!")->withInput();

        }

    }


    public function downloadfile(Request $request)
    {
        $filepath = $request->file_path;
        return Response::download($filepath);
    }

     public function load_request_approval_form_moh($id)
    {

        $id = $id;
       $form_one_data =  DB::table('form_one')
            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_one_comment', 'form_one_comment.form_one_id', '=', 'form_one.id')
            ->where('form_one.id', $id)
            ->orderBy('form_one_comment.id','desc')
            ->select('form_one.*','form_one_file_upload.file_path','form_one_file_upload.file_name','form_one_comment.comment')->first();

             //Form one Owner Category
            $form_one_owner_category = DB::table('form_one_owner_category')->where('form_one_id',$id)->get();

           if(!($form_one_owner_category== Null)){
            $owners_category_01 = null;
            $owners_category_02 = null;
            $owners_category_03 = null;
            $owners_category_04 = null;
            $owners_category_05 = null;


            foreach($form_one_owner_category as $form_one_owner){
                if($form_one_owner->field_value == "Line Ministry"){
                    $owners_category_01 = "Line Ministry";
                }else if($form_one_owner->field_value == "NGO"){
                    $owners_category_02 = "NGO";
                }else if($form_one_owner->field_value == "Provincial Department of Health Services"){
                    $owners_category_03 = "Provincial Department of Health Services";
                }else if($form_one_owner->field_value == "Private Organisation"){
                    $owners_category_04 = "Private Organisation";
                }else{
                    $owners_category_05 = $form_one_owner->field_value ;
                }
            }

            $ownerCategories = [
                "OwnerCate"=>[
                    "owners_category_01" => $owners_category_01,
                    "owners_category_02" => $owners_category_02,
                    "owners_category_03" => $owners_category_03,
                    "owners_category_04" => $owners_category_04,
                    "owners_category_05" => $owners_category_05
                ]
                ];
           }

           //Form one user category
           $form_one_user_category = DB::table('form_one_user_category')->where('form_one_id',$id)->get();

           if(!($form_one_user_category == Null)){

            $user_category_01 = Null;
            $user_category_02 = Null;
            $user_category_03 = Null;
            $user_category_04 = Null;
            $user_category_05 = Null;

            foreach($form_one_user_category as $user_category){
                if($user_category->field_value == "Medical Administrators"){
                    $user_category_01 = "Medical Administrators";
                }else if($user_category->field_value == "Clinicians"){
                    $user_category_02 = "Clinicians";
                }else if($user_category->field_value == "Nurses"){
                    $user_category_03 = "Nurses";
                }else if($user_category->field_value == "Paramedical professions supplementary to medicine"){
                    $user_category_04 = "Paramedical professions supplementary to medicine";
                }else{
                    $user_category_05 = $user_category->field_value ;
                }

            }

            $userCategories = [
                "UserCate"=>[
                    "user_category_01" => $user_category_01,
                    "user_category_02" => $user_category_02,
                    "user_category_03" => $user_category_03,
                    "user_category_04" => $user_category_04,
                    "user_category_05" => $user_category_05
                ]
            ];
           }

           //form 1 deliverables

           $form_one_deliverables = DB::table('form_one_deliverables')->where('form_one_id',$id)->get();

           if(!($form_one_deliverables == Null)){
            $deliverables_01 = Null;
            $deliverables_02 = Null;
            $deliverables_03 = Null;
            $deliverables_04 = Null;
            $deliverables_05 = Null;
            $deliverables_06 = Null;
            $deliverables_07 = Null;

            foreach($form_one_deliverables as $deliverable){
                if($deliverable->field_value == 'Executable software'){
                    $deliverables_01 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Licences'){
                    $deliverables_02 = $deliverable->field_value;
                }else if($deliverable->field_value == 'User Manual (for front end uses)'){
                    $deliverables_03 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Development Guide'){
                    $deliverables_04 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Technical Manual'){
                    $deliverables_05 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Sustainability Plan'){
                    $deliverables_06 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Source Code'){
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

           $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id',$id)->get();

           if(!($form_one_funding_sources == Null)){
            $funding_source_01 = Null;
            $funding_source_02 = Null;
            $funding_source_03 = Null;
            $funding_source_04 = Null;

            foreach($form_one_funding_sources as $funding){
                if($funding->field_value == 'GoSL'){
                    $funding_source_01 = $funding->field_value;
                }else if($funding->field_value == 'UN body'){
                    $funding_source_02 = $funding->field_value;
                }else if($funding->field_value == 'Private institute'){
                    $funding_source_03 = $funding->field_value;
                }else if($funding->field_value == 'Other'){
                    $funding_source_04 = $funding->field_value;
                }
            }

            $funding_sources = [
                "source" => [
                    "funding_source_01"=> $funding_source_01,
                    "funding_source_02"=> $funding_source_02,
                    "funding_source_03"=> $funding_source_03,
                    "funding_source_04"=> $funding_source_04
                ]
            ];
           }


           //Get Files
           $AllFiles = DB::table('form_one_file_upload')->where('form_one_id',$id)->get();


           if(!($AllFiles == Null)){
                $licenFile = Null;
                $licenFilePath = Null;
                $proposedSolutionFile = Null;
                $proposedSolutionFilePath = Null;

                foreach($AllFiles as $file){
                    if($file->file_path == 'uploads/proposed_solution/'){
                        $proposedSolutionFile = $file->file_name;
                        $proposedSolutionFilePath =  "proposed_solution";
                    }else if($file->file_path == 'uploads/licensing_type/'){
                        $licenFile = $file->file_name;
                        $licenFilePath = "licensing_type";
                    }
                }

                $allFiles = [
                    "files" => [
                        "licenFile"=> $licenFile,
                        "proposedSolutionFile"=> $proposedSolutionFile,
                        "licenFilePath"=> $licenFilePath,
                        "proposedSolutionFilePath"=> $proposedSolutionFilePath
                    ]
                ];

           }
        //select interventions from database
        $digital_health_interventions = DB::select('SELECT * FROM digital_health_interventions');
        $health_system_challenge = DB::select('SELECT * FROM health_system_challenge');
        //dd($health_system_challenge);

       // DB::table('form_one')->where('id', $id)->get();
          return view('form_one_pending_moh',compact('form_one_data','form_one_deliverables','ownerCategories','userCategories','deliverables', 'funding_sources', 'allFiles','digital_health_interventions','health_system_challenge'));
    }

     public function form_one_approval_moh(Request $request){

        $request->validate([
            'licensing_type_file_new'=> 'mimes:docx,pdf|max:5120',
            'rationale_of_proposed_solution_file_new'=> 'mimes:docx,pdf|max:5120',
            'comments_of_head'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'proposal_intervention'=>'required',

            'form_id' => 'required',
            'moh_status'=>'required|in:1,2,3',
            'moh_updated' =>  'required',

            'applicant_name'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'applicant_contact'=>'required|numeric|digits:10',
            'applicant_email'=>'required|email|max:255',
            'applicant_designation'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'email_of_head'=>'required|email|different:applicant_email||regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'date'=>'nullable|date_format:Y-m-d|required',
            'name_of_head'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:50',
            'designation_of_head'=>'required|regex:/^[\pL\s,.\0-9]+$/u|max:100',
            'approve_revert_date'=>'date_format:Y-m-d|required',


//            'HIN' => 'required',
//            'institution_type' => 'required',
//            'institution_name' => 'required',
            'long' => 'required',
            'lat' => 'required',
//            'institution_location' => 'required',
            'system_name'=>'required',
            'focus_area'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category'=>'required',
            'system_challenges'=>'required',
            'version'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year'=>'nullable|date_format:Y',
            'no_of_workers'=>'nullable|integer',
            'no_of_facilities'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'primary_purpose'=>'',
            'project_start_date'=>'nullable|date_format:Y-m-d',
            'current_stage'=>'',
            'rationale_of_proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'other_systems'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'data_standards'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'security_standards'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_place'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'licensing_type'=>'required',
            'ownership'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category'=>'',
            'deliverables'=>'',
            'code_link'=>'nullable|url|max:255',
            'demo_link'=>'nullable|url|max:255',
            'wiki_link'=>'nullable|url|max:255',
            'development_nature'=>'',
            'software_nature'=>'',
            'funding_source'=>'',
            'development_cost'=>'nullable|regex:/^[0-9,]+$/|string|max:255',
            'conflicts' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_mechanism'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'training_support'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investment_partner'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investor_contact'=>'nullable|numeric|digits:10',
            'investor_email'=>'nullable|email',
            'implementing_partner'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementor_contact'=>'nullable|numeric|digits:10',
            'implementor_email'=>'nullable|email',
            'rationale_of_proposed_solution_file'=> 'mimes:docx,pdf|max:5120',
            'licensing_type_file'=> 'mimes:docx,pdf|max:5120',
            'owners_category_05'=> 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category_05'=> 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255'
        ]);


        $id = $request->form_id;

       $result = DB::table('form_one')
            ->where('id', $id)
            ->update([


//                'institution_id'    => $request->HIN,
//                'institution_type' => $request->institution_type,
//                'institution_location' => $request->institution_location,
//                'institution_name' => $request->institution_name,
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
                'implementation_mechanism' => $request->implementation_mechanism,
                'training_support' => $request->training_support,
                'investment_partner' => $request->investment_partner,
                'investor_contact' => $request->investor_contact,
                'investor_email' => $request->investor_email,
                'implementing_partner'=> $request->implementing_partner,
                'implementor_contact' => $request->implementor_contact,
                'implementor_email' => $request->implementor_email,

                'applicant_name' => $request->applicant_name,
                'applicant_contact' => $request->applicant_contact,
                'applicant_email' => $request->applicant_email,
                'applicant_designation' => $request->applicant_designation,
                'email_of_head' => $request->email_of_head,
                'date' => $request->date,

                //MOH details
            'lastupdate_user' => session('user_id'),
            'moh_status' => $request->moh_status,
            'moh_updated'=> $request->moh_updated
        ]);

         if ($request->hasFile('licensing_type_file_new')){
             // dd("licensing file attached");
             $file2 = $request->file('licensing_type_file_new');
             $path2 = "uploads/licensing_type/";
             $uploaded2 = $file2->move(public_path($path2),'licensing_type_'.$id.'.'.$file2->getClientOriginalExtension());

             DB::table('form_one_file_upload')->insert([
                 "form_one_id"=> $id,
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

             DB::table('form_one_file_upload')->insert([
                 "form_one_id"=> $id,
                 "file_type" => $file1->getClientOriginalExtension(),
                 "file_path" => $path1,
                 "file_name" => 'proposed_solution_'.$id.'.'.$file1->getClientOriginalExtension(),
                 "upload_time"=> now(),
             ]);
         }

        if($result){

            $id = $request->form_id;

            $ocArray = [$request->owners_category_01,$request->owners_category_02,$request->owners_category_03,$request->owners_category_04,$request->owners_category_05];

            //Deleting and updating to form_one_owner_category table
            $Ocdeleteresult = DB::table('form_one_owner_category')->whereIn('form_one_id', [$request->form_id])->delete();
            foreach($ocArray as $ownership){
                if(!$ownership ==null){
                    DB::table('form_one_owner_category')->insert([
                        'form_one_id'=> $request->form_id,
                        'field_value'=> $ownership,
                    ]);
                }
            }

            //Deleting and updating to user_category table
            $ucArray = [$request->user_category_01,$request->user_category_02,$request->user_category_03,$request->user_category_04, $request->user_category_05];
            $Ucdeleteresult = DB::table('form_one_user_category')->whereIn('form_one_id', [$request->form_id])->delete();
            foreach($ucArray as $user_category){
                if(!$user_category ==null){
                    DB::table('form_one_user_category')->insert([
                        'form_one_id'=> $request->form_id,
                        'field_value'=> $user_category,
                    ]);
                }
            }

            //Deleting and updating to form_one_deliverables table
            $delArray = [$request->deliverables_01, $request->deliverables_02, $request->deliverables_03, $request->deliverables_04, $request->deliverables_05, $request->deliverables_06, $request->deliverables_07];
            $deldeleteresult = DB::table('form_one_deliverables')->whereIn('form_one_id', [$request->form_id])->delete();
            foreach($delArray as $deliverable){
                if(!$deliverable ==null){
                    DB::table('form_one_deliverables')->insert([
                        'form_one_id'=> $request->form_id,
                        'field_value'=> $deliverable,
                    ]);
                }
            }

            //Deleting and updating to form_one_funding_sources table
            $funddeleteresult = DB::table('form_one_funding_source')->whereIn('form_one_id', [$request->form_id])->delete();
            $fundingArray = [$request->funding_source_01, $request->funding_source_02, $request->funding_source_03, $request->funding_source_04];
            foreach($fundingArray as $funding){
                if(!$funding ==null){
                    DB::table('form_one_funding_source')->insert([
                        'form_one_id'=> $request->form_id,
                        'field_value'=> $funding,
                    ]);
                }
            }

        if($request->moh_status == 1){

               $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form approved by Ministry of Health.
                        Please continue next level approval process through system"
                ];

               Mail::to($request->applicant_email)->send(new \App\Mail\ApplicationStatus($details));
               Mail::to($request->email_of_head)->send(new \App\Mail\ApplicationStatus($details));

           } else if($request->moh_status == 2){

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

            return back()->with('success',"Form Submitted Successfully...!")->withInput();
        }else{
            return back()->with('fail',"Something went wrong..!")->withInput();

        }

    }

    public function edit_form_one($id)
    {

            $form_one = ["formOneDetails" => DB::table('form_one')->where('id',$id)->first()];

            //Form one Owner Category
            $form_one_owner_category = DB::table('form_one_owner_category')->where('form_one_id',$id)->get();

           if(!($form_one_owner_category== Null)){
            $owners_category_01 = null;
            $owners_category_02 = null;
            $owners_category_03 = null;
            $owners_category_04 = null;
            $owners_category_05 = null;


            foreach($form_one_owner_category as $form_one_owner){
                if($form_one_owner->field_value == "Line Ministry"){
                    $owners_category_01 = "Line Ministry";
                }else if($form_one_owner->field_value == "NGO"){
                    $owners_category_02 = "NGO";
                }else if($form_one_owner->field_value == "Provincial Department of Health Services"){
                    $owners_category_03 = "Provincial Department of Health Services";
                }else if($form_one_owner->field_value == "Private Organisation"){
                    $owners_category_04 = "Private Organisation";
                }else{
                    $owners_category_05 = $form_one_owner->field_value ;
                }
            }

            $ownerCategories = [
                "OwnerCate"=>[
                    "owners_category_01" => $owners_category_01,
                    "owners_category_02" => $owners_category_02,
                    "owners_category_03" => $owners_category_03,
                    "owners_category_04" => $owners_category_04,
                    "owners_category_05" => $owners_category_05
                ]
                ];
           }

           //Form one user category
           $form_one_user_category = DB::table('form_one_user_category')->where('form_one_id',$id)->get();

           if(!($form_one_user_category == Null)){

            $user_category_01 = Null;
            $user_category_02 = Null;
            $user_category_03 = Null;
            $user_category_04 = Null;
            $user_category_05 = Null;

            foreach($form_one_user_category as $user_category){
                if($user_category->field_value == "Medical Administrators"){
                    $user_category_01 = "Medical Administrators";
                }else if($user_category->field_value == "Clinicians"){
                    $user_category_02 = "Clinicians";
                }else if($user_category->field_value == "Nurses"){
                    $user_category_03 = "Nurses";
                }else if($user_category->field_value == "Paramedical professions supplementary to medicine"){
                    $user_category_04 = "Paramedical professions supplementary to medicine";
                }else{
                    $user_category_05 = $user_category->field_value ;
                }

            }

            $userCategories = [
                "UserCate"=>[
                    "user_category_01" => $user_category_01,
                    "user_category_02" => $user_category_02,
                    "user_category_03" => $user_category_03,
                    "user_category_04" => $user_category_04,
                    "user_category_05" => $user_category_05
                ]
            ];
           }

           //form 1 deliverables

           $form_one_deliverables = DB::table('form_one_deliverables')->where('form_one_id',$id)->get();

           if(!($form_one_deliverables == Null)){
            $deliverables_01 = Null;
            $deliverables_02 = Null;
            $deliverables_03 = Null;
            $deliverables_04 = Null;
            $deliverables_05 = Null;
            $deliverables_06 = Null;
            $deliverables_07 = Null;

            foreach($form_one_deliverables as $deliverable){
                if($deliverable->field_value == 'Executable software'){
                    $deliverables_01 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Licences'){
                    $deliverables_02 = $deliverable->field_value;
                }else if($deliverable->field_value == 'User Manual (for front end uses)'){
                    $deliverables_03 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Development Guide'){
                    $deliverables_04 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Technical Manual'){
                    $deliverables_05 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Sustainability Plan'){
                    $deliverables_06 = $deliverable->field_value;
                }else if($deliverable->field_value == 'Source Code'){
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

           $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id',$id)->get();

           if(!($form_one_funding_sources == Null)){
            $funding_source_01 = Null;
            $funding_source_02 = Null;
            $funding_source_03 = Null;
            $funding_source_04 = Null;

            foreach($form_one_funding_sources as $funding){
                if($funding->field_value == 'GoSL'){
                    $funding_source_01 = $funding->field_value;
                }else if($funding->field_value == 'UN body'){
                    $funding_source_02 = $funding->field_value;
                }else if($funding->field_value == 'Private institute'){
                    $funding_source_03 = $funding->field_value;
                }else if($funding->field_value == 'Other'){
                    $funding_source_04 = $funding->field_value;
                }
            }

            $funding_sources = [
                "source" => [
                    "funding_source_01"=> $funding_source_01,
                    "funding_source_02"=> $funding_source_02,
                    "funding_source_03"=> $funding_source_03,
                    "funding_source_04"=> $funding_source_04
                ]
            ];
           }



            $allInstitutions = [];
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=1+%3D+1&f=json&outFields=objectid_1%2Chospital_n%2Chospital_i%2Chospital_c%2Chospital_type%2Caddress%2Cx_coordina%2Cy_coordina&returnGeometry=false&orderByFields=hospital_n%20ASC",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_TIMEOUT => 30000,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => array(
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

            return view('form_two', $form_one, compact('ownerCategories','userCategories','deliverables', 'funding_sources', 'allInstitutions'));


    }


     //Form one Update

    public function form_one_edit(Request $request){
        $request->validate([

            'focus_area'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'system_category'=>'required',
            'system_challenges'=>'required',
            'version'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'release_year'=>'nullable|date_format:Y',
            'no_of_workers'=>'nullable|integer',
            'no_of_facilities'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'main_scope'=>'required',
            'primary_purpose'=>'',
            'project_start_date'=>'nullable|date_format:Y-m-d',
            'current_stage'=>'',
            'proposal_intervention'=>'required',
            'proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:500',
            'rationale_of_proposed_solution'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'other_systems'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'data_standards'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'security_standards'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_place'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'licensing_type'=>'required',
            'ownership'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'user_category'=>'',
            'deliverables'=>'',
            'code_link'=>'nullable|url|max:255',
            'demo_link'=>'nullable|url|max:255',
            'wiki_link'=>'nullable|url|max:255',
            'development_nature'=>'',
            'software_nature'=>'',
            'funding_source'=>'',
            'development_cost'=>'nullable|regex:/^[0-9,]+$/|string|max:255',
            'conflicts' => 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'implementation_mechanism'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'training_support'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investment_partner'=>'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'investor_contact'=>'nullable|numeric|digits:10',
            'investor_email'=>'nullable|email',
            'implementing_partner'=>'',
            'implementor_contact'=>'nullable|numeric|digits:10',
            'implementor_email'=>'nullable|email',
//            'applicant_signature'=>'',
            'user_agree' => 'required',
            'applicant_name'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'applicant_contact'=>'required|numeric|digits:10',
            'applicant_email'=>'required|email|max:255',
            'applicant_designation'=>'required|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
            'email_of_head'=>'required|email|different:applicant_email',
            'date'=>'nullable|date_format:Y-m-d|required',
            'rationale_of_proposed_solution_file_new'=> 'mimes:docx,pdf|max:5120',
            'licensing_type_file_new'=> 'mimes:docx,pdf|max:5120',
            'owners_category_05'=> 'nullable|regex:/^[\pL\s,.\0-9]+$/u|max:255',
            'user_category_05'=> 'nullable|regex:/^[\pL\s,.\0-9]+$/u|string|max:255',
        ],
        [
             'HIN.required'=> 'The institution Name field is Required',
             'long.required'=> 'The Longitude field is Required',
             'lat.required'=> 'The Latitude field is Required',
             'focus_area.regex'=> 'Health Focus Area field may only contain letters.',
             'system_category.regex'=> 'Health System Category field may only contain letters.',
             'system_challenges.regex'=> 'Health System Challenges field may only contain letters.',
             'main_scope.regex'=> 'Main Scope field may only contain letters.',
             'proposal_intervention.regex'=> 'Proposal Intervention field may only contain letters and numbers.',
             'proposed_solution.regex'=> 'Proposed Solution field may only contain letters and numbers.',
             'rationale_of_proposed_solution.regex'=> 'Rationale of the proposed solution field may only contain letters.',
             'other_systems.regex'=> 'Other system field may only contain letters and numbers.',
             'data_standards.regex'=> 'Data standards field may only contain letters and numbers.',
             'security_standards.regex'=> 'Security standards  field may only contain letters and numbers.',
              'implementation_place.regex'=> 'Implementation Place field may only contain letters and numbers.',
             'ownership.regex'=> 'Ownership field may only contain letters and numbers.',
             'conflicts.regex'=> 'Conflicts Of Interests field may only contain letters and numbers.',
              'implementation_mechanism.regex'=> 'Implementation Mechanism field may only contain letters and numbers.',
             'training_support.regex'=> 'Training Support field may only contain letters and numbers.',
             'investment_partner.regex'=> 'Investment Partner field may only contain letters and numbers.',
             'implementing_partner.regex'=> 'Implementing Partner field may only contain letters and numbers.',
             'applicant_name.regex'=> 'The applicant name field may only contain letters.',
             'applicant_designation.regex'=> 'The applicant designation field may only contain letters.',
             'owners_category_05.max'=>'The owners category may not be greater than 255 characters.',
             'user_category_05.max'=>'The front user category may not be greater than 255 characters.'
      ]);

        $data = array();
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
        $data['data_standards'] = $request->data_standards;
        $data['security_standards'] = $request->security_standards;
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
        $data['implementation_mechanism'] = $request->implementation_mechanism;
        $data['training_support'] = $request->training_support;
        $data['investment_partner'] = $request->investment_partner;
        $data['investor_contact'] = $request->investor_contact;
        $data['investor_email'] = $request->investor_email;
        $data['implementing_partner'] = $request->implementing_partner;
        $data['implementor_contact'] = $request->implementor_contact;
        $data['implementor_email'] = $request->implementor_email;
        $data['applicant_name'] = $request->applicant_name;
        $data['applicant_contact'] = $request->applicant_contact;
        $data['applicant_email'] = $request->applicant_email;
        $data['applicant_designation'] = $request->applicant_designation;
        $data['email_of_head'] = $request->email_of_head;
        $data['date'] = $request->date;
        $data['status'] = NULL;
        $data['moh_status'] = NULL;


        //check if there are new files
        if ($request->hasFile('licensing_type_file_new') || $request->hasFile('rationale_of_proposed_solution_file_new')) {

            //get already exist files from database
            $AllFiles = DB::table('form_one_file_upload')->where('form_one_id',$request->form_id)->get();

            if(!($AllFiles == Null)){
                 $licenFile = Null;
                 $licenFilePath = Null;
                 $proposedSolutionFile = Null;
                 $proposedSolutionFilePath = Null;

                 foreach($AllFiles as $file){
                     if($file->file_path == 'uploads/proposed_solution/'){
                         $proposedSolutionFile = $file->file_name;
                         $proposedSolutionFilePath =  "proposed_solution";
                     }else if($file->file_path == 'uploads/licensing_type/'){
                         $licenFile = $file->file_name;
                         $licenFilePath = "licensing_type";
                     }
                 }

                 //create array with file names and file paths
                 $allFiles = [
                     "files" => [
                         "licenFile"=> $licenFile,
                         "proposedSolutionFile"=> $proposedSolutionFile,
                         "licenFilePath"=> $licenFilePath,
                         "proposedSolutionFilePath"=> $proposedSolutionFilePath
                     ]
                 ];

                }

                if($request->hasFile('licensing_type_file_new')){
                    if($allFiles['files']['licenFile']){
                        //if already exist file get its public path
                        $oldfile = public_path('uploads'."\\".$allFiles['files']['licenFilePath']."\\".$allFiles['files']['licenFile']);
                        //delete alredy exists file
                        if( File::exists($oldfile) ) {
                            File::delete($oldfile);
                        }

                        //delete that record from database
                        $licenfiledeleteresult = DB::table('form_one_file_upload')->whereIn('file_name', [$allFiles['files']['licenFile']])->delete();

                        //get new file and update
                        $file2 = $request->file('licensing_type_file_new');
                        $path2 = "uploads/licensing_type/";
                        $uploaded2 = $file2->move(public_path($path2),'licensing_type_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_one_file_upload')->insert([
                            "form_one_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'licensing_type_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }else{
                        //there are no any exist file normally add file to public_path al well as database
                        $file2 = $request->file('licensing_type_file_new');
                        $path2 = "uploads/licensing_type/";
                        $uploaded2 = $file2->move(public_path($path2),'licensing_type_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_one_file_upload')->insert([
                            "form_one_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'licensing_type_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }
                }

                //check there is a new file going to be uploaded
                if($request->hasFile('rationale_of_proposed_solution_file_new')){
                    if($allFiles['files']['proposedSolutionFile']){

                        //if already exist file get its public path
                        $oldfile = public_path('uploads'."\\".$allFiles['files']['proposedSolutionFilePath']."\\".$allFiles['files']['proposedSolutionFile']);
                        if( File::exists($oldfile) ) {
                            File::delete($oldfile);
                        }

                        //delete that record from database
                        $licenfiledeleteresult = DB::table('form_one_file_upload')->whereIn('file_name', [$allFiles['files']['proposedSolutionFile']])->delete();

                         //get new file and update
                        $file2 = $request->file('rationale_of_proposed_solution_file_new');
                        $path2 = "uploads/proposed_solution/";
                        $uploaded2 = $file2->move(public_path($path2),'proposed_solution_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_one_file_upload')->insert([
                            "form_one_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'proposed_solution_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }else{
                         //there are no any exist file normally add file to public_path al well as database
                        $file2 = $request->file('rationale_of_proposed_solution_file_new');
                        $path2 = "uploads/proposed_solution/";
                        $uploaded2 = $file2->move(public_path($path2),'proposed_solution_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_one_file_upload')->insert([
                            "form_one_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'proposed_solution_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }
                }
        };

        $id = $request->form_id;

        //Update genaral elements
        $result = DB::table('form_one')
                ->where('id', '=',$request->form_id )
                ->update($data);


        //Update Owner Category checkbox values
        if(!($request->owners_category_other_check == Null)){
            $ocArray = [$request->owners_category_01,$request->owners_category_02,$request->owners_category_03,$request->owners_category_04,$request->owners_category_05];
        }else{
            $ocArray = [$request->owners_category_01,$request->owners_category_02,$request->owners_category_03,$request->owners_category_04];
        }

        $Ocdeleteresult = DB::table('form_one_owner_category')->whereIn('form_one_id', [$request->form_id])->delete();
        foreach($ocArray as $ownership){
            if(!$ownership ==null){
                 DB::table('form_one_owner_category')->insert([
                    'form_one_id'=> $request->form_id,
                    'field_value'=> $ownership,
                ]);
            }
        }

        //Update Fornt User Category checkbox values
        if(!($request->user_category_other_check == Null)){
            $ucArray = [$request->user_category_01,$request->user_category_02,$request->user_category_03,$request->user_category_04, $request->user_category_05];
        }else{
            $ucArray = [$request->user_category_01,$request->user_category_02,$request->user_category_03,$request->user_category_04];
        }

        $Ucdeleteresult = DB::table('form_one_user_category')->whereIn('form_one_id', [$request->form_id])->delete();
        foreach($ucArray as $user_category){
            if(!$user_category ==null){
                 DB::table('form_one_user_category')->insert([
                    'form_one_id'=> $request->form_id,
                    'field_value'=> $user_category,
                ]);
            }
        }

        //Form one Update Deliverables
        $deldeleteresult = DB::table('form_one_deliverables')->whereIn('form_one_id', [$request->form_id])->delete();
        $delArray = [$request->deliverables_01, $request->deliverables_02, $request->deliverables_03, $request->deliverables_04, $request->deliverables_05, $request->deliverables_06, $request->deliverables_07];
        foreach($delArray as $deliverable){
            if(!$deliverable ==null){
                 DB::table('form_one_deliverables')->insert([
                    'form_one_id'=> $request->form_id,
                    'field_value'=> $deliverable,
                ]);
            }
        }

        //Form One update funding sources
        $funddeleteresult = DB::table('form_one_funding_source')->whereIn('form_one_id', [$request->form_id])->delete();
        $fundingArray = [$request->funding_source_01, $request->funding_source_02, $request->funding_source_03, $request->funding_source_04];
        foreach($fundingArray as $funding){
            if(!$funding ==null){
                 DB::table('form_one_funding_source')->insert([
                    'form_one_id'=> $request->form_id,
                    'field_value'=> $funding,
                ]);
            }
        }
        $institution = $request->HIN;

        $token = Crypt::encryptString($id);

               $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "There was a request to approve Enlistment Application form for SLDHA.
                        Please visit and approve this application using the below link.",
                    'token' => $token ,
                    'institution' => $institution
                ];

        Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplication($details));

        return back()->with('success',"Form Submitted Successfully...!")->withInput();

    }

    public function checkInstitution(Request $request)
    {
       //dd("hh");
        $institutionId = $request->input('institutionId');
        $systemName = $request->input('systemName');

       // $exists = Institution::where('institution_id', $institutionId)->exists();
        $check = DB::table('form_one')
            ->where('institution_id', $institutionId)
            ->where('system_name', $systemName )->exists();

        if ($check)
        {
            $exists = DB::table('form_one')
                ->where('institution_id', $institutionId)
                ->where('system_name', $systemName )
                ->where(function ($query) {
                    $query->where('status', 2)
                        ->where('moh_status', 2);
//                    $query->where('status', '!=', 2)
//                        ->where('moh_status', '!=', 2);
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

    public function checkSystemName(Request $request)
    {
        //dd("hh");
        $systemName = $request->input('systemName');

        // $exists = Institution::where('institution_id', $institutionId)->exists();
     //   $sName = DB::table('form_one')->where('system_name', $systemName);
        $exists = DB::table('form_one')->where('system_name', $systemName)->exists();




        if ($exists == $systemName){

            return response()->json(['exists' => $exists]);
        }

       // return response()->json(['exists' => $exists]);
    }

    public function updatePublish(Request $request)
    {
        $form_one_id = $request->input('form_one_id');
        $status = $request->input('publish_status');
        $applicant_email = $request->input('applicant_email');
        $head_of_email = $request->input('head_of_email');

        $updatePublish = DB::table('form_one')->where('id', $form_one_id)->update(['publish_status' => $status]);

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




}
