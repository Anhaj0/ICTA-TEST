<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FormOneController;
use App\Http\Controllers\FormTwoController;
use App\Http\Controllers\FormThreeController;
use App\Http\Controllers\ReportGenerateController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [WebController::class, 'index']);
if (app()->environment('testing')) {
    Route::get('/', function () {
        return response('OK', 200);
    });
}

Route::get('/register', [WebController::class, 'register']);

Route::get('/login', [WebController::class, 'login']);

Route::get('/forgot', [WebController::class, 'forgot_pwd']);

Route::get('/overview', [WebController::class, 'overview'])->name('map.overview');

// Route::get('/overview_new', [WebController::class, 'overview_new']);

// Route::post('overview_new', [WebController::class, 'overview_new'])->name('map.overview_new');

Route::get('/overview_new', [WebController::class, 'overview_new'])->name('map.overview_new');

Route::post('/register', [UserController::class, "user_register"])->name('user.register');

Route::post('/update_user', [UserController::class, 'update_user'])->name('update_user');

Route::post('/addNewOrg', [UserController::class, 'other_addNewOrg']);

Route::post('/addNewHealthSystem', [WebController::class, "addNew_health_system"])->middleware('isLoggedIn');

Route::post('/login', [UserController::class, "user_login"])->name('user.login');

Route::get('/users', [UserController::class, "users"])->name('user.pending_users')->middleware('isLoggedIn');

Route::get('/edit_users/{id}', [UserController::class, "edit_users"])->name('user.edit_user')->middleware('isLoggedIn');

Route::get('/decommission_list', [WebController::class, "decommission_list"])->middleware('isLoggedIn');

Route::post('/dicontinue_form', [WebController::class, "dicontinue_form"])->name('dicontinue_form');

// Route::post('/update-implemented-places', [WebController::class,"update_implemented_places"]);

Route::post('/update_status', [UserController::class, "update_status"]);

Route::post('/forgot', [UserController::class, "forgetpassword"])->name('user.forgot');

Route::get('/reset_password/{token}', [UserController::class, "showResetPasswordForm"])->name('user.reset_password');

Route::post('/password_reset', [UserController::class, "submitResetPasswordForm"])->name('user.password_reset');

Route::post('logout', [UserController::class, 'user_logout'])->name('logout');

Route::get('/application_one', [WebController::class, 'form_one_new'])->name('application_one')->middleware('isLoggedIn');

Route::get('/user_profile', [UserController::class, "user_profile"])->name('user.profile_user')->middleware('isLoggedIn');

Route::post('/update_profile', [UserController::class, "update_profile"])->name('user.update')->middleware('isLoggedIn');

Route::post('/form_one', [FormOneController::class, "form_one"])->name('form.form_one')->middleware('isLoggedIn');

Route::post('/form_one_approval', [FormOneController::class, "form_one_approval"])->name('form.form_one_approval');

Route::post('/form_two_approval', [FormTwoController::class, "form_two_approval"])->name('form.form_two_approval');

Route::post('/form_three_approval', [FormThreeController::class, "form_three_approval"])->name('form.form_three_approval');

Route::get('/get_institution', [WebController::class, "get_institution"]);

Route::get('/report_hospital', [WebController::class, 'report_generate_hospital'])->name('report_hospital')->middleware('isLoggedIn');

Route::get('/report_approved_software', [WebController::class, 'report_approved_software'])->name('report_approved_software')->middleware('isLoggedIn');

Route::post('/report_hospital_submit', [ReportGenerateController::class, "report_hospital_submit"])->middleware('isLoggedIn');

Route::get('/report_approved_software_submit', [ReportGenerateController::class, "report_approved_software_submit"])->middleware('isLoggedIn');

Route::get('/load_applications_one', [WebController::class, 'load_submitted_forms_one'])->name('load_applications_one')->middleware('isLoggedIn');

Route::get('/load_applications_two', [WebController::class, 'load_submitted_forms_two'])->name('load_applications_two')->middleware('isLoggedIn');

