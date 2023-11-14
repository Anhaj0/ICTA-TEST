<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Session;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Validation\Rules\Password;
use Psy\Formatter\CodeFormatter;

class UserController extends Controller
{
    public function register()
    {
        return view('user.register');
    }

    public function user_login(Request $request)
    {
        $request->validate(
            [
                "email" => "required|email|max:200",
                "password" => "required|max:200",
            ],
            [
                "email.required" => "Email address field is Required",
                "password.required" => "Password field is Required"
            ]
        );

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        $userData = DB::table('user')->where("email", "=", $request->email)->first();

        if ($userData) {
            if ($userData->moh_status == 1) {
                if (Auth::attempt($credentials, $remember)) {
                //     dd('checked');
                // }
                // $isMatch = Hash::check($request->password, $userData->password);
                // if ($isMatch) {
                    $request->session()->put("user_id", $userData->id);
                    $request->session()->put("email", $userData->email);
                    $request->session()->put("fname", $userData->first_name);
                    $request->session()->put("lname", $userData->last_name);
                    $request->session()->put("mobile", $userData->contact_number);

                    $request->session()->put("user_category", $userData->user_category);
                    $request->session()->put("user_institute_id", $userData->organization_id);
                    $request->session()->put("designation", $userData->designation);
                    $request->session()->put("institute", $userData->organisation);
                    $request->session()->put("is_data_approver_login", true);
                    if ($userData->user_category == 'MOH - Health Information Unit Users') {
                        return redirect("/load_applications_one");
                    }else if($userData->user_category == 'Data Approver'){
                        return redirect("/load_applications_one");
                    } else {
                        $formOnecheck = DB::table('form_one')->where('user_id', '=', $userData->id)->orWhere('institution_id', '=', $userData->organization_id)->first();
                        if ($formOnecheck) {
                            $formTwocheck = DB::table('form_two')->where('user_id', '=', $userData->id)->orWhere('form_one_id', '=', $formOnecheck->id)->first();

                            if ($formTwocheck) {
                                $formThreecheck = DB::table('form_three')->where('user_id', '=', $userData->id)->orWhere('form_two_id', '=', $formTwocheck->id)->first();

                                if ($formThreecheck) {
                                    return redirect("/load_applications_three");
                                } else {
                                    return redirect("/load_applications_two");
                                }
                            } else {
                                return redirect("/load_applications_one");
                            }
                        } else {
                            return redirect("/application_one");
                        }
                    }
                } else {
                    return back()->with('fail', "Incorrect password !");
                }
            } elseif ($userData->moh_status == 0) {
                return back()->with('fail', "Wait until the account is approved !");
            } elseif ($userData->moh_status == 2) {
                return back()->with('fail', "Your account has been rejected !");
            }
        } else {
            return back()->with('fail', "Email address not found !");
        }
    }



    public function users()
    {
        $user_details = DB::table('user')->get();
        return view('user.pending_users', ['user_details' => $user_details]);
    }


