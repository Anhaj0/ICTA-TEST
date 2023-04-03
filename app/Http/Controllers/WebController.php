<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Encryption\DecryptException;
use App\Http\Controllers\array_pluck;
use File;
use Response;
use Exception;

class WebController extends Controller
{

    public function index()
    {
        $health_systems = DB::select('select * from health_system');

        return view('map' , compact('health_systems'));
    }

    public function register()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=1+%3D+1&f=json&outFields=objectid_1%2Chospital_n%2Chospital_i%2Chospital_c%2Chospital_type%2Caddress%2Cx_coordina%2Cy_coordina&returnGeometry=false", // your preferred link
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

        $institution_types = DB::select('select * from other_institution_types where availability= 1');
        $institutions = DB::select('select id, institution_name from other_institution');

        return view('user.register', compact('allInstitutions', 'institution_types', 'institutions'));
    }

    public function login()
    {
        return view('user.login');
    }

    public function forgot_pwd()
    {
        return view('user.forgot');
    }

    public function form_one_new()
    {

        $curl = curl_init();

        $uid = session('user_id');

        $institutionID = DB::table('user')->select('organization_id')->where('id', '=', $uid)->first();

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
            // dd($institutions_list);

            $allInstitutions = $institutions_list["features"];
        }

        // $user = form_one::where('user_id', $uid)->exists();
        $user = DB::table('form_one')->where('user_id', $uid)->first();

        if ($user) {
            $user = 1;
        } else {
            $user = 0;
        }

        $systems = DB::select('select * from health_system where status= 1');

        // $allInstitutions =["allInstitutions"=>DB::table('institution')->get()];

        return view('form_one', compact('allInstitutions', 'user', 'systems'));
    }

    //  public function form_two_new()
    // {

    //      $curl = curl_init();

    // curl_setopt_array($curl, array(
    //     CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=1+%3D+1&f=json&outFields=objectid_1%2Chospital_n%2Chospital_c%2Caddress%2Cx_coordina%2Cy_coordina&returnGeometry=false",// your preferred link
    //     CURLOPT_RETURNTRANSFER => true,
    //     CURLOPT_ENCODING => "",
    //     CURLOPT_TIMEOUT => 30000,
    //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //     CURLOPT_CUSTOMREQUEST => "GET",
    //     CURLOPT_HTTPHEADER => array(
    //         // Set Here Your Requesred Headers
    //         'Content-Type: application/json',
    //     ),
    // ));
    // $response = curl_exec($curl);
    // $err = curl_error($curl);
    // curl_close($curl);

    // if ($err) {
    //     echo "cURL Error #:" . $err;
    // } else {

    //   $institutions_list = json_decode($response, true);

    //   $allInstitutions = $institutions_list["features"];

    // }

    //   // $allInstitutions =["allInstitutions"=>DB::table('institution')->get()];

    //    return view('form_two',compact('allInstitutions'));

    // }

    public function form_two_get($id)
    {


        $form_one_data =  DB::table('form_one')
            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_one_deliverables', 'form_one_deliverables.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_one_comment', 'form_one_comment.form_one_id', '=', 'form_one.id')
           // ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->where('form_one.id', $id)
            ->select('form_one.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_one_deliverables.field_value', 'form_one_comment.comment', 'form_one.id as id')->first();


        $form_one_deliverables = DB::table('form_one_deliverables')
            ->where('form_one_id', $id)
            ->select('form_one_deliverables.*')->get();

        $form_two_developer = DB::table('developer_team')
            ->leftjoin('form_two', 'form_two.id', '=', 'developer_team.form_two_id')
            ->where('form_two.form_one_id', $id)
            ->select('developer_team.*')->get();

        //Form one Owner Category
        $form_one_owner_category = DB::table('form_one_owner_category')->where('form_one_id', $id)->get();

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
        $form_one_user_category = DB::table('form_one_user_category')->where('form_one_id', $id)->get();
       // dd($form_one_user_category);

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
          //  dd($userCategories);
        }

        //form 1 deliverables

        $form_one_deliverables = DB::table('form_one_deliverables')->where('form_one_id', $id)->get();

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

        $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id', $id)->get();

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
        $AllFiles = DB::table('form_one_file_upload')->where('form_one_id', $id)->get();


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
      //  dd($form_one_data);


        return view('form_two', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles', 'form_two_developer'));
    }

    public function form_two_without_id()
    {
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
            // dd($institutions_list);

            $allInstitutions = $institutions_list["features"];
        }

        $systems = DB::select('select * from health_system where status= 1');
        // $allInstitution =curl_exec($curl)->distinct();
        // dd($allInstitution);

        // return view('form_two', compact('allInstitutions'));
        //  dd($allInstitutions);
        return view('form_two_without_id', compact('allInstitutions', 'systems'));
    }

    public function form_three_new()
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=1+%3D+1&f=json&outFields=objectid_1%2Chospital_n%2Chospital_c%2Caddress%2Cx_coordina%2Cy_coordina&returnGeometry=false", // your preferred link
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

        $implemented_places = [];

        return view('form_three', compact('allInstitutions','implemented_places'));
    }

    public function overview(Request $request)
    {

        $id = request()->query('d');

        $health_systems = DB::table(DB::raw("(
            SELECT system_name,institution_name
            FROM form_one
            WHERE form_one.institution_id = $id AND form_one.publish_status = 1
            UNION
            SELECT system_name, institution_name
            FROM form_two
            WHERE form_two.institution_id = $id AND form_two.publish_status = 1
            UNION
            SELECT system_name , institution_name
            FROM form_three
            WHERE form_three.institution_id = $id AND form_three.publish_status = 1
        ) AS t"))
            ->select('system_name', 'institution_name')
            ->get();
        // dd($health_systems);
        return view('overview', compact(
            'health_systems',
            'id'
        ));
    }

    public function overview_new(Request $request)
    {
        $datas = explode(',', $request->h_system);

        // dd($request -> h_system);
        $health_s = $datas[0];
        $id = $datas[1];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/" . $id . "?f=json", // your preferred link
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

            $institution = json_decode($response, true);
        }

        $formOneData = null;
        $formTwoData = null;
        $formThreeData = null;


        $one_status = DB::table('form_one')->where('form_one.institution_id', '=', $id)->where('form_one.system_name', '=', $health_s);
        $two_status = DB::table('form_two')->where('form_two.institution_id', '=', $id)->where('form_two.system_name', '=', $health_s);
        $three_status = DB::table('form_three')->where('form_three.institution_id', '=', $id)->where('form_three.system_name', '=', $health_s);


        // dd($health_systems,$formData);

        // form one data
        if ($one_status != null) {
            $formOneData = DB::table('form_one')->leftjoin('form_one_funding_source', 'form_one_funding_source.form_one_id', '=', 'form_one.id')->where('form_one.institution_id', '=', $id)->where('form_one.system_name', '=', $health_s)->where('form_one.moh_status', '=', '1')->Where('form_one.status', '=', '1')->Where('form_one.publish_status', '=', '1')->first();

            $funding_source = DB::table('form_one_funding_source')->leftjoin('form_one', 'form_one_funding_source.form_one_id', '=', 'form_one.id')->where('form_one.institution_id', '=', $id)->where('form_one.moh_status', '=', '1')->Where('form_one.status', '=', '1')->get();

            $owner_category = DB::table('form_one_owner_category')->leftjoin('form_one', 'form_one_owner_category.form_one_id', '=', 'form_one.id')->where('form_one.institution_id', '=', $id)->where('form_one.moh_status', '=', '1')->Where('form_one.status', '=', '1')->get();

            $user_category = DB::table('form_one_user_category')->leftjoin('form_one', 'form_one_user_category.form_one_id', '=', 'form_one.id')->where('form_one.institution_id', '=', $id)->where('form_one.moh_status', '=', '1')->Where('form_one.status', '=', '1')->get();
        }

        // form two data

        if ($two_status != null) {
            $formTwoData = DB::table('form_two')->select('id', 'developer_name', 'developer_contact', 'developer_email', 'principal_contact', 'principal_email', 'piloting_duration', 'piloted_institution', 'principal_contact', 'software_architecture', 'database_structure', 'technical_standards', 'security_certificates')->where('form_two.institution_id', '=', $id)->where('form_two.system_name', '=', $health_s)->where('moh_status', '=', '1')->Where('status', '=', '1')->first();

            $funding_source = DB::table('form_two_funding_source')->leftjoin('form_two', 'form_two_funding_source.form_two_id', '=', 'form_two.id')->where('form_two.institution_id', '=', $id)->where('form_two.moh_status', '=', '1')->Where('form_two.status', '=', '1')->get();

            $owner_category = DB::table('form_two_owner_category')->leftjoin('form_two', 'form_two_owner_category.form_two_id', '=', 'form_two.id')->where('form_two.institution_id', '=', $id)->where('form_two.moh_status', '=', '1')->Where('form_two.status', '=', '1')->get();

            $user_category = DB::table('form_two_user_category')->leftjoin('form_two', 'form_two_user_category.form_two_id', '=', 'form_two.id')->where('form_two.institution_id', '=', $id)->where('form_two.moh_status', '=', '1')->Where('form_two.status', '=', '1')->get();
        }

        //  form_three_Data

        if ($three_status != null) {
            $formThreeData = DB::table('form_three')->select('clients', 'current_users', 'full_users', 'geographic_scope', 'outcome', 'implemented_place', 'implementation_duration', 'no_of_health_workers')->where('form_three.institution_id', '=', $id)->where('form_three.system_name', '=', $health_s)->where('moh_status', '=', '1')->where('status', '=', '1')->first();
        }

        $AllFiles2 = DB::table('form_two_file_upload')
            ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
            ->where('form_one.institution_id', $id)->where('form_two.moh_status', '=', '1')->Where('form_two.status', '=', '1')->get();

        $form_two_developer = DB::table('developer_team')
            ->leftjoin('form_two', 'form_two.id', '=', 'developer_team.form_two_id')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
            ->where('form_one.institution_id', $id)->where('form_two.moh_status', '=', '1')->Where('form_two.status', '=', '1')->get();
        // ->where('form_two.id',$id)
        // ->select('developer_team.*')->get();

        // dd($form_two_developer);

        if (!($AllFiles2 == Null)) {
            $software_architectureFile = Null;
            $software_architecturePath = Null;
            $database_structureFile = Null;
            $database_structurePath = Null;
            $technical_standardsFile = Null;
            $technical_standardsPath = Null;
            $security_certificatesFile = Null;
            $security_certificatesPath = Null;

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
                }
            }

            $allFiles2 = [
                "files" => [
                    "software_architectureFile" => $software_architectureFile,
                    "database_structureFile" => $database_structureFile,
                    "technical_standardsFile" => $technical_standardsFile,
                    "security_certificatesFile" => $security_certificatesFile,
                    "software_architecturePath" => $software_architecturePath,
                    "database_structurePath" => $database_structurePath,
                    "technical_standardsPath" => $technical_standardsPath,
                    "security_certificatesPath" => $security_certificatesPath
                ]
            ];
        }

        $AllFiles = DB::table('form_three_file_upload')
            ->leftjoin('form_three', 'form_three.id', '=', 'form_three_file_upload.form_three_id')
            ->leftjoin('form_two', 'form_two.id', '=', 'form_three.form_two_id')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
            ->where('form_one.institution_id', $id)->get();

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

        return view('overview_new', compact(
            'allFiles2',
            'form_two_developer',
            'institution',
            'formOneData',
            'formTwoData',
            'formThreeData',
            'funding_source',
            'owner_category',
            'user_category',
            'allFiles'
        ));
    }

    // public function overview(Request $request)
    // {

    //     $id = request()->query('d');

    //     $curl = curl_init();

    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/" . $id . "?f=json", // your preferred link
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => "",
    //         CURLOPT_TIMEOUT => 30000,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => "GET",
    //         CURLOPT_HTTPHEADER => array(
    //             // Set Here Your Requesred Headers
    //             'Content-Type: application/json',
    //         ),
    //     ));
    //     $response = curl_exec($curl);
    //     $err = curl_error($curl);
    //     curl_close($curl);

    //     if ($err) {
    //         echo "cURL Error #:" . $err;
    //     } else {

    //         $institution = json_decode($response, true);
    //     }

    //     $formOneData = null;
    //     $formTwoData = null;
    //     $formThreeData = null;

    //     $formOneData = DB::table('form_one')->leftjoin('form_one_funding_source', 'form_one_funding_source.form_one_id', '=', 'form_one.id')->where('form_one.institution_id', '=', $id)->where('form_one.moh_status', '=', '1')->Where('form_one.status', '=', '1')->first();

    //     $funding_source = DB::table('form_one_funding_source')->leftjoin('form_one', 'form_one_funding_source.form_one_id', '=', 'form_one.id')->where('form_one.institution_id', '=', $id)->where('form_one.moh_status', '=', '1')->Where('form_one.status', '=', '1')->get();

    //     $owner_category = DB::table('form_one_owner_category')->leftjoin('form_one', 'form_one_owner_category.form_one_id', '=', 'form_one.id')->where('form_one.institution_id', '=', $id)->where('form_one.moh_status', '=', '1')->Where('form_one.status', '=', '1')->get();

    //     $user_category = DB::table('form_one_user_category')->leftjoin('form_one', 'form_one_user_category.form_one_id', '=', 'form_one.id')->where('form_one.institution_id', '=', $id)->where('form_one.moh_status', '=', '1')->Where('form_one.status', '=', '1')->get();


    //     if ($formOneData) {
    //         $formTwoData = DB::table('form_two')->select('id', 'developer_name', 'developer_contact', 'developer_email', 'principal_contact', 'principal_email', 'piloting_duration', 'piloted_institution', 'principal_contact', 'software_architecture', 'database_structure', 'technical_standards', 'security_certificates')->where('form_one_id', '=', $formOneData->form_one_id)->where('moh_status', '=', '1')->Where('status', '=', '1')->first();
    //     }

    //     // dd($formTwoData);

    //     if ($formTwoData) {
    //         $formThreeData = DB::table('form_three')->select('clients', 'current_users', 'full_users', 'geographic_scope', 'outcome', 'implemented_place', 'implementation_duration', 'no_of_health_workers')->where('form_two_id', '=', $formTwoData->id)->where('moh_status', '=', '1')->where('status', '=', '1')->first();
    //     }



    //     $AllFiles2 = DB::table('form_two_file_upload')
    //         ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
    //         ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
    //         ->where('form_one.institution_id', $id)->where('form_two.moh_status', '=', '1')->Where('form_two.status', '=', '1')->get();

    //     $form_two_developer = DB::table('developer_team')
    //         ->leftjoin('form_two', 'form_two.id', '=', 'developer_team.form_two_id')
    //         ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
    //         ->where('form_one.institution_id', $id)->where('form_two.moh_status', '=', '1')->Where('form_two.status', '=', '1')->get();
    //     // ->where('form_two.id',$id)
    //     // ->select('developer_team.*')->get();

    //     // dd($form_two_developer);

    //     if (!($AllFiles2 == Null)) {
    //         $software_architectureFile = Null;
    //         $software_architecturePath = Null;
    //         $database_structureFile = Null;
    //         $database_structurePath = Null;
    //         $technical_standardsFile = Null;
    //         $technical_standardsPath = Null;
    //         $security_certificatesFile = Null;
    //         $security_certificatesPath = Null;

    //         foreach ($AllFiles2 as $file) {
    //             if ($file->file_path == 'uploads/software_architecture/') {
    //                 $software_architectureFile = $file->file_name;
    //                 $software_architecturePath =  "software_architecture";
    //             } else if ($file->file_path == 'uploads/database_structure/') {
    //                 $database_structureFile = $file->file_name;
    //                 $database_structurePath = "database_structure";
    //             } else if ($file->file_path == 'uploads/techAndinteratibility/') {
    //                 $technical_standardsFile = $file->file_name;
    //                 $technical_standardsPath = "techAndinteratibility";
    //             } else if ($file->file_path == 'uploads/security_certificates/') {
    //                 $security_certificatesFile = $file->file_name;
    //                 $security_certificatesPath = "security_certificates";
    //             }
    //         }

    //         $allFiles2 = [
    //             "files" => [
    //                 "software_architectureFile" => $software_architectureFile,
    //                 "database_structureFile" => $database_structureFile,
    //                 "technical_standardsFile" => $technical_standardsFile,
    //                 "security_certificatesFile" => $security_certificatesFile,
    //                 "software_architecturePath" => $software_architecturePath,
    //                 "database_structurePath" => $database_structurePath,
    //                 "technical_standardsPath" => $technical_standardsPath,
    //                 "security_certificatesPath" => $security_certificatesPath
    //             ]
    //         ];
    //     }

    //     $AllFiles = DB::table('form_three_file_upload')
    //         ->leftjoin('form_three', 'form_three.id', '=', 'form_three_file_upload.form_three_id')
    //         ->leftjoin('form_two', 'form_two.id', '=', 'form_three.form_two_id')
    //         ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
    //         ->where('form_one.institution_id', $id)->get();

    //     if (!($AllFiles == Null)) {
    //         $outcomeFile = Null;
    //         $outcomeFilePath = Null;
    //         $implemented_detailsFile = Null;
    //         $implemented_detailsFilePath = Null;

    //         foreach ($AllFiles as $file) {
    //             if ($file->file_path == 'uploads/outcome/') {
    //                 $outcomeFile = $file->file_name;
    //                 $outcomeFilePath =  "outcome";
    //             } else if ($file->file_path == 'uploads/implemented_details/') {
    //                 $implemented_detailsFile = $file->file_name;
    //                 $implemented_detailsFilePath = "implemented_details";
    //             }
    //         }

    //         $allFiles = [
    //             "files" => [
    //                 "outcomeFile" => $outcomeFile,
    //                 "implemented_detailsFile" => $implemented_detailsFile,
    //                 "outcomeFilePath" => $outcomeFilePath,
    //                 "implemented_detailsFilePath" => $implemented_detailsFilePath
    //             ]
    //         ];
    //     }

    //     return view('overview', compact('allFiles2', 'form_two_developer', 'institution', 'formOneData', 'formTwoData', 'formThreeData', 'funding_source', 'owner_category', 'user_category', 'allFiles'));
    // }

    function application_one_load()
    {
        return view('form_one');
    }

    function get_institution(Request $request)
    {

        $id = $request->id;

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/" . $id . "?f=json", // your preferred link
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
            // print_r(json_decode($response));
            //   $institutions_list = json_decode($response, true);

            // $Institution = $institutions_list["features"];

            return response()->json($response);
        }
    }


    public function load_submitted_forms_one()
    {

        $id = session('user_id');
        $user_category = session('user_category');

        $user_details = DB::table('user')->where('id', $id)->first();

        $institution_id = $user_details->organization_id;

        if ($user_category == 'MOH - Health Information Unit Users') {

            $form_one_data = DB::table('form_one')
                ->select('form_one.*', 'user.user_category')
                ->leftjoin('user', 'user.id', '=', 'form_one.user_id')
                ->get();
        } else {

            $form_one_data = DB::table('form_one')
                ->select('form_one.*', 'user.user_category')
                ->leftjoin('user', 'user.id', '=', 'form_one.user_id')
                ->where('form_one.institution_id', $institution_id)
                ->get();
        }

        $formTwoCheck = DB::table('form_two')->where('user_id', '=', $id)->first();

        return view('pending_forms', compact('form_one_data', 'formTwoCheck'));
    }

    public function load_submitted_forms_two()
    {
        $id = session('user_id');
        $user_category = session('user_category');

        $user_details = DB::table('user')->where('id', $id)->first();

        $institution_id = $user_details->organization_id;

        if ($user_category == 'MOH - Health Information Unit Users') {

            $form_one_data = DB::table('form_one')
                ->select('form_one.*', 'form_two.*', 'user.user_category')
                ->leftjoin('user', 'user.id', '=', 'form_one.user_id')
                ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                ->get();
        } else {

            $form_one_data = DB::table('form_one')
                ->select('form_one.*', 'form_two.*', 'user.user_category')
                ->leftjoin('user', 'user.id', '=', 'form_one.user_id')
                ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                ->where('form_one.institution_id', $institution_id)
                ->get();
        }

        //        If form 2 adding without form 1 form_one_data is null. So need to use another if statement
        if ($form_one_data->isEmpty()) {
            $form_one_data = DB::table('form_two')->where('institution_id', $institution_id)->get();
        }


        $formThreeCheck = DB::table('form_three')->where('user_id', '=', $id)->first();
     //   dd($form_one_data);

        return view('pending_forms_02', compact('form_one_data', 'formThreeCheck'));
    }

    public function load_submitted_forms_three()
    {
        $id = session('user_id');
        $user_category = session('user_category');

        $user_details = DB::table('user')->where('id', $id)->first();

        $institution_id = $user_details->organization_id;

        if ($user_category == 'MOH - Health Information Unit Users') {

            $form_one_data = DB::table('form_three')->get();

//            $form_one_data = DB::table('form_one')
//                ->select('form_one.*', 'form_two.*', 'form_three.*', 'user.user_category')
//                ->leftjoin('user', 'user.id', '=', 'form_one.user_id')
//                ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//                ->join('form_three', 'form_three.form_two_id', '=', 'form_two.id')
//                ->get();

//            if ($form_one_data->isEmpty()) {
//                $form_one_data = DB::table('form_three')->get();
//            }
        } else {

            $form_one_data = DB::table('form_three')->where('institution_id', $institution_id)->get();

//            $form_one_data = DB::table('form_one')
//                ->select('form_one.*', 'form_two.*', 'form_three.*', 'user.user_category')
//                ->leftjoin('user', 'user.id', '=', 'form_one.user_id')
//                ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//                ->join('form_three', 'form_three.form_two_id', '=', 'form_two.id')
//                ->where('form_one.institution_id', $institution_id)
//                ->get();
//
//            if ($form_one_data->isEmpty()) {
//                $form_one_data = DB::table('form_three')->where('institution_id', $institution_id)->get();
//            }
        }

//        if ($form_one_data->isEmpty()) {
//            $form_one_data = DB::table('form_three')->where('institution_id', $institution_id)->get();
//        }

        // $form_one_data = DB::table('form_one')
        //  ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
        //   ->join('form_three', 'form_three.form_two_id', '=', 'form_two.id')
        //    ->select('form_one.*','form_two.*','form_three.*')->get();
      //  dd($form_one_data);
        return view('pending_forms_03', compact('form_one_data'));
    }

    public function load_request_approval_form($token)
    {
        if ($token) {

            try {
                $id = Crypt::decryptString($token);

                $form_one_data =  DB::table('form_one')
                    ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
                    ->leftjoin('form_one_deliverables', 'form_one_deliverables.form_one_id', '=', 'form_one.id')
                    ->leftjoin('form_one_comment', 'form_one_comment.form_one_id', '=', 'form_one.id')
                    ->where('form_one.id', $id)
                    ->orderBy('form_one_comment.id', 'desc')
                    ->select('form_one.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_one_deliverables.field_value', 'form_one_comment.comment')->first();

                //     $institution_id = $form_one_data->institution_id;

                //      $curl = curl_init();

                // curl_setopt_array($curl, array(
                //     CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/$institution_id?f=json",// your preferred link
                //     CURLOPT_RETURNTRANSFER => true,
                //     CURLOPT_ENCODING => "",
                //     CURLOPT_TIMEOUT => 30000,
                //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                //     CURLOPT_CUSTOMREQUEST => "GET",
                //     CURLOPT_HTTPHEADER => array(
                //         // Set Here Your Requesred Headers
                //         'Content-Type: application/json',
                //     ),
                // ));
                // $response = curl_exec($curl);
                // $err = curl_error($curl);
                // curl_close($curl);

                // if ($err) {
                //     echo "cURL Error #:" . $err;
                // } else {

                //     $institution = json_decode($response, true);
                //     $specificInstitution = $institution["feature"]["attributes"];

                // }

                $form_one_deliverables = DB::table('form_one_deliverables')
                    ->where('form_one_id', $id)
                    ->select('form_one_deliverables.*')->get();

                //Form one Owner Category
                $form_one_owner_category = DB::table('form_one_owner_category')->where('form_one_id', $id)->get();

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
                $form_one_user_category = DB::table('form_one_user_category')->where('form_one_id', $id)->get();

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

                $form_one_deliverables = DB::table('form_one_deliverables')->where('form_one_id', $id)->get();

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

                $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id', $id)->get();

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
                $AllFiles = DB::table('form_one_file_upload')->where('form_one_id', $id)->get();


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


                return view('form_one_pending', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles'));
            } catch (DecryptException $e) {
                abort(404);
            }
        } else {
            abort(404);
        }
    }

    public function load_request_approval_form_login($id){
        if ($id) {

            try {
             //   $id = Crypt::decryptString($token);

                $form_one_data =  DB::table('form_one')
                    ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
                    ->leftjoin('form_one_deliverables', 'form_one_deliverables.form_one_id', '=', 'form_one.id')
                    ->leftjoin('form_one_comment', 'form_one_comment.form_one_id', '=', 'form_one.id')
                    ->where('form_one.id', $id)
                    ->orderBy('form_one_comment.id', 'desc')
                    ->select('form_one.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_one_deliverables.field_value', 'form_one_comment.comment')->first();


                $form_one_deliverables = DB::table('form_one_deliverables')
                    ->where('form_one_id', $id)
                    ->select('form_one_deliverables.*')->get();

                //Form one Owner Category
                $form_one_owner_category = DB::table('form_one_owner_category')->where('form_one_id', $id)->get();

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
                $form_one_user_category = DB::table('form_one_user_category')->where('form_one_id', $id)->get();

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

                $form_one_deliverables = DB::table('form_one_deliverables')->where('form_one_id', $id)->get();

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

                $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id', $id)->get();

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
                $AllFiles = DB::table('form_one_file_upload')->where('form_one_id', $id)->get();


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


                return view('form_one_pending', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles'));
            } catch (DecryptException $e) {
                abort(404);
            }
        } else {
            abort(404);
        }
    }

    public function load_request_approval_form_two($token)
    {
        if ($token) {

            try {
                $id = Crypt::decryptString($token);

                // dd($id);

                //                $form_one_data =  DB::table('form_one')
                //                    ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
                //                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                //                    ->leftjoin('form_one_deliverables', 'form_one_deliverables.form_one_id', '=', 'form_one.id')
                //                    ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
                //                    ->where('form_two.id', $id)
                //                    ->orderBy('form_two_comment.id', 'desc')
                //                    ->select('form_one.*', 'form_two.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_one_deliverables.field_value', 'form_two_comment.comment')->first();

                $form_one_data =  DB::table('form_two')
                    ->leftjoin('form_two_file_upload', 'form_two_file_upload.form_two_id', '=', 'form_two.id')
                    ->leftjoin('form_two_deliverables', 'form_two_deliverables.form_two_id', '=', 'form_two.id')
                    ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
                    ->where('form_two.id', $id)
                    ->orderBy('form_two_comment.id', 'desc')
                    ->select('form_two.*', 'form_two_file_upload.file_path', 'form_two_file_upload.file_name', 'form_two_deliverables.field_value', 'form_two_comment.comment')->first();
                //                if ($form_one_data == null){
                //                    $form_one_data = DB::table('form_two')->where('form_two.id', $id)->first();
                //                }
                //  dd($form_one_data);


                $form_two_developer = DB::table('developer_team')
                    ->leftjoin('form_two', 'form_two.id', '=', 'developer_team.form_two_id')
                    ->where('form_two.id', $id)
                    ->select('developer_team.*')->get();

                $form_one_deliverables = DB::table('form_one_deliverables')
                    ->where('form_one_id', $id)
                    ->select('form_one_deliverables.*')->get();

                //                $form_two_comment_array = DB::table('form_two_comment')->where('form_two_id', $id)->get();
                //                $form_two_comment = $form_two_comment_array[0]->comment;
                //  dd($form_two_comment);

                //Form one Owner Category
                $form_one_owner_category = DB::table('form_one_owner_category')
                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_owner_category.form_one_id')
                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                    ->where('form_two.id', $id)->get();

                if ($form_one_owner_category->isEmpty()) {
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

                //                $form_one_user_category = DB::table('form_one_user_category')
                //                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_user_category.form_one_id')
                //                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                //                    ->where('form_two.id', $id)->get();
                $form_one_user_category = DB::table('form_two_user_category')->where('form_two_id', $id)->get();

                // dd($form_one_user_category);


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

                if ($form_one_deliverables->isEmpty()) {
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

                // $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id',$id)->get();
                $form_one_funding_sources = DB::table('form_one_funding_source')
                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_funding_source.form_one_id')
                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                    ->where('form_two.id', $id)->get();

                if ($form_one_funding_sources->isEmpty()) {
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
                $AllFiles = DB::table('form_two_file_upload')->where('form_two_id', $id)->get();

                //                $AllFiles = DB::table('form_one_file_upload')
                //                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_file_upload.form_one_id')
                //                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                //                    ->where('form_two.id', $id)->get();

                //  dd($AllFiles);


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

                // $AllFiles = DB::table('form_one_file_upload')->where('form_one_id',$id)->get();
                $AllFiles2 = DB::table('form_two_file_upload')
                    ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
                    ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
                    ->where('form_two.id', $id)->get();

                if (!($AllFiles2 == Null)) {
                    $software_architectureFile = Null;
                    $software_architecturePath = Null;
                    $database_structureFile = Null;
                    $database_structurePath = Null;
                    $technical_standardsFile = Null;
                    $technical_standardsPath = Null;
                    $security_certificatesFile = Null;
                    $security_certificatesPath = Null;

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
                        }
                    }

                    $allFiles2 = [
                        "files" => [
                            "software_architectureFile" => $software_architectureFile,
                            "database_structureFile" => $database_structureFile,
                            "technical_standardsFile" => $technical_standardsFile,
                            "security_certificatesFile" => $security_certificatesFile,
                            "software_architecturePath" => $software_architecturePath,
                            "database_structurePath" => $database_structurePath,
                            "technical_standardsPath" => $technical_standardsPath,
                            "security_certificatesPath" => $security_certificatesPath
                        ]
                    ];
                }

                // dd($allFiles2);
                // dd("done");
                //   dd($form_one_data);


                return view('form_two_pending', compact('form_one_data',  'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles', 'allFiles2', 'form_two_developer'));
            } catch (DecryptException $e) {
                abort(404);
            }
        } else {
            abort(404);
        }
    }

    public function load_request_approval_form_two_login($id){
        if ($id) {

            try {
              //  $id = Crypt::decryptString($token);

                // dd($id);

                //                $form_one_data =  DB::table('form_one')
                //                    ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
                //                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                //                    ->leftjoin('form_one_deliverables', 'form_one_deliverables.form_one_id', '=', 'form_one.id')
                //                    ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
                //                    ->where('form_two.id', $id)
                //                    ->orderBy('form_two_comment.id', 'desc')
                //                    ->select('form_one.*', 'form_two.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_one_deliverables.field_value', 'form_two_comment.comment')->first();

                $form_one_data =  DB::table('form_two')
                    ->leftjoin('form_two_file_upload', 'form_two_file_upload.form_two_id', '=', 'form_two.id')
                    ->leftjoin('form_two_deliverables', 'form_two_deliverables.form_two_id', '=', 'form_two.id')
                    ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
                    ->where('form_two.id', $id)
                    ->orderBy('form_two_comment.id', 'desc')
                    ->select('form_two.*', 'form_two_file_upload.file_path', 'form_two_file_upload.file_name', 'form_two_deliverables.field_value', 'form_two_comment.comment')->first();
                //                if ($form_one_data == null){
                //                    $form_one_data = DB::table('form_two')->where('form_two.id', $id)->first();
                //                }
                //  dd($form_one_data);


                $form_two_developer = DB::table('developer_team')
                    ->leftjoin('form_two', 'form_two.id', '=', 'developer_team.form_two_id')
                    ->where('form_two.id', $id)
                    ->select('developer_team.*')->get();

                $form_one_deliverables = DB::table('form_one_deliverables')
                    ->where('form_one_id', $id)
                    ->select('form_one_deliverables.*')->get();

                //                $form_two_comment_array = DB::table('form_two_comment')->where('form_two_id', $id)->get();
                //                $form_two_comment = $form_two_comment_array[0]->comment;
                //  dd($form_two_comment);

                //Form one Owner Category
                $form_one_owner_category = DB::table('form_one_owner_category')
                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_owner_category.form_one_id')
                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                    ->where('form_two.id', $id)->get();

                if ($form_one_owner_category->isEmpty()) {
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

                //                $form_one_user_category = DB::table('form_one_user_category')
                //                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_user_category.form_one_id')
                //                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                //                    ->where('form_two.id', $id)->get();
                $form_one_user_category = DB::table('form_two_user_category')->where('form_two_id', $id)->get();

                // dd($form_one_user_category);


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

                if ($form_one_deliverables->isEmpty()) {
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

                // $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id',$id)->get();
                $form_one_funding_sources = DB::table('form_one_funding_source')
                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_funding_source.form_one_id')
                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                    ->where('form_two.id', $id)->get();

                if ($form_one_funding_sources->isEmpty()) {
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
                $AllFiles = DB::table('form_two_file_upload')->where('form_two_id', $id)->get();

                //                $AllFiles = DB::table('form_one_file_upload')
                //                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_file_upload.form_one_id')
                //                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
                //                    ->where('form_two.id', $id)->get();

                //  dd($AllFiles);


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

                // $AllFiles = DB::table('form_one_file_upload')->where('form_one_id',$id)->get();
                $AllFiles2 = DB::table('form_two_file_upload')
                    ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
                    ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
                    ->where('form_two.id', $id)->get();

                if (!($AllFiles2 == Null)) {
                    $software_architectureFile = Null;
                    $software_architecturePath = Null;
                    $database_structureFile = Null;
                    $database_structurePath = Null;
                    $technical_standardsFile = Null;
                    $technical_standardsPath = Null;
                    $security_certificatesFile = Null;
                    $security_certificatesPath = Null;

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
                        }
                    }

                    $allFiles2 = [
                        "files" => [
                            "software_architectureFile" => $software_architectureFile,
                            "database_structureFile" => $database_structureFile,
                            "technical_standardsFile" => $technical_standardsFile,
                            "security_certificatesFile" => $security_certificatesFile,
                            "software_architecturePath" => $software_architecturePath,
                            "database_structurePath" => $database_structurePath,
                            "technical_standardsPath" => $technical_standardsPath,
                            "security_certificatesPath" => $security_certificatesPath
                        ]
                    ];
                }

                // dd($allFiles2);
                // dd("done");
                //   dd($form_one_data);


                return view('form_two_pending', compact('form_one_data',  'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles', 'allFiles2', 'form_two_developer'));
            } catch (DecryptException $e) {
                abort(404);
            }
        } else {
            abort(404);
        }
    }

    public static function load_approved_institution_id()
    {
        $id = session('user_id');

        $user_details = DB::table('user')->where('id', $id)->first();

        $institution_id = $user_details->organization_id;

        $form_one_id = DB::table('form_one')
            ->select('form_one.*')
            ->where('form_one.institution_id', $institution_id)
            ->where('form_one.moh_status', '1')
            ->first();

        // $form_two_id = DB::table('form_two')
        //     ->join('form_one', 'form_one.id', '=', 'form_two.form_one_id')
        //     ->join('institution', 'institution.id', '=', 'form_one.institution_id')
        //     ->select('form_two.*','institution.institution','form_one.institution_id')
        //     ->where('form_one.institution_id', $institution_id)
        //     ->where('form_one.moh_status', '1')
        //     ->where('form_two.moh_status', '1')
        //     ->first();

        $form_one_data = json_decode(json_encode($form_one_id), true);
        // $form_two_data = json_decode(json_encode($form_two_id), true);

        return view('admin_layout.sidebar', compact('form_one_data'));
    }

    public function form_three_get($id)
    {

        $form_one_data =  DB::table('form_one')
            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_one_deliverables', 'form_one_deliverables.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_one_comment', 'form_one_comment.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->where('form_two.id', $id)
            ->select('form_one.*', 'form_two.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_one_deliverables.field_value', 'form_one_comment.comment')->first();


        $form_one_deliverables = DB::table('form_one_deliverables')
            ->where('form_one_id', $id)
            ->select('form_one_deliverables.*')->get();

        //Form one Owner Category
        $form_one_owner_category = DB::table('form_one_owner_category')->where('form_one_id', $id)->get();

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
        $form_one_user_category = DB::table('form_one_user_category')->where('form_one_id', $id)->get();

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

        $form_one_deliverables = DB::table('form_one_deliverables')->where('form_one_id', $id)->get();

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

        $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id', $id)->get();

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
        $AllFiles = DB::table('form_one_file_upload')->where('form_one_id', $id)->get();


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

        $formThreeCheck = DB::table('form_three')->where('form_two_id', $id)->exists();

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

        return view('form_three', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles', 'formThreeCheck', 'allInstitutions'));
    }


    public function form_three_without_id()
    {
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
            // dd($institutions_list);

            $allInstitutions = $institutions_list["features"];
        }
        $systems = DB::select('select * from health_system where status= 1');

        return view('form_three_without_id', compact('allInstitutions', 'systems'));
        // return view('form_three_without_id');
    }


    public function load_request_approval_form_three($token)
    {
        if ($token) {

            try {
                $id = Crypt::decryptString($token);

               //  dd($id);

//                $form_one_data =  DB::table('form_one')
//                    ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
//                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//                    ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
//                    ->leftjoin('form_one_deliverables', 'form_one_deliverables.form_one_id', '=', 'form_one.id')
//                    ->leftjoin('form_three_comment', 'form_three_comment.form_three_id', '=', 'form_three.id')
//                    ->leftjoin('form_three_file_upload', 'form_three_file_upload.form_three_id', '=', 'form_three.id')
//                    ->where('form_three.id', $id)
//                    ->orderBy('form_three_comment.id', 'desc')
//                    ->select('form_one.*', 'form_two.*', 'form_three.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_one_deliverables.field_value', 'form_three_comment.comment', 'form_three.status as status')->first();

                $form_one_data =  DB::table('form_three')
                    ->leftjoin('form_three_file_upload', 'form_three_file_upload.form_three_id', '=', 'form_three.id')
                    ->leftjoin('form_three_comment', 'form_three_comment.form_three_id', '=', 'form_three.id')
                    ->where('form_three.id', $id)
                    ->orderBy('form_three_comment.id', 'desc')
                    ->select('form_three.*', 'form_three_file_upload.file_path', 'form_three_file_upload.file_name', 'form_three_comment.comment')->first();

               // dd($form_one_data);

//                $form_one_deliverables = DB::table('form_one_deliverables')
//                    ->where('form_one_id', $id)
//                    ->select('form_one_deliverables.*')->get();


                //Form one Owner Category
//                $form_one_owner_category = DB::table('form_one_owner_category')
//                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_owner_category.form_one_id')
//                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//                    ->where('form_two.id', $id)->get();


//                if (!($form_one_owner_category == Null)) {
//                    $owners_category_01 = null;
//                    $owners_category_02 = null;
//                    $owners_category_03 = null;
//                    $owners_category_04 = null;
//                    $owners_category_05 = null;
//
//
//                    foreach ($form_one_owner_category as $form_one_owner) {
//                        if ($form_one_owner->field_value == "Local government") {
//                            $owners_category_01 = "Local government";
//                        } else if ($form_one_owner->field_value == "NGO") {
//                            $owners_category_02 = "NGO";
//                        } else if ($form_one_owner->field_value == "Provincial Department of Health Services") {
//                            $owners_category_03 = "Provincial Department of Health Services";
//                        } else if ($form_one_owner->field_value == "Private Organisation") {
//                            $owners_category_04 = "Private Organisation";
//                        } else {
//                            $owners_category_05 = $form_one_owner->field_value;
//                        }
//                    }
//
//                    $ownerCategories = [
//                        "OwnerCate" => [
//                            "owners_category_01" => $owners_category_01,
//                            "owners_category_02" => $owners_category_02,
//                            "owners_category_03" => $owners_category_03,
//                            "owners_category_04" => $owners_category_04,
//                            "owners_category_05" => $owners_category_05
//                        ]
//                    ];
//                }

                //Form one user category
//                $form_one_user_category = DB::table('form_one_user_category')
//                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_user_category.form_one_id')
//                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//                    ->where('form_two.id', $id)->get();

//                if (!($form_one_user_category == Null)) {
//
//                    $user_category_01 = Null;
//                    $user_category_02 = Null;
//                    $user_category_03 = Null;
//                    $user_category_04 = Null;
//                    $user_category_05 = Null;
//
//                    foreach ($form_one_user_category as $user_category) {
//                        if ($user_category->field_value == "Medical Administrators") {
//                            $user_category_01 = "Medical Administrators";
//                        } else if ($user_category->field_value == "Clinicians") {
//                            $user_category_02 = "Clinicians";
//                        } else if ($user_category->field_value == "Nurses") {
//                            $user_category_03 = "Nurses";
//                        } else if ($user_category->field_value == "Paramedical professions supplementary to medicine") {
//                            $user_category_04 = "Paramedical professions supplementary to medicine";
//                        } else {
//                            $user_category_05 = $user_category->field_value;
//                        }
//                    }
//
//                    $userCategories = [
//                        "UserCate" => [
//                            "user_category_01" => $user_category_01,
//                            "user_category_02" => $user_category_02,
//                            "user_category_03" => $user_category_03,
//                            "user_category_04" => $user_category_04,
//                            "user_category_05" => $user_category_05
//                        ]
//                    ];
//                }

                //form 1 deliverables
//                $form_one_deliverables = DB::table('form_one_deliverables')
//                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_deliverables.form_one_id')
//                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//                    ->where('form_two.id', $id)->get();

//                if (!($form_one_deliverables == Null)) {
//                    $deliverables_01 = Null;
//                    $deliverables_02 = Null;
//                    $deliverables_03 = Null;
//                    $deliverables_04 = Null;
//                    $deliverables_05 = Null;
//                    $deliverables_06 = Null;
//                    $deliverables_07 = Null;
//
//                    foreach ($form_one_deliverables as $deliverable) {
//                        if ($deliverable->field_value == 'Executable software') {
//                            $deliverables_01 = $deliverable->field_value;
//                        } else if ($deliverable->field_value == 'Licences') {
//                            $deliverables_02 = $deliverable->field_value;
//                        } else if ($deliverable->field_value == 'User Manual (for front end uses)') {
//                            $deliverables_03 = $deliverable->field_value;
//                        } else if ($deliverable->field_value == 'Development Guide') {
//                            $deliverables_04 = $deliverable->field_value;
//                        } else if ($deliverable->field_value == 'Technical Manual') {
//                            $deliverables_05 = $deliverable->field_value;
//                        } else if ($deliverable->field_value == 'Sustainability Plan') {
//                            $deliverables_06 = $deliverable->field_value;
//                        } else if ($deliverable->field_value == 'Source Code') {
//                            $deliverables_07 = $deliverable->field_value;
//                        }
//                    }
//
//                    $deliverables = [
//                        "deliverable" => [
//                            "deliverables_01" => $deliverables_01,
//                            "deliverables_02" => $deliverables_02,
//                            "deliverables_03" => $deliverables_03,
//                            "deliverables_04" => $deliverables_04,
//                            "deliverables_05" => $deliverables_05,
//                            "deliverables_06" => $deliverables_06,
//                            "deliverables_07" => $deliverables_07
//                        ]
//                    ];
//                }

                //form one funding sources

                // $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id',$id)->get();
//                $form_one_funding_sources = DB::table('form_one_funding_source')
//                    ->leftjoin('form_one', 'form_one.id', '=', 'form_one_funding_source.form_one_id')
//                    ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//                    ->where('form_two.id', $id)->get();
//
//                if (!($form_one_funding_sources == Null)) {
//                    $funding_source_01 = Null;
//                    $funding_source_02 = Null;
//                    $funding_source_03 = Null;
//                    $funding_source_04 = Null;
//
//                    foreach ($form_one_funding_sources as $funding) {
//                        if ($funding->field_value == 'GoSL') {
//                            $funding_source_01 = $funding->field_value;
//                        } else if ($funding->field_value == 'UN body') {
//                            $funding_source_02 = $funding->field_value;
//                        } else if ($funding->field_value == 'Private institute') {
//                            $funding_source_03 = $funding->field_value;
//                        } else if ($funding->field_value == 'Other') {
//                            $funding_source_04 = $funding->field_value;
//                        }
//                    }
//
//                    $funding_sources = [
//                        "source" => [
//                            "funding_source_01" => $funding_source_01,
//                            "funding_source_02" => $funding_source_02,
//                            "funding_source_03" => $funding_source_03,
//                            "funding_source_04" => $funding_source_04
//                        ]
//                    ];
//                }


                //Get Files
                // $AllFiles = DB::table('form_one_file_upload')->where('form_one_id',$id)->get();
                //    $AllFiles2 = DB::table('form_two_file_upload')
                // ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
                // ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
                // ->where('form_two.id',$id)->get();

                $AllFiles = DB::table('form_three_file_upload')
                    ->leftjoin('form_three', 'form_three.id', '=', 'form_three_file_upload.form_three_id')
                    ->leftjoin('form_two', 'form_two.id', '=', 'form_three.form_two_id')
                    ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
                    ->where('form_three.id', $id)->get();
             //   dd($AllFiles);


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
                  //  dd($allFiles);
                }

                // $AllFiles = DB::table('form_one_file_upload')->where('form_one_id',$id)->get();
                //   $AllFiles2 = DB::table('form_two_file_upload')
                // ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
                // ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
                // ->where('form_two.id',$id)->get();

                // if(!($AllFiles2 == Null)){
                //      $software_architectureFile = Null;
                //      $software_architecturePath = Null;
                //      $database_structureFile = Null;
                //      $database_structurePath = Null;
                //      $technical_standardsFile = Null;
                //      $technical_standardsPath = Null;
                //      $security_certificatesFile = Null;
                //      $security_certificatesPath = Null;

                //      foreach($AllFiles2 as $file){
                //          if($file->file_path == 'uploads/software_architecture/'){
                //              $software_architectureFile = $file->file_name;
                //              $software_architecturePath =  "software_architecture";
                //          }else if($file->file_path == 'uploads/database_structure/'){
                //              $database_structureFile = $file->file_name;
                //              $database_structurePath = "database_structure";
                //          } else if($file->file_path == 'uploads/techAndinteratibility/'){
                //              $technical_standardsFile = $file->file_name;
                //              $technical_standardsPath = "techAndinteratibility";
                //          } else if ($file->file_path == 'uploads/security_certificates/'){
                //              $security_certificatesFile = $file->file_name;
                //              $security_certificatesPath = "security_certificates";
                //          }
                //      }

                //      $allFiles2 = [
                //          "files" => [
                //              "software_architectureFile"=> $software_architectureFile,
                //              "database_structureFile"=> $database_structureFile,
                //              "technical_standardsFile"=> $technical_standardsFile,
                //              "security_certificatesFile"=> $security_certificatesFile,
                //              "software_architecturePath"=> $software_architecturePath,
                //              "database_structurePath"=> $database_structurePath,
                //              "technical_standardsPath"=> $technical_standardsPath,
                //              "security_certificatesPath"=> $security_certificatesPath
                //          ]
                //      ];

                // }

                // dd($form_one_data);
                $implemented_places = DB::table('form_three_implemented_place')->where('form_three_id', $id)->where('system_name', $form_one_data->system_name)->get();
             //   dd($implemented_places);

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

               // dd($implemented_places);


                return view('form_three_pending', compact('form_one_data',  'allFiles', 'implemented_places', 'allInstitutions'));
            } catch (DecryptException $e) {
                abort(404);
            }
        } else {
            abort(404);
        }
    }

    // Data approvar can approve after the login
    public function load_request_approval_form_three_login($id){
        if ($id) {

            try {
              //  $id = Crypt::decryptString($token);

               //   dd($id);

                $form_one_data =  DB::table('form_three')
                    ->leftjoin('form_three_file_upload', 'form_three_file_upload.form_three_id', '=', 'form_three.id')
                    ->leftjoin('form_three_comment', 'form_three_comment.form_three_id', '=', 'form_three.id')
                    ->where('form_three.id', $id)
                    ->orderBy('form_three_comment.id', 'desc')
                    ->select('form_three.*', 'form_three_file_upload.file_path', 'form_three_file_upload.file_name', 'form_three_comment.comment')->first();


                $AllFiles = DB::table('form_three_file_upload')
                    ->leftjoin('form_three', 'form_three.id', '=', 'form_three_file_upload.form_three_id')
                    ->leftjoin('form_two', 'form_two.id', '=', 'form_three.form_two_id')
                    ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
                    ->where('form_three.id', $id)->get();
                //   dd($AllFiles);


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
                    //  dd($allFiles);
                }


                // dd($form_one_data);
                $implemented_places = DB::table('form_three_implemented_place')->where('form_three_id', $id)->where('system_name', $form_one_data->system_name)->get();
                //   dd($implemented_places);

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

                // dd($implemented_places);


                return view('form_three_pending', compact('form_one_data',  'allFiles', 'implemented_places', 'allInstitutions'));
            } catch (DecryptException $e) {
                abort(404);
            }
        } else {
            abort(404);
        }
    }

    public function form_one_edit_page($id)
    {

        $id = $id;
        $form_one_data =  DB::table('form_one')
            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_one_comment', 'form_one_comment.form_one_id', '=', 'form_one.id')
            ->where('form_one.id', $id)
            ->orderBy('form_one_comment.id', 'desc')
            ->select('form_one.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_one_comment.comment')->first();

        //Form one Owner Category
        $form_one_owner_category = DB::table('form_one_owner_category')->where('form_one_id', $id)->get();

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
        $form_one_user_category = DB::table('form_one_user_category')->where('form_one_id', $id)->get();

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

        $form_one_deliverables = DB::table('form_one_deliverables')->where('form_one_id', $id)->get();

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

        $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id', $id)->get();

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
        $AllFiles = DB::table('form_one_file_upload')->where('form_one_id', $id)->get();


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

        // DB::table('form_one')->where('id', $id)->get();
        return view('form_one_Update', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles'));
    }

    public function form_two_edit_page($id)
    {

        $id = $id;
//        $form_one_data =  DB::table('form_one')
//            ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
//            ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
//            ->where('form_two.id', $id)
//            ->orderBy('form_two_comment.id', 'desc')
//            ->select('form_one.*', 'form_two.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_two_comment.comment')->first();

        $form_one_data =  DB::table('form_two')
            ->leftjoin('form_two_file_upload', 'form_two_file_upload.form_two_id', '=', 'form_two.id')
            ->leftjoin('form_two_deliverables', 'form_two_deliverables.form_two_id', '=', 'form_two.id')
            ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
            ->where('form_two.id', $id)
            ->orderBy('form_two_comment.id', 'desc')
            ->select('form_two.*', 'form_two_file_upload.file_path', 'form_two_file_upload.file_name', 'form_two_deliverables.field_value', 'form_two_comment.comment')->first();

       // dd($form_one_data);


        $form_two_developer = DB::table('developer_team')
            ->leftjoin('form_two', 'form_two.id', '=', 'developer_team.form_two_id')
            ->where('form_two.id', $id)
            ->select('developer_team.*')->get();



        //Form one Owner Category
        $form_one_owner_category = DB::table('form_one_owner_category')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_owner_category.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->where('form_two.id', $id)->get();

        if ($form_one_owner_category->isEmpty()) {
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
        if ($form_one_deliverables->isEmpty()) {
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

        if ($form_one_funding_sources->isEmpty()) {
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

        if (!($AllFiles2 == Null)) {
            $software_architectureFile = Null;
            $software_architecturePath = Null;
            $database_structureFile = Null;
            $database_structurePath = Null;
            $technical_standardsFile = Null;
            $technical_standardsPath = Null;
            $security_certificatesFile = Null;
            $security_certificatesPath = Null;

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
                }
            }

            $allFiles2 = [
                "files" => [
                    "software_architectureFile" => $software_architectureFile,
                    "database_structureFile" => $database_structureFile,
                    "technical_standardsFile" => $technical_standardsFile,
                    "security_certificatesFile" => $security_certificatesFile,
                    "software_architecturePath" => $software_architecturePath,
                    "database_structurePath" => $database_structurePath,
                    "technical_standardsPath" => $technical_standardsPath,
                    "security_certificatesPath" => $security_certificatesPath
                ]
            ];
        }


        // DB::table('form_one')->where('id', $id)->get();
        return view('form_two_update', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles', 'allFiles2', 'form_two_developer'));
    }

    public function form_three_edit_page($id)
    {

        $id = $id;
        // $form_one_data =  DB::table('form_one')
        //     ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
        //     ->join('form_three', 'form_three.form_two_id', '=', 'form_two.id')
        //     ->leftjoin('form_three_file_upload', 'form_three_file_upload.form_three_id', '=', 'form_three.id')
        //     ->leftjoin('form_three_comment', 'form_three_comment.form_three_id', '=', 'form_three.id')
        //     ->where('form_three.id', $id)
        //     ->orderBy('form_three_comment.id', 'desc')
        //     ->select('form_one.*', 'form_two.*', 'form_three.*', 'form_three_comment.comment')->first();

        $form_one_data =  DB::table('form_three')
                    ->leftjoin('form_three_file_upload', 'form_three_file_upload.form_three_id', '=', 'form_three.id')
                    ->leftjoin('form_three_comment', 'form_three_comment.form_three_id', '=', 'form_three.id')
                    ->where('form_three.id', $id)
                    ->orderBy('form_three_comment.id', 'desc')
                    ->select('form_three.*', 'form_three_file_upload.file_path', 'form_three_file_upload.file_name', 'form_three_comment.comment')->first();


        //Form one Owner Category
        $form_one_owner_category = DB::table('form_one_owner_category')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_owner_category.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
            ->where('form_three.id', $id)->get();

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
        $form_one_user_category = DB::table('form_one_user_category')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_user_category.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
            ->where('form_three.id', $id)->get();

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
            ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
            ->where('form_three.id', $id)->get();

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
            ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
            ->where('form_three.id', $id)->get();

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
        // $AllFiles = DB::table('form_one_file_upload')->where('form_one_id',$id)->get();


        // if(!($AllFiles == Null)){
        //      $licenFile = Null;
        //      $licenFilePath = Null;
        //      $proposedSolutionFile = Null;
        //      $proposedSolutionFilePath = Null;

        //      foreach($AllFiles as $file){
        //          if($file->file_path == 'uploads/proposed_solution/'){
        //              $proposedSolutionFile = $file->file_name;
        //              $proposedSolutionFilePath =  "proposed_solution";
        //          }else if($file->file_path == 'uploads/licensing_type/'){
        //              $licenFile = $file->file_name;
        //              $licenFilePath = "licensing_type";
        //          }
        //      }

        //      $allFiles = [
        //          "files" => [
        //              "licenFile"=> $licenFile,
        //              "proposedSolutionFile"=> $proposedSolutionFile,
        //              "licenFilePath"=> $licenFilePath,
        //              "proposedSolutionFilePath"=> $proposedSolutionFilePath
        //          ]
        //      ];

        // }

        //        $AllFiles2 = DB::table('form_two_file_upload')
        // ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
        // ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
        // ->where('form_two.id',$id)->get();

        // if(!($AllFiles2 == Null)){
        //      $software_architectureFile = Null;
        //      $software_architecturePath = Null;
        //      $database_structureFile = Null;
        //      $database_structurePath = Null;
        //      $technical_standardsFile = Null;
        //      $technical_standardsPath = Null;
        //      $security_certificatesFile = Null;
        //      $security_certificatesPath = Null;

        //      foreach($AllFiles2 as $file){
        //          if($file->file_path == 'uploads/software_architecture/'){
        //              $software_architectureFile = $file->file_name;
        //              $software_architecturePath =  "software_architecture";
        //          }else if($file->file_path == 'uploads/database_structure/'){
        //              $database_structureFile = $file->file_name;
        //              $database_structurePath = "database_structure";
        //          } else if($file->file_path == 'uploads/techAndinteratibility/'){
        //              $technical_standardsFile = $file->file_name;
        //              $technical_standardsPath = "techAndinteratibility";
        //          } else if ($file->file_path == 'uploads/security_certificates/'){
        //              $security_certificatesFile = $file->file_name;
        //              $security_certificatesPath = "security_certificates";
        //          }
        //      }

        //      $allFiles2 = [
        //          "files" => [
        //              "software_architectureFile"=> $software_architectureFile,
        //              "database_structureFile"=> $database_structureFile,
        //              "technical_standardsFile"=> $technical_standardsFile,
        //              "security_certificatesFile"=> $security_certificatesFile,
        //              "software_architecturePath"=> $software_architecturePath,
        //              "database_structurePath"=> $database_structurePath,
        //              "technical_standardsPath"=> $technical_standardsPath,
        //              "security_certificatesPath"=> $security_certificatesPath
        //          ]
        //      ];

        // }

        $AllFiles3 = DB::table('form_three_file_upload')
            ->leftjoin('form_three', 'form_three.id', '=', 'form_three_file_upload.form_three_id')
            ->leftjoin('form_two', 'form_two.id', '=', 'form_three.form_two_id')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
            ->where('form_three.id', $id)->get();


        if (!($AllFiles3 == Null)) {
            $outcomeFile = Null;
            $outcomeFilePath = Null;
            $implemented_detailsFile = Null;
            $implemented_detailsFilePath = Null;

            foreach ($AllFiles3 as $file) {
                if ($file->file_path == 'uploads/outcome/') {
                    $outcomeFile = $file->file_name;
                    $outcomeFilePath =  "outcome";
                } else if ($file->file_path == 'uploads/implemented_details/') {
                    $implemented_detailsFile = $file->file_name;
                    $implemented_detailsFilePath = "implemented_details";
                }
            }

            $allFiles3 = [
                "files" => [
                    "outcomeFile" => $outcomeFile,
                    "implemented_detailsFile" => $implemented_detailsFile,
                    "outcomeFilePath" => $outcomeFilePath,
                    "implemented_detailsFilePath" => $implemented_detailsFilePath
                ]
            ];
        }

        // dd($allFiles3);
        //dd($form_one_data);

        $implemented_places = DB::table('form_three_implemented_place')->where('form_three_id', $id)->where('system_name', $form_one_data->system_name)->get();
             //   dd($implemented_places);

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

        // DB::table('form_one')->where('id', $id)->get();
        return view('form_three_update', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles3', 'implemented_places', 'allInstitutions'));
    }

    public function report_generate_hospital()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=1+%3D+1&f=json&outFields=objectid_1%2Chospital_n%2Chospital_c%2Caddress%2Cx_coordina%2Cy_coordina&returnGeometry=false", // your preferred link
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

        $systems = DB::select('select * from health_system where status= 1');

        $groupedData = collect($allInstitutions)->groupBy('attributes.hospital_c');
        $h_category = $groupedData->keys();


        return view('report_hospital', compact('allInstitutions', 'systems' , 'h_category'));
    }

    public function report_approved_software()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=1+%3D+1&f=json&outFields=objectid_1%2Chospital_n%2Chospital_c%2Caddress%2Cx_coordina%2Cy_coordina&returnGeometry=false", // your preferred link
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

        $systems = DB::select('select * from health_system where status= 1');

        // $allInstitutions =["allInstitutions"=>DB::table('institution')->get()];

        return view('report_approved_software', compact('allInstitutions', 'systems'));
    }

    // Preview the form_one

    public function preview_form_one($id)
    {
        $id = $id;
        $form_one_data =  DB::table('form_one')
            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_one_comment', 'form_one_comment.form_one_id', '=', 'form_one.id')
            ->where('form_one.id', $id)
            ->orderBy('form_one_comment.id', 'desc')
            ->select('form_one.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_one_comment.comment')->first();

        //Form one Owner Category
        $form_one_owner_category = DB::table('form_one_owner_category')->where('form_one_id', $id)->get();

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
        $form_one_user_category = DB::table('form_one_user_category')->where('form_one_id', $id)->get();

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

        $form_one_deliverables = DB::table('form_one_deliverables')->where('form_one_id', $id)->get();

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

        $form_one_funding_sources = DB::table('form_one_funding_source')->where('form_one_id', $id)->get();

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
        $AllFiles = DB::table('form_one_file_upload')->where('form_one_id', $id)->get();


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

        // DB::table('form_one')->where('id', $id)->get();
        return view('preview_form_one', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles'));

    }

    // Preview form_two

    public function preview_form_two($id)
    {
        $id = $id;
//        $form_one_data =  DB::table('form_one')
//            ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//            ->leftjoin('form_one_file_upload', 'form_one_file_upload.form_one_id', '=', 'form_one.id')
//            ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
//            ->where('form_two.id', $id)
//            ->orderBy('form_two_comment.id', 'desc')
//            ->select('form_one.*', 'form_two.*', 'form_one_file_upload.file_path', 'form_one_file_upload.file_name', 'form_two_comment.comment')->first();

        $form_one_data =  DB::table('form_two')
            ->leftjoin('form_two_file_upload', 'form_two_file_upload.form_two_id', '=', 'form_two.id')
            ->leftjoin('form_two_deliverables', 'form_two_deliverables.form_two_id', '=', 'form_two.id')
            ->leftjoin('form_two_comment', 'form_two_comment.form_two_id', '=', 'form_two.id')
            ->where('form_two.id', $id)
            ->orderBy('form_two_comment.id', 'desc')
            ->select('form_two.*', 'form_two_file_upload.file_path', 'form_two_file_upload.file_name', 'form_two_deliverables.field_value', 'form_two_comment.comment')->first();

        $form_two_developer = DB::table('developer_team')
            ->leftjoin('form_two', 'form_two.id', '=', 'developer_team.form_two_id')
            ->where('form_two.id', $id)
            ->select('developer_team.*')->get();



        //Form one Owner Category
        $form_one_owner_category = DB::table('form_one_owner_category')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_owner_category.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->where('form_two.id', $id)->get();

        if ($form_one_owner_category->isEmpty()) {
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
        if ($form_one_deliverables->isEmpty()) {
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

        if ($form_one_funding_sources->isEmpty()) {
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

        if (!($AllFiles2 == Null)) {
            $software_architectureFile = Null;
            $software_architecturePath = Null;
            $database_structureFile = Null;
            $database_structurePath = Null;
            $technical_standardsFile = Null;
            $technical_standardsPath = Null;
            $security_certificatesFile = Null;
            $security_certificatesPath = Null;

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
                }
            }

            $allFiles2 = [
                "files" => [
                    "software_architectureFile" => $software_architectureFile,
                    "database_structureFile" => $database_structureFile,
                    "technical_standardsFile" => $technical_standardsFile,
                    "security_certificatesFile" => $security_certificatesFile,
                    "software_architecturePath" => $software_architecturePath,
                    "database_structurePath" => $database_structurePath,
                    "technical_standardsPath" => $technical_standardsPath,
                    "security_certificatesPath" => $security_certificatesPath
                ]
            ];
        }


        // DB::table('form_one')->where('id', $id)->get();
        return view('preview_form_two', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles', 'allFiles2', 'form_two_developer'));

    }

    // Preview Form_three
    public function preview_form_three($id)
    {
        $id = $id;
//        $form_one_data =  DB::table('form_one')
//            ->join('form_two', 'form_two.form_one_id', '=', 'form_one.id')
//            ->join('form_three', 'form_three.form_two_id', '=', 'form_two.id')
//            ->leftjoin('form_three_file_upload', 'form_three_file_upload.form_three_id', '=', 'form_three.id')
//            ->leftjoin('form_three_comment', 'form_three_comment.form_three_id', '=', 'form_three.id')
//            ->where('form_three.id', $id)
//            ->orderBy('form_three_comment.id', 'desc')
//            ->select('form_one.*', 'form_two.*', 'form_three.*', 'form_three_comment.comment')->first();

        $form_one_data =  DB::table('form_three')
            ->leftjoin('form_three_file_upload', 'form_three_file_upload.form_three_id', '=', 'form_three.id')
            ->leftjoin('form_three_comment', 'form_three_comment.form_three_id', '=', 'form_three.id')
            ->where('form_three.id', $id)
            ->orderBy('form_three_comment.id', 'desc')
            ->select('form_three.*', 'form_three_file_upload.file_path', 'form_three_file_upload.file_name', 'form_three_comment.comment')->first();


        //Form one Owner Category
        $form_one_owner_category = DB::table('form_one_owner_category')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_owner_category.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
            ->where('form_three.id', $id)->get();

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
        $form_one_user_category = DB::table('form_one_user_category')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_one_user_category.form_one_id')
            ->leftjoin('form_two', 'form_two.form_one_id', '=', 'form_one.id')
            ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
            ->where('form_three.id', $id)->get();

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
            ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
            ->where('form_three.id', $id)->get();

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
            ->leftjoin('form_three', 'form_three.form_two_id', '=', 'form_two.id')
            ->where('form_three.id', $id)->get();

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
        // $AllFiles = DB::table('form_one_file_upload')->where('form_one_id',$id)->get();


        // if(!($AllFiles == Null)){
        //      $licenFile = Null;
        //      $licenFilePath = Null;
        //      $proposedSolutionFile = Null;
        //      $proposedSolutionFilePath = Null;

        //      foreach($AllFiles as $file){
        //          if($file->file_path == 'uploads/proposed_solution/'){
        //              $proposedSolutionFile = $file->file_name;
        //              $proposedSolutionFilePath =  "proposed_solution";
        //          }else if($file->file_path == 'uploads/licensing_type/'){
        //              $licenFile = $file->file_name;
        //              $licenFilePath = "licensing_type";
        //          }
        //      }

        //      $allFiles = [
        //          "files" => [
        //              "licenFile"=> $licenFile,
        //              "proposedSolutionFile"=> $proposedSolutionFile,
        //              "licenFilePath"=> $licenFilePath,
        //              "proposedSolutionFilePath"=> $proposedSolutionFilePath
        //          ]
        //      ];

        // }

        //        $AllFiles2 = DB::table('form_two_file_upload')
        // ->leftjoin('form_two', 'form_two.id', '=', 'form_two_file_upload.form_two_id')
        // ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
        // ->where('form_two.id',$id)->get();

        // if(!($AllFiles2 == Null)){
        //      $software_architectureFile = Null;
        //      $software_architecturePath = Null;
        //      $database_structureFile = Null;
        //      $database_structurePath = Null;
        //      $technical_standardsFile = Null;
        //      $technical_standardsPath = Null;
        //      $security_certificatesFile = Null;
        //      $security_certificatesPath = Null;

        //      foreach($AllFiles2 as $file){
        //          if($file->file_path == 'uploads/software_architecture/'){
        //              $software_architectureFile = $file->file_name;
        //              $software_architecturePath =  "software_architecture";
        //          }else if($file->file_path == 'uploads/database_structure/'){
        //              $database_structureFile = $file->file_name;
        //              $database_structurePath = "database_structure";
        //          } else if($file->file_path == 'uploads/techAndinteratibility/'){
        //              $technical_standardsFile = $file->file_name;
        //              $technical_standardsPath = "techAndinteratibility";
        //          } else if ($file->file_path == 'uploads/security_certificates/'){
        //              $security_certificatesFile = $file->file_name;
        //              $security_certificatesPath = "security_certificates";
        //          }
        //      }

        //      $allFiles2 = [
        //          "files" => [
        //              "software_architectureFile"=> $software_architectureFile,
        //              "database_structureFile"=> $database_structureFile,
        //              "technical_standardsFile"=> $technical_standardsFile,
        //              "security_certificatesFile"=> $security_certificatesFile,
        //              "software_architecturePath"=> $software_architecturePath,
        //              "database_structurePath"=> $database_structurePath,
        //              "technical_standardsPath"=> $technical_standardsPath,
        //              "security_certificatesPath"=> $security_certificatesPath
        //          ]
        //      ];

        // }

        $AllFiles3 = DB::table('form_three_file_upload')
            ->leftjoin('form_three', 'form_three.id', '=', 'form_three_file_upload.form_three_id')
            ->leftjoin('form_two', 'form_two.id', '=', 'form_three.form_two_id')
            ->leftjoin('form_one', 'form_one.id', '=', 'form_two.form_one_id')
            ->where('form_three.id', $id)->get();


        if (!($AllFiles3 == Null)) {
            $outcomeFile = Null;
            $outcomeFilePath = Null;
            $implemented_detailsFile = Null;
            $implemented_detailsFilePath = Null;

            foreach ($AllFiles3 as $file) {
                if ($file->file_path == 'uploads/outcome/') {
                    $outcomeFile = $file->file_name;
                    $outcomeFilePath =  "outcome";
                } else if ($file->file_path == 'uploads/implemented_details/') {
                    $implemented_detailsFile = $file->file_name;
                    $implemented_detailsFilePath = "implemented_details";
                }
            }

            $allFiles3 = [
                "files" => [
                    "outcomeFile" => $outcomeFile,
                    "implemented_detailsFile" => $implemented_detailsFile,
                    "outcomeFilePath" => $outcomeFilePath,
                    "implemented_detailsFilePath" => $implemented_detailsFilePath
                ]
            ];
        }

        // dd($allFiles3);
        //dd($form_one_data);
        $implemented_places = DB::table('form_three_implemented_place')->where('form_three_id', $id)->where('system_name', $form_one_data->system_name)->get();

        // DB::table('form_one')->where('id', $id)->get();
        return view('preview_form_three', compact('form_one_data', 'form_one_deliverables', 'ownerCategories', 'userCategories', 'deliverables', 'funding_sources', 'allFiles3', 'implemented_places'));

    }

    public function addNew_health_system(Request $request){

        // $request->validate(
        //     [
        //         "system_name"  => 'required',
        //         "short_code"          => 'required'
        //     ],
        // );


        $data = array();
        
        $data['system_name'] = $request -> health_system_name;
        $data['short_code'] = $request -> health_system_short_name;
        $data['status'] = '1';
        
        DB::table('health_system')->insert($data);

        return redirect()->back();
    }
}