Route::get('/load_applications_three', [WebController::class, 'load_submitted_forms_three'])->name('load_applications_three')->middleware('isLoggedIn');

Route::get('/approval_request/{token}', [WebController::class, "load_request_approval_form"])->name('load_request_approval_form')->middleware('isLoggedIn');

// Data approvar can login the system and approve the application
Route::get('/approval_request_login/{id}', [WebController::class, "load_request_approval_form_login"])->name('load_request_approval_form')->middleware('isLoggedIn');

Route::get('/approval_request_two/{token}', [WebController::class, "load_request_approval_form_two"])->name('load_request_approval_form_two')->middleware('isLoggedIn');

// Data approvar can login the system and approve the application
Route::get('/approval_request_two_login/{id}', [WebController::class, "load_request_approval_form_two_login"])->name('load_request_approval_form_two')->middleware('isLoggedIn');

Route::get('/approval_request_three/{token}', [WebController::class, "load_request_approval_form_three"])->name('load_request_approval_form_three')->middleware('isLoggedIn');

// Data approvar can login the system and approve the application
Route::get('/approval_request_three_login/{id}', [WebController::class, "load_request_approval_form_three_login"])->name('load_request_approval_form_three')->middleware('isLoggedIn');

Route::post('/downloadfile/{file_path}', [FormOneController::class, "downloadfile"])->name('downloadfile');

Route::get('/approval_request_moh/{id}', [FormOneController::class, "load_request_approval_form_moh"])->name('moh.approve')->middleware('isLoggedIn');

Route::get('/approval_request_moh_two/{id}', [FormTwoController::class, "load_request_approval_form_moh_two"])->name('moh.approve_two')->middleware('isLoggedIn');

Route::get('/approval_request_moh_three/{id}', [FormThreeController::class, "load_request_approval_form_moh_three"])->name('moh.approve_three')->middleware('isLoggedIn');

Route::post('/form_one_approval_moh', [FormOneController::class, "form_one_approval_moh"])->name('form.form_one_approval_moh')->middleware('isLoggedIn');

Route::post('/form_two_approval_moh', [FormTwoController::class, "form_two_approval_moh"])->name('form.form_two_approval_moh')->middleware('isLoggedIn');

Route::post('/form_three_approval_moh', [FormThreeController::class, "form_three_approval_moh"])->name('form.form_three_approval_moh')->middleware('isLoggedIn');

Route::get('/application_two/{id}', [WebController::class, 'form_two_get'])->name('application_two')->middleware('isLoggedIn');

Route::get('/application_two', [WebController::class, 'form_two_without_id'])->name('application_two_without_id')->middleware('isLoggedIn');

Route::get('/application_three/{id}', [WebController::class, 'form_three_get'])->name('application_three')->middleware('isLoggedIn');

// Form 1 --> Form 3
Route::get('/application_three_one/{id}', [WebController::class, 'form_three_get_one'])->name('application_three')->middleware('isLoggedIn');

Route::get('/application_three', [WebController::class, 'form_three_without_id'])->name('application_three_without_id')->middleware('isLoggedIn');

Route::post('/form_two/{id}', [FormTwoController::class, "form_two"])->name('form.form_two')->middleware('isLoggedIn');

Route::post('/form_two', [FormTwoController::class, "form_two_without_id"])->name('form.form_two_without_id')->middleware('isLoggedIn');

Route::post('/form_three/{id}', [FormThreeController::class, "form_three"])->name('form.form_three')->middleware('isLoggedIn');

Route::post('/form_three', [FormThreeController::class, "form_three_without_id"])->name('form.form_three_without_id')->middleware('isLoggedIn');

Route::get('/load_approved_institution_id', [WebController::class, "load_approved_institution_id"]);

Route::get('/FileDownload/{name}/{path}', [FormTwoController::class, "FileDownload"])->name('FileDownload');

Route::get('/edit_form_one/{id}', [FormOneController::class, 'edit_form_one'])->name('edit_form_one')->middleware('isLoggedIn');