    public function edit_users($id)
    {
        $user_details = DB::table('user')->where('id', $id)->first();

        $institution_id = $user_details->organization_id;

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=hospital_i+%3D+%27$institution_id%27&f=pjson&outFields=*", // your preferred link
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
        $response_decode = json_decode($response, true);

        curl_close($curl);
        if (isset($response_decode['features'][0]['attributes']['hospital_n'])) {
            $specificInstitution = $response_decode['features'][0]['attributes']['hospital_n'];
        } else {
            $specificInstitution = "Institution can't be found";
        }

        $curl1 = curl_init();
        curl_setopt_array($curl1, array(
            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=1+%3D+1&f=json&outFields=objectid_1%2Chospital_n%2Chospital_c%2Chospital_i%2Caddress%2Cx_coordina%2Cy_coordina&returnGeometry=false", // your preferred link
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

        $response1 = curl_exec($curl1);
        $err1 = curl_error($curl1);
        curl_close($curl1);

        if ($err1) {
            echo "cURL Error #:" . $err1;
        } else {

            $institutions_list = json_decode($response1, true);

            $allInstitutions = $institutions_list["features"];
        }
        //find another approver or data entry officer is available
        $user_details->organization_id;
        $user_details->user_category;

        if ($user_details->user_category == 'Data Entry Officer' ||  $user_details->user_category == 'Data Approver') {
            $al = DB::table("user")
                ->select("id", "first_name", "last_name", "moh_status", "user_category")
                ->where("organization_id", "=", $user_details->organization_id)
                ->where("moh_status", "=", 1)
                ->where('id', 'NOT LIKE', $id)
                ->where("user_category", "=", $user_details->user_category)
                ->get();

            if ($al->isEmpty()) {
                if ($user_details->moh_status == 1) {
                    $already_approved = 'This user is already approved as a ' . $user_details->user_category;
                    $num = '2';
                } else {
                    $already_approved = 'There are no any Data Approvers to this Institutions ,Able to approve';
                    $num = '1';
                }
            } else {
                foreach ($al as $item) {
                    $fname = $item->first_name;
                    $lname = $item->last_name;
                    $userCategory = $item->user_category;
                }
                $already_approved = $fname . ' ' . $lname . ' has already registered for this institution as ' . $userCategory . '(only one user can be available at the same time)';
                $num = '0';
            }
        } else {
            $already_approved = 'More than one users, such as additional MOH-Admins and Observers, can be added to the system';
            $num = '1';
        }

        return view('user.edit_user', compact('user_details', 'already_approved', 'num', 'specificInstitution', 'allInstitutions'));
    }



    public function update_user(Request $request)
    {
        $organization = $request->input('organization');
        $organization_id = $request->input('organization_id');
        $user_id = $request->input('user_id');
        $user_cat = $request->input('user_cat');

        if ($user_cat == 'Data Entry Officer' || $user_cat == 'Data Approver') {
            $al = DB::table("user")
                ->select("id", "first_name", "last_name", "moh_status", "user_category")
                ->where("organization_id", "=", $organization_id)
                ->where("moh_status", "=", 1)
                ->where('id', 'NOT LIKE', $user_id)
                ->where("user_category", "=", $user_cat)
                ->get();

            if ($al->isEmpty()) {

                DB::table('user')
                    ->where('id', '=', $user_id)
                    ->update(['organization_id' => $organization_id, 'organisation' => $organization]);
                return response()->json(['success' => true, 'message' => 'Data Updated']);
            } else {

                return response()->json(['success' => false, 'message' => "One user is already registered as a $user_cat for $organization"]);
            }
        }

        DB::table('user')
            ->where('id', '=', $user_id)
            ->update(['organization_id' => $organization_id, 'organisation' => $organization]);
        return response()->json(['success' => true, 'message' => 'Data Updated']);
    }

    public function user_profile()
    {

        $id = session('user_id');

        $user_details = DB::table('user')->where('id', $id)->first();

        // dd($user_details);

        $institution_id = $user_details->organization_id;
        // dd($institution_id);
        $curl = curl_init();

        curl_setopt_array($curl, array(


            CURLOPT_URL => "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0/query?where=hospital_i+%3D+%27$institution_id%27&f=pjson&outFields=*", // your preferred link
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
        $response_decode = json_decode($response, true);

        // dd($response_decode);

        curl_close($curl);
        if (isset($response_decode['features'][0]['attributes']['hospital_n'])) {
            $specificInstitution = $response_decode['features'][0]['attributes']['hospital_n'];
        } else {
            $specificInstitution = "Institution can't be found";
        }

        return view('user.user_profile', compact('user_details', 'specificInstitution'));
    }


    public function other_addNewOrg(Request $request)
    {

      //  dd($request->all());
        $request->validate(
            [
                "institution_name"  => 'required|unique:other_institution|regex:/^[A-Za-z0-9]+(?:[ _-][A-Za-z0-9]+)*$/|max:255',
                "latitude"          => 'required|numeric|between:5,10.00',
                "longitude"         => 'required|numeric|between:79,82.00',
                "location"         => 'required|max:80',
                "institution_type"  => 'required'

            ],

            [
                "institution_name.required" => "Institution Name field is Required",
                "institution_name.regex"    => 'Institution Name field may only contain letters and numbers.',
                "location.required"         => 'Location field is Required',
                "institution_name.max"      => 'The Institution Name may not be greater than 255 characters.',
                "latitude.required"         =>  "Latitude field is Required",
                "latitude.integer"          =>  "Latitude field should be integer or float value",
                "latitude.between"   =>  "Latitude field is specified in degrees within the range [5, 10].",
                "longitude.required"        =>  "Longitude field is Required",
                "longitude.integer"         =>  "Longitude field should be integer or float value",
                "longitude.between"  =>  "Longitude field is specified in degrees within the range [79, 82].",
                "location.required"         => "Location field is Required",
                "location.required"         => "The Location may not be greater than 255 characters.",
                "location.regex"            => 'Location field may only contain letters and numbers.',
                "location.max"              => 'The location may not be greater than 255 characters.',
                "institution_type.required"         => "Institution type field is Required",

            ]
        );

        $max_id = DB::table('other_institution')->max('hospital_i');

        if($max_id < 10001 || $max_id == null){
            $hospital_i  = 10001;
        }else{
            $hospital_i = $max_id + 1;
        }

        $data = array();
        $data['institution_name'] = $request->institution_name;
        $data['latitude'] = $request->latitude;
        $data['longitude'] = $request->longitude;
        $data['location'] = $request->location;
        $data['institution_type'] = $request->institution_type;
        $data['hospital_i'] = $hospital_i;

        DB::table('other_institution')->insert($data);

        // send the ID variable with the response
        return response()->json(['hospital_i' => $hospital_i, 'message' => 'Form submitted successfully']);
    }



    public function user_register(Request $request)
    {
       // dd($request->all());
        $request->validate(
            [
             //   "fname" => 'required|regex:/^[A-Za-z0-9]+(?:[ _-][A-Za-z0-9]+)*$/|max:50',
                "fname" => 'required|regex:/^[\pL\s]+$/u|string|max:50',
             //   "lname" => 'required|regex:/^[A-Za-z0-9]+(?:[ _-][A-Za-z0-9]+)*$/|max:50',
                "lname" => 'required|regex:/^[\pL\s]+$/u|string|max:255',

                // "organization_id" => 'required|max:255',
                "designation" => 'required|regex:/^[\pL\s\0-9]+$/u|max:100',
                "user_category" => 'required|regex:/^[\pL\s\0-9]+$/u|max:100',
                "reason" =>  'required|regex:/^[\pL\s\0-9]+$/u|max:255',
                "contact_num" => 'required|numeric|digits:10',
                "email" => 'required|email|unique:user||regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'organization_type' => 'required',
                'ministry_organization_copy' => function($attribute, $value, $fail) use ($request) {
                    if ($request->input('organization_type') === 'ministry' && empty($value)) {
                        $fail('Select MOH institution name');
                    }
                },
                'other_organization_copy' => function($attribute, $value, $fail) use ($request) {
                    if ($request->input('organization_type') === 'other' && empty($value)) {
                        $fail('Select other institution name');
                    }
                },
                "password" => [
                    'required',
                    Password::min(8)
                        ->letters()
                        ->mixedCase()
                        ->numbers()
                        ->symbols()
                      //  ->uncompromised()
                ],
                "confirm_password" => 'required|min:8|same:password',
            ],

            [
                "fname.required" => "First Name field is Required",
                "fname.regex" => 'First Name field may only contain letters and numbers.',
                "fname.max" => 'The First Name may not be greater than 50 characters.',
                "lname.required" => "Last Name field is Required",
                "lname.regex" => 'Last Name field may only contain letters and numbers.',
                "lname.max" => 'The Last Name may not be greater than 50 characters.',
                // "organization_id.required" => "Organization field is Required",
                "designation.required" => "Designation field is Required",
                "designation.regex" => 'Designation field may only contain letters and numbers.',
                "designation.max" => 'Designation may not be greater than 100 characters.',
                "user_category.required" => "User Category field is Required",
                "user_category.max" => 'The User Category may not be greater than 100 characters.',
                "email.required" => "Email Address field is Required",
                "email.email" => "Email Address Not Valid",
                "reason.required" => "Registration Reason field is Required",
                "reason.regex" => 'Registration Reason field may only contain letters and numbers.',
                "contact_num.required" => "Contact Number field is Required",
                "contact_num.numeric" => "Contact Number should be a numeric",
                "contact_num.digits" => "maximum 10 digits available for the country code sri lanka",
                "reason.max" => 'Registration Reason may not be greater than 255 characters.',
                "password.required" => "Password field is Required",
                "confirm_password.required" => "Confirm Password field is Required",
                "confirm_password.same" => "Confirm Password not Match",

            ]
        );
       // dd($request->all());

        $data = array();

        $data['first_name'] = $request->fname;
        $data['last_name'] = $request->lname;
        $data['designation'] = $request->designation;

        $ministry_org = explode(',', $request->ministry_organization_copy);
        $other_org = explode(',', $request->other_organization_copy);
        // dd($tag[0],$tag[1]);

        $other_inst_id = DB::table("other_institution")
            ->select("id")
            ->where("institution_name", "=", $request->other_org)
            ->limit(1)
            ->get();

        foreach ($other_inst_id as $item) {
            $inst_id = $item->id;
        }


        if ($request->organization_type == 'ministry') {
            $data['organization_id'] = $ministry_org[0];
            $data['organisation'] = $ministry_org[1];
        } else if ($request->organization_type == 'other') {
            $data['organization_id'] = $other_org[0];
            $data['organisation'] = $other_org[1];
        }

        $data['user_category'] = $request->user_category;
        $data['email'] = $request->email;
        $data['registration_reason'] = $request->reason;
        $data['contact_number'] = $request->contact_num;
        $data['password'] = Hash::make($request->password);
        $data['created_date'] = now();
        $data['moh_status'] = 0;

        $user = DB::table('user')->insert($data);

        if ($user) {

            $details = [
                'title' => "New User Registration",
                'user' => "Hello $request->fname,",
                'body' => "
Thank you for completing your registration with Sri Lanka Digital Health Atlas.
We’ll review your account and notify once reviewed."

            ];

            Mail::to($request->email)->send(new \App\Mail\NewUserRegistration($details));

            return back()->with('success', "User Successfully Registered, Please check your mail box..!")->withInput();
        } else {
            return back()->with('fail', "Something Went Wrong, Please try again..!")->withInput();
        }
    }



    public function update_status(Request $request)
    {

        $affected = DB::table('user')
            ->where('id', $request->id)
            ->update([
                'moh_status' => $request->status,
                'lastupdate' =>  now(),
                'lastupdate_user' => session('user_id')
            ]);

        $user = DB::table('user')->where('id', $request->id)->first();

        if ($request->status == 1) {

            $details = [
                'title' => "New User Registration",
                'user' => "Dear sir,",
                'body' => "Your Account has been approved by SLDHA. Please use user credentials to login to the system."
            ];

            try {
                Mail::to($user->email)->send(new \App\Mail\NewUserRegistration($details));
            } catch (Exception $e) {
                abort(422, 'Account status changed but email send failed, please check your email');
            }
        } else {

            $details = [
                'title' => "New User Registration",
                'user' => "Dear sir,",
                'body' => "Your Account has been rejected by SLDHA. Please contact the relevant authorities."
            ];

            try {
                Mail::to($user->email)->send(new \App\Mail\NewUserRegistration($details));
            } catch (Exception $e) {
                abort(422, 'Account status changed but email send failed, please check your email');
            }
        }

        return response()->json(['success' => 'Status successfully updated']);
    }


    public function forgetpassword(Request $request)
    {

       // dd($request->all());
        $request->validate(
            [
                "email" => "required|email|exists:user",
            ],
            [
                "email.required" => "Email address field is Required"
            ]
        );

        $token = Str::random(64);

        DB::table('password_reset')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => now()
        ]);

        $user = DB::table('user')->where('email', $request->email)->first();
       // dd($user);
        if ($user->moh_status == 2){
            return back()->with('error', 'You have rejected by SLDHA.');
        }else {
            $details = [
                'title' => "Password Reset Request",
                'user' => "Hello $user->first_name,",
                'body' => "There was a request to change your password.
If you did not make this request then please ignore this email.",
                'body2' =>  "Otherwise, please click the below link to change your password:",
                'token' => $token
            ];

            Mail::to($request->email)->send(new \App\Mail\PasswordResetRequest($details));

            return back()->with('success', 'We have e-mailed your password reset link, Please check mail box');
        }

    }



    public function showResetPasswordForm($token)
    {
        return view('user.password_reset', ['token' => $token]);
    }



    public function submitResetPasswordForm(Request $request)
    {

        $request->validate(
            [
                'email' => 'required|email|exists:user',
                'password' => [
                    'required',
                    Password::min(8)
                        ->letters()
                        ->mixedCase()
                        ->numbers()
                        ->symbols()
                        ->uncompromised()
                ],
                'confirm_password' => 'required|same:password'
            ],
            [
                "email.required" => "Email address field is Required",
                "password.required" => "Password field is Required",
                "confirm_password.required" => "Confirm Password field is Required",
            ]
        );

        $updatePassword = DB::table('password_reset')
            ->where([
                'email' => $request->email,
                'token' => $request->token
            ])
            ->first();

        if (is_null($updatePassword)) {
            return back()->withInput()->with('fail', 'Invalid token!');
        }
        $user = DB::table('user')->where('email', $request->email)->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset')->where(['email' => $request->email])->delete();

        return back()->with('success', 'Your password has been changed, Please login');
    }



    public function user_logout(Request $request)
    {
        Session::flush();
        Auth::logout();

        return Redirect('login');
    }

    public function update_profile(Request $request)
    {

        $validator = Validator::make(
            $request->all(),
            [
                'fname' => 'required',
                'lname' => 'required',
                'designation' => 'required',
                'registration_reason' => 'required',
                'current_password' => 'required|min:8',
                'new_password' => '',
                'confirm_password' => 'same:new_password'
            ],
            [
                "fname.required" => "First Name field is Required",
                "lname.required" => "Last Name field is Required",
                "designation.required" => "Designation field is Required",
                "registration_reason.required" => "Registration Reason field is Required",
                "current_password.required" => "Current Password field is Required",
                // "new_password.required" => "New Password field is Required",
                // "confirm_password.required" => "Confirm Password field is Required",
                "confirm_password.same" => "Confirm Password not Match"

            ]
        );

        if (!$validator->passes()) {

            // return response()->json(['success'=>'Added new records.']);
            // http_response_code(404);
            return response()->json([
                'success' => 'false',
                'errors'  => $validator->errors()->all(),
            ], 400);
            // return response()->json(['error'=>$validator->errors()->all()]);

        }

        $userData = DB::table('user')->where("id", "=", $request->id)->first();

        if ($userData) {
            $isMatch = Hash::check($request->current_password, $userData->password);
            if ($isMatch) {
                if ($request->new_password && $request->confirm_password) {
                    // $isMatch = Hash::check($request->current_password, $userData->password);

                    $data = array();

                    $data['first_name'] = $request->fname;
                    $data['last_name'] = $request->lname;
                    $data['designation'] = $request->designation;
                    $data['organisation'] = $request->organisation;
                    $data['registration_reason'] = $request->registration_reason;
                    $data['password'] = Hash::make($request->new_password);
                    $data['lastupdate'] = now();


                    $affected = DB::table('user')
                        ->where('id', $request->id)
                        ->update($data);
                    return response()->json(['success' => 'User Profile Successfully updated'], 200);
                } else {

                    $data = array();

                    $data['first_name'] = $request->fname;
                    $data['last_name'] = $request->lname;
                    $data['designation'] = $request->designation;
                    $data['organisation'] = $request->organisation;
                    $data['registration_reason'] = $request->registration_reason;
                    // $data['password'] = Hash::make($request->new_password);
                    $data['lastupdate'] = now();


                    $affected = DB::table('user')
                        ->where('id', $request->id)
                        ->update($data);
                    // http_response_code(200);
                    return response()->json(['success' => 'User Profile Successfully updated']);
                }
            } else {
                // return response()->json(['error' => 'Current password doesnot match']);
                //  return response()->json([
                //     'success' => 'false',
                //     'errors'  => 'Current password iscorrect',
                // ], 400);

                return response()->json($validator->getMessageBag()->add('errors', 'Current password is Incorrect'), 400);
            }
        } else {
            // return response()->json($validator->getMessageBag()->add('error', 'User account not available'));
            return response()->json($validator->getMessageBag()->add('errors', 'User account not available'), 400);
            // return response()->json(['error' => 'User account not available']);
        }
    }
}
