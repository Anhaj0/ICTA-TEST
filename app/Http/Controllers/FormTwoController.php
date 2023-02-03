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
    public function form_two(Request $request){


        $devArray = json_decode($request->developer);

        $request->validate([
            'security_certificates_file'=>'mimes:docx,pdf|max:5120',
            'techAndinteratibility_file'=>'mimes:docx,pdf|max:5120',
            'database_structure_file'=>'mimes:docx,pdf|max:5120',
            'software_architecture_file'=>'mimes:docx,pdf|max:5120',
            'developer_name'=>'',
            'developer_contact'=>'',
            'developer_email'=>'',
            'principal_contact'=>'',
            'principal_email'=>'',
            'piloting_duration'=>'',
            'piloted_institution'=>'',
            'applicant_signature'=>'',
            'applicant_name'=>'required',
            'applicant_contact'=>'required|numeric|digits:10',
            'applicant_email'=>'required|email',
            'applicant_designation'=>'required',
            'email_of_head'=>'required|email|different:applicant_email',
            'date'=>'date_format:Y-m-d|required',
            'signed'=>'required'
        ]);

       $status = DB::table('form_two')->updateOrInsert(
                ['form_one_id' => $request->id],
                [ 'form_one_id' => $request->id,
            'developer_name'    => $request->developer_name,
            'developer_contact' => $request->developer_contact,
            'developer_email' => $request->developer_email,
            'principal_contact' => $request->principal_contact,
            'principal_email' => $request->principal_email,
            'piloting_duration' => $request->piloting_duration,
            'piloted_institution'=>$request->piloted_institution,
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
            'user_id'=>session('user_id'),
            'created_date' => now(),
            'lastupdate'=> now()]
             );


       if($status){
        $form_two_data = DB::table('form_two')->where('form_one_id', $request->id)->first();
        $id = $form_two_data->id;

        if($id){
            if($devArray != null){
  $devdeleteresult = DB::table('developer_team')->whereIn('form_two_id', [$id])->delete();
             foreach($devArray as $dev){
                if(!$dev ==null){
                    // dd($dev->name);
                     DB::table('developer_team')->insert([
                        'member_name'=> $dev->member_name,
                        'form_two_id'=> $id,
                        'member_email'=> $dev->member_email
                    ]);
                }
            }
        }

            if ($request->hasFile('software_architecture_file')) {
                $file1 = $request->file('software_architecture_file');
                $path1 = "uploads/software_architecture/";
                $uploaded1 = $file1->move(public_path($path1),'software_architecture_'.$id.'.'.$file1->getClientOriginalExtension());

                DB::table('form_two_file_upload')->insert([
                    "form_two_id"=> $id,
                    "file_type" => $file1->getClientOriginalExtension(),
                    "file_path" => $path1,
                    "file_name" => 'software_architecture_'.$id.'.'.$file1->getClientOriginalExtension(),
                    "upload_time"=> now(),
                ]);
            }

            if ($request->hasFile('database_structure_file')) {
                $file2 = $request->file('database_structure_file');
                $path2 = "uploads/database_structure/";
                $uploaded2 = $file2->move(public_path($path2),'database_structure_'.$id.'.'.$file2->getClientOriginalExtension());

                DB::table('form_two_file_upload')->insert([
                    "form_two_id"=> $id,
                    "file_type" => $file2->getClientOriginalExtension(),
                    "file_path" => $path2,
                    "file_name" => 'database_structure_'.$id.'.'.$file2->getClientOriginalExtension(),
                    "upload_time"=> now(),


                ]);
            }

            if ($request->hasFile('techAndinteratibility_file')) {
                $file2 = $request->file('techAndinteratibility_file');
                $path2 = "uploads/techAndinteratibility/";
                $uploaded2 = $file2->move(public_path($path2),'techAndinteratibility_'.$id.'.'.$file2->getClientOriginalExtension());

                DB::table('form_two_file_upload')->insert([
                    "form_two_id"=> $id,
                    "file_type" => $file2->getClientOriginalExtension(),
                    "file_path" => $path2,
                    "file_name" => 'techAndinteratibility_'.$id.'.'.$file2->getClientOriginalExtension(),
                    "upload_time"=> now(),


                ]);
            }

             if ($request->hasFile('security_certificates_file')) {
                $file2 = $request->file('security_certificates_file');
                $path2 = "uploads/security_certificates/";
                $uploaded2 = $file2->move(public_path($path2),'security_certificates_'.$id.'.'.$file2->getClientOriginalExtension());

                DB::table('form_two_file_upload')->insert([
                    "form_two_id"=> $id,
                    "file_type" => $file2->getClientOriginalExtension(),
                    "file_path" => $path2,
                    "file_name" => 'security_certificates_'.$id.'.'.$file2->getClientOriginalExtension(),
                    "upload_time"=> now(),


                ]);
            }

        }

              $token = Crypt::encryptString($id);

               $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "There was a request to approve Enlistment Application form for SLDHA.
                        Please visit and approve this application using the below link.",
                    'token' => $token
                ];

               Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplicationtwo($details));

            return back()->with('success',"Form Submitted Successfully...!")->withInput();
        }else{
            return back()->with('fail',"Something went wrong..!")->withInput();

        }

    }

    public function form_two_without_id(Request $request)
    {
        $devArray = json_decode($request->developer);

        $request->validate([
            'security_certificates_file'=>'mimes:docx,pdf|max:5120',
            'techAndinteratibility_file'=>'mimes:docx,pdf|max:5120',
            'database_structure_file'=>'mimes:docx,pdf|max:5120',
            'software_architecture_file'=>'mimes:docx,pdf|max:5120',
            'developer_name'=>'',
            'developer_contact'=>'',
            'developer_email'=>'',
            'principal_contact'=>'',
            'principal_email'=>'',
            'piloting_duration'=>'',
            'piloted_institution'=>'',
            'applicant_signature'=>'',
            'applicant_name'=>'required',
            'applicant_contact'=>'required|numeric|digits:10',
            'applicant_email'=>'required|email',
            'applicant_designation'=>'required',
            'email_of_head'=>'required|email|different:applicant_email',
            'date'=>'date_format:Y-m-d|required',
          //  'signed'=>'required'
        ]);

        $status = DB::table('form_two')->updateOrInsert(
            ['form_one_id' => 1],
            [ 'form_one_id' => 1,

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
                'implementation_place' => $request->implementation_place,
                'ownership' => $request->ownership,
                'licensing_type' => $request->licensing_type,

                'developer_name'    => $request->developer_name,
                'developer_contact' => $request->developer_contact,
                'developer_email' => $request->developer_email,
                'principal_contact' => $request->principal_contact,
                'principal_email' => $request->principal_email,
                'piloting_duration' => $request->piloting_duration,
                'piloted_institution'=>$request->piloted_institution,
                // 'software_architecture' => $request->software_architecture_file,
                // 'database_structure' => $request->database_structure_file,
                // 'technical_standards' => $request->techAndinteratibility_file,
                // 'security_certificates' => $request->security_certificates_file,
                'applicant_signature' => $request->user_agree,
                'applicant_name' => $request->applicant_name,
                'applicant_contact' => $request->applicant_contact,
                'applicant_email' => $request->applicant_email,
                'applicant_designation' => $request->applicant_designation,
                'email_of_head' => $request->email_of_head,
                'date' => $request->date,
                'user_id'=>session('user_id'),
                'created_date' => now(),
                'lastupdate'=> now()]
        );


        if($status){
            $form_two_data = DB::table('form_two')->where('form_one_id', 1)->first();
            $id = $form_two_data->id;

            if($id){
                if($devArray != null){
                    $devdeleteresult = DB::table('developer_team')->whereIn('form_two_id', [$id])->delete();
                    foreach($devArray as $dev){
                        if(!$dev ==null){
                            // dd($dev->name);
                            DB::table('developer_team')->insert([
                                'member_name'=> $dev->member_name,
                                'form_two_id'=> $id,
                                'member_email'=> $dev->member_email
                            ]);
                        }
                    }
                }

                if ($request->hasFile('software_architecture_file')) {
                    $file1 = $request->file('software_architecture_file');
                    $path1 = "uploads/software_architecture/";
                    $uploaded1 = $file1->move(public_path($path1),'software_architecture_'.$id.'.'.$file1->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id"=> $id,
                        "file_type" => $file1->getClientOriginalExtension(),
                        "file_path" => $path1,
                        "file_name" => 'software_architecture_'.$id.'.'.$file1->getClientOriginalExtension(),
                        "upload_time"=> now(),
                    ]);
                }

                if ($request->hasFile('database_structure_file')) {
                    $file2 = $request->file('database_structure_file');
                    $path2 = "uploads/database_structure/";
                    $uploaded2 = $file2->move(public_path($path2),'database_structure_'.$id.'.'.$file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id"=> $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'database_structure_'.$id.'.'.$file2->getClientOriginalExtension(),
                        "upload_time"=> now(),


                    ]);
                }

                if ($request->hasFile('techAndinteratibility_file')) {
                    $file2 = $request->file('techAndinteratibility_file');
                    $path2 = "uploads/techAndinteratibility/";
                    $uploaded2 = $file2->move(public_path($path2),'techAndinteratibility_'.$id.'.'.$file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id"=> $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'techAndinteratibility_'.$id.'.'.$file2->getClientOriginalExtension(),
                        "upload_time"=> now(),


                    ]);
                }

                if ($request->hasFile('security_certificates_file')) {
                    $file2 = $request->file('security_certificates_file');
                    $path2 = "uploads/security_certificates/";
                    $uploaded2 = $file2->move(public_path($path2),'security_certificates_'.$id.'.'.$file2->getClientOriginalExtension());

                    DB::table('form_two_file_upload')->insert([
                        "form_two_id"=> $id,
                        "file_type" => $file2->getClientOriginalExtension(),
                        "file_path" => $path2,
                        "file_name" => 'security_certificates_'.$id.'.'.$file2->getClientOriginalExtension(),
                        "upload_time"=> now(),


                    ]);
                }

            }

            $token = Crypt::encryptString($id);

            $details = [
                'title' => "Enlistment Application Status for SLDHA",
                'user' => "Dear sir,",
                'body' => "There was a request to approve Enlistment Application form for SLDHA.
                        Please visit and approve this application using the below link.",
                'token' => $token
            ];

            Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplicationtwo($details));

            return back()->with('success',"Form Submitted Successfully...!")->withInput();
        }else{
            return back()->with('fail',"Something went wrong..!")->withInput();

        }
    }



     public function form_two_approval(Request $request){

        // dd($request);

        $request->validate([
            'form_id' => 'required',
            'applicant_email'=>'required',
            'name_of_head'=>'required',
            'designation_of_head'=>'required',
            'comments_of_head'=>'nullable|regex:/^[\pL\s\0-9]+$/u|string|max:255',
            'approve_revert_date'=>'date_format:Y-m-d|required',
            'signed'=>'required',
            'status'=>'required'
        ]);

        $id = $request->form_id;

       $result = DB::table('form_two')
            ->where('id', $id)
            ->update([
            'signature_of_head' => $request->signed,
            'name_of_head' => $request->name_of_head,
            'designation_of_head' => $request->designation_of_head,
            'approve_revert_date' => $request->approve_revert_date,
            'status' => $request->status,
            'lastupdate'=> now()
        ]);

              if(!$request->comments_of_head ==null){
                     DB::table('form_two_comment')->insert([
                        'form_two_id'=> $id,
                        'comment'=> $request->comments_of_head,
                        'created_date'=> now()
                    ]);
                }

        if($result){

                if($request->status == 1){

               $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form approved by Head of Institution."
                ];

               Mail::to($request->applicant_email)->send(new \App\Mail\Approvedapplication($details));

           } else {

            $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form rejected by Head of Institution.Please try again."
                ];

               Mail::to($request->applicant_email)->send(new \App\Mail\Approvedapplication($details));

         }

            return back()->with('success',"Form Submitted Successfully...!")->withInput();
        }else{
            return back()->with('fail',"Something went wrong..!")->withInput();

        }

    }

      public function load_request_approval_form_moh_two($id)
    {

        $id = $id;

       $form_one_data =  DB::table('form_one')
            ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
            ->where('form_two.id', $id)
            ->orderBy('form_two_comment.id','desc')
            ->select('form_one.*','form_one_file_upload.file_path','form_one_file_upload.file_name','form_two_comment.comment','form_two.*')->first();

               $form_two_developer = DB::table('developer_team')
       ->leftjoin('form_two', 'form_two.id', '=', 'developer_team.form_two_id')
     ->where('form_two.id',$id)
     ->select('developer_team.*')->get();



             //Form one Owner Category
            $form_one_owner_category = DB::table('form_one_owner_category')
           ->leftjoin('form_one', 'form_one.id', '=', 'form_one_owner_category.form_one_id')
           ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
           ->where('form_two.id',$id)->get();

           if(!($form_one_owner_category== Null)){
            $owners_category_01 = null;
            $owners_category_02 = null;
            $owners_category_03 = null;
            $owners_category_04 = null;
            $owners_category_05 = null;


            foreach($form_one_owner_category as $form_one_owner){
                if($form_one_owner->field_value == "Local government"){
                    $owners_category_01 = "Local government";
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
           $form_one_user_category = DB::table('form_one_user_category')
           ->leftjoin('form_one', 'form_one.id', '=', 'form_one_user_category.form_one_id')
           ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
           ->where('form_two.id',$id)->get();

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

          $form_one_deliverables = DB::table('form_one_deliverables')
           ->leftjoin('form_one', 'form_one.id', '=', 'form_one_deliverables.form_one_id')
           ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
           ->where('form_two.id',$id)->get();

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

           $form_one_funding_sources = DB::table('form_one_funding_source')
           ->leftjoin('form_one', 'form_one.id', '=', 'form_one_funding_source.form_one_id')
           ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
           ->where('form_two.id',$id)->get();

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
           $AllFiles = DB::table('form_one_file_upload')
           ->leftjoin('form_one', 'form_one.id', '=', 'form_one_file_upload.form_one_id')
           ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
           ->where('form_two.id',$id)->get();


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

              $AllFiles2 = DB::table('form_two_file_upload')
           ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
           ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
           ->where('form_two.id',$id)->get();

           if(!($AllFiles2 == Null)){
                $software_architectureFile = Null;
                $software_architecturePath = Null;
                $database_structureFile = Null;
                $database_structurePath = Null;
                $technical_standardsFile = Null;
                $technical_standardsPath = Null;
                $security_certificatesFile = Null;
                $security_certificatesPath = Null;

                foreach($AllFiles2 as $file){
                    if($file->file_path == 'uploads/software_architecture/'){
                        $software_architectureFile = $file->file_name;
                        $software_architecturePath =  "software_architecture";
                    }else if($file->file_path == 'uploads/database_structure/'){
                        $database_structureFile = $file->file_name;
                        $database_structurePath = "database_structure";
                    } else if($file->file_path == 'uploads/techAndinteratibility/'){
                        $technical_standardsFile = $file->file_name;
                        $technical_standardsPath = "techAndinteratibility";
                    } else if ($file->file_path == 'uploads/security_certificates/'){
                        $security_certificatesFile = $file->file_name;
                        $security_certificatesPath = "security_certificates";
                    }
                }

                $allFiles2 = [
                    "files" => [
                        "software_architectureFile"=> $software_architectureFile,
                        "database_structureFile"=> $database_structureFile,
                        "technical_standardsFile"=> $technical_standardsFile,
                        "security_certificatesFile"=> $security_certificatesFile,
                        "software_architecturePath"=> $software_architecturePath,
                        "database_structurePath"=> $database_structurePath,
                        "technical_standardsPath"=> $technical_standardsPath,
                        "security_certificatesPath"=> $security_certificatesPath
                    ]
                ];

           }

           // dd($form_one_data);

       // DB::table('form_one')->where('id', $id)->get();
          return view('form_two_pending_moh',compact('form_one_data','form_one_deliverables','ownerCategories','userCategories','deliverables', 'funding_sources', 'allFiles','allFiles2','form_two_developer'));
    }

       public function form_two_approval_moh(Request $request){

        $request->validate([
            'form_id' => 'required',
            'moh_status'=>'required'
        ]);

        $id = $request->form_id;

       $result = DB::table('form_two')
            ->where('id', $id)
            ->update([
            'lastupdate_user' => session('user_id'),
            'moh_status' => $request->moh_status,
            'moh_updated'=> now()
        ]);

        if($result){

        if($request->moh_status == 1){

               $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form approved by Ministry of Health and Published.
                        Please continue next level approval process through system"
                ];

               Mail::to($request->applicant_email)->send(new \App\Mail\Approvedapplication($details));
               Mail::to($request->email_of_head)->send(new \App\Mail\Approvedapplication($details));


           } else {

              $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "Your Enlistment Application form rejected by Ministry of Health.
                        Please try again."
                ];

               Mail::to($request->applicant_email)->send(new \App\Mail\Approvedapplication($details));
               Mail::to($request->email_of_head)->send(new \App\Mail\Approvedapplication($details));

           }

            return back()->with('success',"Form Submitted Successfully...!")->withInput();
        }else{
            return back()->with('fail',"Something went wrong..!")->withInput();

        }

    }

     //Form two Update
    public function form_two_edit(Request $request){

        $devArray = json_decode($request->developer);
        $id = $request->form_id;
        $request->validate([
            'applicant_signature'=>'',
            'applicant_name'=>'required',
            'applicant_contact'=>'required|numeric|digits:10',
            'applicant_email'=>'required|email',
            'applicant_designation'=>'required',
            'email_of_head'=>'required|email',
            'date'=>'date_format:Y-m-d|required',
            'signed'=>'required',
            'security_certificates_file_new'=>'mimes:docx,pdf|max:5120',
            'technical_standards_file_new'=>'mimes:docx,pdf|max:5120',
            'database_structure_new_file'=>'mimes:docx,pdf|max:5120',
            'software_architecture_new_file'=>'mimes:docx,pdf|max:5120'
        ]);

        $data = array();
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
        $data['applicant_signature']= $request->signed;
        $data['date'] = $request->date;
        $data['status'] = NULL;
        $data['moh_status'] = NULL;

               if($devArray != null){
  $devdeleteresult = DB::table('developer_team')->whereIn('form_two_id', [$id])->delete();
             foreach($devArray as $dev){
                if(!$dev ==null){
                    // dd($dev->name);
                     DB::table('developer_team')->insert([
                        'member_name'=> $dev->member_name,
                        'form_two_id'=> $id,
                        'member_email'=> $dev->member_email
                    ]);
                }
            }
        }


        // check if there are new files
        if ($request->hasFile('software_architecture_new_file') || $request->hasFile('database_structure_new_file') || $request->hasFile('technical_standards_file_new') || $request->hasFile('security_certificates_file_new')) {

            //get already exist files from database
            $AllFiles = DB::table('form_two_file_upload')->where('form_two_id',$request->form_id)->get();

            if(!($AllFiles == Null)){
                 $software_architectureFile = Null;
                 $software_architecturePath = Null;
                 $database_structureFile = Null;
                 $database_structurePath = Null;
                 $technical_standardsFile = Null;
                 $technical_standardsPath = Null;
                 $security_certificatesFile = Null;
                 $security_certificatesPath = Null;

                 foreach($AllFiles as $file){
                     if($file->file_path == 'uploads/software_architecture/'){
                         $software_architectureFile = $file->file_name;
                         $software_architecturePath =  "software_architecture";
                     }else if($file->file_path == 'uploads/database_structure/'){
                         $database_structureFile = $file->file_name;
                         $database_structurePath = "database_structure";
                     } else if($file->file_path == 'uploads/techAndinteratibility/'){
                         $technical_standardsFile = $file->file_name;
                         $technical_standardsPath = "techAndinteratibility";
                     } else if($file->file_path == 'uploads/security_certificates/'){
                         $security_certificatesFile = $file->file_name;
                         $security_certificatesPath = "security_certificates";
                     }
                 }

                 //create array with file names and file paths
                 $allFiles = [
                     "files" => [
                         "software_architectureFile"=> $software_architectureFile,
                         "software_architecturePath"=> $software_architecturePath,
                         "database_structureFile"=> $database_structureFile,
                         "database_structurePath"=> $database_structurePath,
                         "technical_standardsFile"=> $technical_standardsFile,
                         "technical_standardsPath"=> $technical_standardsPath,
                         "security_certificatesFile"=> $security_certificatesFile,
                         "security_certificatesPath"=> $security_certificatesPath,
                     ]
                 ];

                }

                if($request->hasFile('software_architecture_new_file')){
                    if($allFiles['files']['software_architectureFile']){
                        //if already exist file get its public path
                        $oldfile = public_path('uploads'."\\".$allFiles['files']['software_architectureFile']."\\".$allFiles['files']['software_architectureFile']);
                        //delete alredy exists file
                        if( File::exists($oldfile) ) {
                            File::delete($oldfile);
                        }

                        //delete that record from database
                        $software_architecturedeleteresult = DB::table('form_two_file_upload')->whereIn('file_name', [$allFiles['files']['software_architectureFile']])->delete();

                        //get new file and update
                        $file2 = $request->file('software_architecture_new_file');
                        $path2 = "uploads/software_architecture/";
                        $uploaded2 = $file2->move(public_path($path2),'software_architecture_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_two_file_upload')->insert([
                            "form_two_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'software_architecture_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }else{
                        //there are no any exist file normally add file to public_path al well as database
                        $file2 = $request->file('software_architecture_new_file');
                        $path2 = "uploads/software_architecture/";
                        $uploaded2 = $file2->move(public_path($path2),'software_architecture_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_two_file_upload')->insert([
                            "form_two_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'software_architecture_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }
                }

                 if($request->hasFile('database_structure_new_file')){
                    if($allFiles['files']['database_structureFile']){
                        //if already exist file get its public path
                        $oldfile = public_path('uploads'."\\".$allFiles['files']['database_structureFile']."\\".$allFiles['files']['database_structureFile']);
                        //delete alredy exists file
                        if( File::exists($oldfile) ) {
                            File::delete($oldfile);
                        }

                        //delete that record from database
                        $software_architecturedeleteresult = DB::table('form_two_file_upload')->whereIn('file_name', [$allFiles['files']['database_structureFile']])->delete();

                        //get new file and update
                        $file2 = $request->file('database_structure_new_file');
                        $path2 = "uploads/database_structure/";
                        $uploaded2 = $file2->move(public_path($path2),'database_structure_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_two_file_upload')->insert([
                            "form_two_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'database_structure_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }else{
                        //there are no any exist file normally add file to public_path al well as database
                        $file2 = $request->file('database_structure_new_file');
                        $path2 = "uploads/database_structure/";
                        $uploaded2 = $file2->move(public_path($path2),'database_structure_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_two_file_upload')->insert([
                            "form_two_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'database_structure_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }
                }

                if($request->hasFile('technical_standards_file_new')){
                    if($allFiles['files']['technical_standardsFile']){
                        //if already exist file get its public path
                        $oldfile = public_path('uploads'."\\".$allFiles['files']['technical_standardsFile']."\\".$allFiles['files']['technical_standardsFile']);
                        //delete alredy exists file
                        if( File::exists($oldfile) ) {
                            File::delete($oldfile);
                        }

                        //delete that record from database
                        $software_architecturedeleteresult = DB::table('form_two_file_upload')->whereIn('file_name', [$allFiles['files']['technical_standardsFile']])->delete();

                        //get new file and update
                        $file2 = $request->file('technical_standards_file_new');
                        $path2 = "uploads/techAndinteratibility/";
                        $uploaded2 = $file2->move(public_path($path2),'techAndinteratibility_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_two_file_upload')->insert([
                            "form_two_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'techAndinteratibility_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }else{
                        //there are no any exist file normally add file to public_path al well as database
                        $file2 = $request->file('technical_standards_file_new');
                        $path2 = "uploads/techAndinteratibility/";
                        $uploaded2 = $file2->move(public_path($path2),'techAndinteratibility_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_two_file_upload')->insert([
                            "form_two_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'techAndinteratibility_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }
                }

                   if($request->hasFile('security_certificates_file_new')){
                    if($allFiles['files']['security_certificatesFile']){
                        //if already exist file get its public path
                        $oldfile = public_path('uploads'."\\".$allFiles['files']['security_certificatesFile']."\\".$allFiles['files']['security_certificatesFile']);
                        //delete alredy exists file
                        if( File::exists($oldfile) ) {
                            File::delete($oldfile);
                        }

                        //delete that record from database
                        $software_architecturedeleteresult = DB::table('form_two_file_upload')->whereIn('file_name', [$allFiles['files']['security_certificatesFile']])->delete();

                        //get new file and update
                        $file2 = $request->file('security_certificates_file_new');
                        $path2 = "uploads/security_certificates/";
                        $uploaded2 = $file2->move(public_path($path2),'security_certificates_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_two_file_upload')->insert([
                            "form_two_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'security_certificates_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }else{
                        //there are no any exist file normally add file to public_path al well as database
                        $file2 = $request->file('security_certificates_file_new');
                        $path2 = "uploads/security_certificates/";
                        $uploaded2 = $file2->move(public_path($path2),'security_certificates_'.$request->form_id.'.'.$file2->getClientOriginalExtension());

                        DB::table('form_two_file_upload')->insert([
                            "form_two_id"=> $request->form_id,
                            "file_type" => $file2->getClientOriginalExtension(),
                            "file_path" => $path2,
                            "file_name" => 'security_certificates_'.$request->form_id.'.'.$file2->getClientOriginalExtension(),
                            "upload_time"=> now(),
                        ]);
                    }
                }

        }

        //Update genaral elements
        $result = DB::table('form_two')
                ->where('id', '=',$request->form_id )
                ->update($data);

                $token = Crypt::encryptString($id);

               $details = [
                    'title' => "Enlistment Application Status for SLDHA",
                    'user' => "Dear sir,",
                    'body' => "There was a request to approve Enlistment Application form for SLDHA.
                        Please visit and approve this application using the below link.",
                    'token' => $token
                ];

               Mail::to($request->email_of_head)->send(new \App\Mail\Pendingapplicationtwo($details));

        return back()->with('success',"Form Submitted Successfully...!")->withInput();

    }


}