// Form one Edit Route
Route::get('/form_one_edit_page/{id}', [WebController::class, "form_one_edit_page"])->name('form_one_edit_page')->middleware('isLoggedIn');

Route::post('/form_one_edit', [FormOneController::class, "form_one_edit"])->name('form_one_edit')->middleware('isLoggedIn');

// Form two Edit Route
Route::get('/form_two_edit_page/{id}', [WebController::class, "form_two_edit_page"])->name('form_two_edit_page')->middleware('isLoggedIn');

// Form two Update Route
Route::post('/form_two_edit', [FormTwoController::class, "form_two_edit"])->name('form_two_edit')->middleware('isLoggedIn');

// Form three Edit Route
Route::get('/form_three_edit_page/{id}', [WebController::class, "form_three_edit_page"])->name('form_three_edit_page')->middleware('isLoggedIn');

// Form three Update Route
Route::post('/form_three_edit', [FormThreeController::class, "form_three_edit"])->name('form_three_edit')->middleware('isLoggedIn');

// Check institution ID exist or not in Form_one table
Route::get('/check_institution', [FormOneController::class, "checkInstitution"])->name('check-institution')->middleware('isLoggedIn');

// Check institution ID exist or not in Form_two table
Route::get('/check_institution_form_two', [FormTwoController::class, "checkInstitution"])->name('check-institution-two')->middleware('isLoggedIn');

// Check institution ID exist or not in Form_three table
Route::get('/check_institution_form_three', [FormThreeController::class, "checkInstitution"])->name('check-institution-three')->middleware('isLoggedIn');

// Check system Name same or not
Route::get('/check_system_name', [FormOneController::class, "checkSystemName"]);

// Check institution ID exist or not in Form_one table
Route::get('/check_form_one', [FormTwoController::class, "checkFormOne"])->name('check-institution')->middleware('isLoggedIn');

// Check institution ID exist or not in Form_two table
Route::get('/check_form_two_id', [FormThreeController::class, "checkFormTwo"])->name('check-institution')->middleware('isLoggedIn');

// Form One publish status update
Route::post('/update_publish_status', [FormOneController::class, "updatePublish"]);

// Form Two publish status update
Route::post('/update_publish_status_two', [FormTwoController::class, "updatePublish"]);

// Form Three publish status update
Route::post('/update_publish_status_three', [FormThreeController::class, "updatePublish"]);

// Check whether form two submitted or not while continuing with form one
Route::get('/check_form_one_id', [FormTwoController::class, "checkFormOneID"]);

// Get the Form three data if already submit the form
Route::get('/get_form_three_data', [FormThreeController::class, "getFormThreeData"]);

// Get the Form two data if already submit the form
Route::get('/get_form_two_data', [FormTwoController::class, "getFormTwoData"]);

// Preview the Form_one
Route::get('/preview_form_one/{id}', [WebController::class, 'preview_form_one'])->name('preview_form_one')->middleware('isLoggedIn');

// Preview the Form_two
Route::get('/preview_form_two/{id}', [WebController::class, 'preview_form_two'])->name('preview_form_two')->middleware('isLoggedIn');

// Preview the Form_three
Route::get('/preview_form_three/{id}', [WebController::class, 'preview_form_three'])->name('preview_form_three')->middleware('isLoggedIn');

// Get system name from database
Route::get('/system_name', [WebController::class, 'get_system_name']);

// Get the Form one data to get the system name and institution_id
Route::get('/get_form_one_data_to_check', [FormTwoController::class, "getFormOneDataToCheck"]);

Route::get('/user_guide_docs', [WebController::class, "user_guide"])->middleware('isLoggedIn');

Route::get('/moh_approved_forms_docs', [WebController::class, "moh_approved_forms_docs"])->middleware('isLoggedIn');

Route::get('/SOP_docs', [WebController::class, "SOP_docs"])->middleware('isLoggedIn');

Route::get('/WHO_classification_docs', [WebController::class, "WHO_classification_docs"])->middleware('isLoggedIn');
