@include('admin_layout.header')


<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!--   <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>General Form</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">General Form</li>
            </ol>
          </div>
        </div>
      </div> -->
        <!-- /.container-fluid -->
    </section>


    <!-- Main content -->
    <section class="content">
        @if (Session::has('success'))
            <div class="alert alert-success container">
                {{ Session::get('success') }}
                @php
                    Session::forget('success');
                    header('refresh:3;url=/load_applications_three');
                @endphp
            </div>
        @endif

        @if (Session::has('fail'))
            <div class="alert alert-danger container">
                {{ Session::get('fail') }}
                @php
                    Session::forget('fail');
                @endphp
            </div>
        @endif

            @if ($errors->any())
                <div class="alert alert-danger container">
                    <label class="text-center">Please fill out all required fields.</label>
                </div>
            @endif

{{--            <div id="duplication_alert" style="display: none;" class="alert alert-success container">--}}
{{--                <label class="text-center">You already submitted this form.</label>--}}
{{--            </div>--}}

        <!-- general form elements -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    Application for Enlistment Electronic Health Information
                    Systems Form 03
                </h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            @foreach ($form_one_datas as $form_one_data)
                <form action={{ route('form.form_three', $form_one_data->id) }} method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="card-header header-padding" >
                            <h2 class="card-title">
                               &nbsp; Institution Data
                            </h2>
                        </div>
                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-6 pr-3">
                                <input type="hidden" id="form_id" value="{{ $form_one_data->id }}" readonly />
                                <input type="hidden" id="institution_id" name="institution_id"
                                       value="{{ $form_one_data->institution_id }}" readonly />
                                <label>Health Institution Name *</label>
                                <input type="text" class="form-control" id="institution_name" name="institution_name"
                                       value="{{ $form_one_data->institution_name }}" readonly />
                            </div>

                            <div class="form-group col-md-6 pr-3">
                                <label>Health Institution Type *</label>
                                <input type="text" class="form-control" name="institution_type"
                                       value="{{ $form_one_data->institution_type }}" readonly />
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <label class="form-lable col-md-12"><u>Health  Institution Location</u></label>
                            <div class="form-group col-md-3 pr-3">
                                <label> (Longitude) *</label>
                                <input type="text" class="form-control" id="x_coordina"
                                       value="{{ $form_one_data->Longitude }}" name="long" readonly />
                            </div>

                            <div class="form-group col-md-3 pr-3">
                                <label> (Latitude) *</label>
                                <input type="text" class="form-control" id="y_coordina"
                                       value="{{ $form_one_data->Latitude }}" name="lat" readonly />
                            </div>

                            <div class="form-group col-md-6 pr-3">
                                <label> (Address) *</label>

                                <input type="text" class="form-control" name="institution_location"
                                       value="{{ $form_one_data->institution_location }}" readonly />
                            </div>

                            <div class="form-group col-md-3 pr-3">
                                <label>No Of Health Care Workers</label>
                                <input type="number" class="form-control" value="{{ $form_one_data->no_of_workers }}"
                                       name="no_of_workers" readonly />
                            </div>

                            <div class="form-group col-md-3 pr-3">
                                <label>Facilities of the Institution</label>
                                <input type="text" class="form-control"
                                       value="{{ $form_one_data->no_of_facilities }}" name="no_of_facilities" readonly />
                            </div>

                        </div>

                        <div class="card-header header-padding">
                            <h2 class="card-title">
                                &nbsp; Summary of the Proposal
                            </h2>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-6 pr-3">
                                <label>Name of the Health Information System/Digital
                                    Health Solution *</label>
                                <input id="system_name" type="text" class="form-control" value="{{ $form_one_data->system_name }}"
                                       name="system_name" readonly />
                            </div>

                            <div class="form-group col-md-3 pr-3">
                                <label>Version</label>
                                <input type="text" class="form-control" value="{{ $form_one_data->version }}"
                                       name="version" readonly />
                            </div>

                            <div class="form-group col-md-3 pr-3">
                                <label>Release Year</label>
                                <input type="text" class="form-control" value="{{ $form_one_data->release_year }}"
                                       name="release_year" readonly />
                            </div>


                            {{-- <div class="form-group col-md-6 pr-3">
                                <label>Health Focus Area</label>
                                <input type="text" class="form-control" value="{{ $form_one_data->focus_area }}"
                                       name="focus_area" readonly=true />
                            </div> --}}
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-6 pr-3">
                                <label>What is the Health System Category? *</label>
                                <input type="text" class="form-control"
                                       value="{{ $form_one_data->system_category }}" name="system_category" readonly />
                            </div>

                            <div class="form-group col-md-6 pr-3">
                                <label>What is the Digital Health Intervention</label>
                                <input type="text" class="form-control"
                                       value="{{ $form_one_data->system_challenges }}" name="system_challenges"
                                       readonly />
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">



                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-12 pr-3">
                                <label>Main Scope (e.g.: NCD, MCH, Medical
                                    Supplies)/Overview of digital health
                                    Implementation</label>
                                <input type="text" class="form-control" value="{{ $form_one_data->main_scope }}"
                                       name="main_scope" readonly />
                            </div>
                        </div>

                        {{-- <div class="form-row pl-3 pr-3">
                            <label class="form-lable col-md-12">Has the system changed from the specifications given
                                with Form-2 during the enlistment
                                process? (If the answer is “Yes”, Please attach a new Form-2.)</label>
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="yes" value="Yes" name="changed"
                                        {{ old('changed') == 'Yes' ? 'checked' : '' }}>
                                    <label class="form-check-label">Yes</label>
                                </div>
                            </div>

                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="no" value="No" name="changed"
                                        {{ old('changed') == 'No' ? 'checked' : '' }}>
                                    <label class="form-check-label">No</label>
                                </div>
                            </div>
                        </div> --}}

                        <div class="card-header header-padding">
                            <h2 class="card-title">
                                &nbsp; Details of Implementation
                            </h2>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <label class="form-lable col-md-12">Geographic Scope of the project</label>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="geographic_scope" name="geographic_scope"
                                           value="National"
                                        {{ old('geographic_scope') == 'National' ? 'checked' : '' }}>
                                    <label class="form-check-label">National</label>
                                </div>
                            </div>

                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="geographic_scope" name="geographic_scope"
                                           value="Sub National"{{ old('geographic_scope') == 'Sub National' ? 'checked' : '' }}>
                                    <label class="form-check-label">Sub National</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-12 pr-3">
                                <label>If Sub-national; please list the Provinces/RDHS/MOH/Institutions where the
                                    solution is to be
                                    implemented. (Please attach a detailed list if applicable)</label>
                                <div class="custom-file col-md-5 pr-3">
                                    <!-- <input type="file" id="implemented_details" name="implemented_details" class="form-control" /> -->
                                    <input type="file" class="custom-file-input" name="implemented_details"
                                           id="implemented_details">
                                    <label class="custom-file-label" for="customFile">Choose Implemented Details (.PDF
                                        or .docx files only, 5MB max file size)</label>

                                </div>
                                <div style="padding-top: 10px"><label id="clear_implemented_details_file" class="btn btn-danger">Clear</label></div>
                                @if ($errors->has('implemented_details'))
                                    <span class="text-danger">{{ $errors->first('implemented_details') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-row pl-3 pr-3" >
                            <div class="form-group col-md-6 pr-3">
                                <label>Place/s implemented</label><br>
                                    <?php json_encode($allInstitutions); ?>

                                <select onchange="places(this)" data-placeholder="Search and Select"
                                        name="implemented_place" id="implemented_place" class="form-control select2bs4"
                                        multiple>

                                    {{--                                <option value="Colombo - 06">Colombo - 06</option> --}}

                                    <option disabled>Select health institution Name</option>

                                    @for ($i = 0; $i < count($allInstitutions); $i++)
                                        <option
                                            {{ old('HIN') == $allInstitutions[$i]['attributes']['hospital_i'] ? 'selected' : '' }}
                                            value="{{ $allInstitutions[$i]['attributes']['hospital_i'] }},{{ $allInstitutions[$i]['attributes']['hospital_n'] }}"
                                            data-type="{{ $allInstitutions[$i]['attributes']['hospital_c'] }}"
                                            data-x="{{ $allInstitutions[$i]['attributes']['x_coordina'] }}"
                                            data-y="{{ $allInstitutions[$i]['attributes']['y_coordina'] }}"
                                            data-address="{{ $allInstitutions[$i]['attributes']['address'] }}"
                                            data-name="{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                            {{ $allInstitutions[$i]['attributes']['hospital_n'] }}</option>
                                    @endfor

                                </select>

                            </div>
                        </div>

                        <div class="card-header header-padding">
                            <h2 class="card-title">
                                &nbsp; Details of piloting
                            </h2>
                        </div>

                        <div class="form-row pl-3 pr-3">

                            <div class="form-group col-md-6 pr-3">
                                <label>Duration</label>
                                <input type="text" class="form-control" name="implementation_duration"
                                       value="{{ old('implementation_duration') }}" placeholder="Enter Duration"
                                       id="implementation_duration" onkeyup="check_dataset(id)" />
                                @if ($errors->has('implementation_duration'))
                                    <span class="text-danger">{{ $errors->first('implementation_duration') }}</span>
                                @endif
                                <span id="span_implementation_duration" class="text-danger"></span>

                            </div>


                            <div>
                                <input type="hidden" id="implemented_places_copy" name="implemented_places_copy"
                                       class="form-control">
                            </div>
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
                            <script>
                                function places(place) {
                                    var iplaces = $("#implemented_place").val();
                                    $("#implemented_places_copy").val(iplaces);
                                    console.log(iplaces);
                                }
                            </script>

                        </div>

                        <div class="form-row pr-3 pl-3">
                            <label>Outcome: (Please attach a detailed report)</label>
                            <div class="form-group col-md-12 pr-3">

                                <div class="custom-file col-md-5 pr-3">
                                    <!-- <input type="file" id="outcome" name="outcome" class="form-control" /> -->
                                    <input type="file" class="custom-file-input" name="outcome" id="outcome">
                                    <label class="custom-file-label" for="customFile">Choose Outcome (.PDF or .docx
                                        files only, 5MB max file size)</label>
                                </div>
                                <div style="padding-top: 10px"><label id="clear_outcome_file" class="btn btn-danger">Clear</label></div>
                                @if ($errors->has('outcome'))
                                    <span class="text-danger">{{ $errors->first('outcome') }}</span>
                                @endif
                            </div>
                        </div>


                        <!--   <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >If Sub-national; please list the Provinces/RDHS/MOH/Institutions where the solution is to be
                            implemented. (Please attach a detailed list if applicable)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="implemented_details"
                            value="{{ old('implemented_details') }}"
                            placeholder="Enter Your Solution"
                          />
                          @if ($errors->has(''))
                            <span class="text-danger">{{ $errors->first('') }}</span>
@endif
                        </div>
                      </div> -->

                        <!--  <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-5 pr-3">
                          <input type="file" name="implemented_details_file" class="form-control"/>
                        </div>
                        @if ($errors->has(''))
                            <span class="text-danger">{{ $errors->first('') }}</span>
@endif
                        </div> -->

                        <div class="card-header header-padding">
                            <h2 class="card-title">
                                &nbsp; Users
                            </h2>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <label class="form-lable col-md-12">How many health workers will use the system? (Please
                                provide an approximate value)</label>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="no_of_health_workers" name="no_of_health_workers"
                                           value="1-10" {{ old('no_of_health_workers') == '1-10' ? 'checked' : '' }}>
                                    <label class="form-check-label">1-10</label>
                                </div>
                            </div>

                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="no_of_health_workers" name="no_of_health_workers"
                                           value="10-100"
                                        {{ old('no_of_health_workers') == '10-100' ? 'checked' : '' }}>
                                    <label class="form-check-label">10-100</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="no_of_health_workers" name="no_of_health_workers"
                                           value="100-1000"
                                        {{ old('no_of_health_workers') == '100-1000' ? 'checked' : '' }}>
                                    <label class="form-check-label">100-1000</label>
                                </div>
                            </div>

                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="no_of_health_workers" name="no_of_health_workers"
                                           value="1000-10000"
                                        {{ old('no_of_health_workers') == '1000-10000' ? 'checked' : '' }}>
                                    <label class="form-check-label">1000-10000</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="no_of_health_workers" name="no_of_health_workers"
                                           value=">10000"
                                        {{ old('no_of_health_workers') == '>10000' ? 'checked' : '' }}>
                                    <label class="form-check-label">>10000</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            @if ($errors->has('no_of_health_workers'))
                                <span class="text-danger">{{ $errors->first('no_of_health_workers') }}</span>
                            @endif
                        </div>



                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-6 pr-3">
                                <label>How many clients will use the system? (Please provide an approximate value)
                                    ?</label>
                                <input type="number" class="form-control" name="clients" id="clients"
                                       placeholder="Enter Your Answer" value="{{ old('clients') }}" />
                                @if ($errors->has('clients'))
                                    <span class="text-danger">{{ $errors->first('clients') }}</span>
                                @endif
                            </div>

                            <div class="form-group col-md-6 pr-3">
                                <label> Current users (at the date of submission of the form)?</label>
                                <input type="number" class="form-control" name="current_users" id="current_users"
                                       value="{{ old('current_users') }}" placeholder="Enter Your Answer" />
                                @if ($errors->has('current_users'))
                                    <span class="text-danger">{{ $errors->first('current_users') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-6 pr-3">
                                <label>Users after full implementation</label>
                                <input type="number" class="form-control" value="{{ old('full_users') }}"
                                       name="full_users" id="full_users" placeholder="Enter Your Answer" />
                                @if ($errors->has('full_users'))
                                    <span class="text-danger">{{ $errors->first('full_users') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="card-header header-padding">
                            <h2 class="card-title">
                                &nbsp; Details of the developer
                            </h2>
                        </div>

                        <div class="form-row pl-3 pr-3">

                            <label class="form-group col-md-12"> I hereby attest that all details provided above are
                                true to my knowledge</label>
                            <div class="form-group col-md-12 pr-3">
                                <label>Name of the Developer</label>
                                <input type="text" class="form-control" value="{{ old('developer_name') }}"
                                       name="developer_name" id="developer_name" onkeyup="check_string(id)"
                                       placeholder="Enter name of the Developer" />
                                @if ($errors->has('developer_name'))
                                    <span class="text-danger">{{ $errors->first('developer_name') }}</span>
                                @endif
                                <span id="span_developer_name" class="text-danger"></span>

                            </div>

                            <!-- <label class="form-lable col-md-12"
                     >Designation</label
                   >
                   <div class="input-group col-md-5 pr-3">
                    <input
                    type="text"
                    class="form-control"
                    value="{{ old('developer_designation') }}"
                    name="developer_designation"
                  />
                   </div>
                      </div>

                      <div class="form-group col-md-5 pr-3">
                        <label class="form-lable col-md-12" >Date</label>
                        <input
                            type="text"
                            class="form-control dates"
                            value="{{ old('developer_date') }}"
                            name="developer_date"
                          /> -->
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-6 pr-3">
                                <label>Designation:</label>
                                <input type="text" class="form-control"
                                       value="{{ old('developer_designation') }}" name="developer_designation"
                                       id="developer_designation" placeholder="Enter designation of the developer"
                                       onkeyup="check_string(id)" />
                                @if ($errors->has('developer_designation'))
                                    <span class="text-danger">{{ $errors->first('developer_designation') }}</span>
                                @endif
                                <span id="span_developer_designation" class="text-danger"></span>

                            </div>

                            <div class="form-group col-md-6 pr-3">
                                <label>Date</label>
                                <input type="text" class="form-control dates" value="{{ old('developer_date') }}"
                                       name="developer_date" id="developer_date" placeholder="YYYY-MM-DD" />
                                @if ($errors->has('developer_date'))
                                    <span class="text-danger">{{ $errors->first('developer_date') }}</span>
                                @endif
                            </div>
                        </div>


                        <div class="form-row pl-3 pr-3">
                            @if ($errors->has('signed'))
                                <span class="text-danger">{{ $errors->first('signed') }}</span>
                            @endif
                        </div>

                        <div class="card-header header-padding">
                            <h2 class="card-title">
                                &nbsp; Signatures of the Applicant/ Applicants
                            </h2>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-12 pr-3">
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        I/we/The company hereby attest that all details provided above are true to
                                        my/our/company’s
                                        knowledge.<br /><br />
                                        I understand that the Ministry of Health reserves the right, in its sole
                                        discretion, to decide on
                                        applications for enlisting and/ or verification of electronic health information
                                        systems and the
                                        Ministry of Health shall not be liable for any loss whatsoever to me/us/the
                                        company by reason of
                                        any such decision made.
                                        <br /><br />
                                        Similarly, if my/our/company’s conduct violates any policies, regulations or
                                        procedures of the
                                        Ministry of Health, I/we/the company understand that enlisting status and/ or
                                        the verification status
                                        of the concerned health information system may be withdrawn, at the sole
                                        discretion of the
                                        Ministry.
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-12 pr-3">
                                <input type="radio" id="user_agree" value="agree" name="user_agree">
                                <label>This application is filled by {{ session('fname') }} {{ session('lname') }} (
                                    {{ session('user_category') }} ) of {{ session('institute') }} *</label>

                                @if ($errors->has('user_agree'))
                                    <span class="text-danger">You need to accept the agreement</span>
                                @endif
                                <!-- Need To Add Digital Signature -->

                            </div>
                        </div>

                        <div class="card-footer">

                        <div class="form-row pl-3 pr-3">
                            <label class="form-lable col-md-12"><u>Applicant Details</u></label>
                            <div class="form-group col-md-6 pr-3">
                                <label>Name of the Applicant *</label>
                                <input type="text" class="form-control" name="applicant_name"
                                       value="{{ session('fname') . ' ' . session('lname') }}"
                                       placeholder="Enter Applicant Name" id="applicant_name" onkeyup="check_string(id)"
                                       readonly />
                                @if ($errors->has('applicant_name'))
                                    <span class="text-danger">{{ $errors->first('applicant_name') }}</span>
                                @endif
                                <span id="span_applicant_name" class="text-danger"></span>

                            </div>

                            <div class="form-group col-md-6 pr-3">
                                <label>Contact Number *</label>
                                <input type="tel" pattern="[0-9]{10}" class="form-control"
                                       name="applicant_contact" id="applicant_contact" value="{{ session('mobile') }}"
                                       placeholder="0771234567 (10 Digits Only)" maxlength="10" readonly />
                                @if ($errors->has('applicant_contact'))
                                    <span class="text-danger">{{ $errors->first('applicant_contact') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-6 pr-3">
                                <label>Contact email *</label>
                                <input type="email" class="form-control" name="applicant_email"
                                       value="{{ session('email') }}" placeholder="Enter Contact email"
                                       id="applicant_email" onkeyup="check_email(id)" readonly />
                                @if ($errors->has('applicant_email'))
                                    <span class="text-danger">{{ $errors->first('applicant_email') }}</span>
                                @endif
                                <span id="span_applicant_email" class="text-danger"></span>

                            </div>

                            <div class="form-group col-md-6 pr-3">
                                <label>Designation *</label>
                                <input type="text" class="form-control" name="applicant_designation"
                                       value="{{ session('designation') }}" placeholder="Enter Designation"
                                       id="applicant_designation" onkeyup="check_string(id)" readonly />
                                @if ($errors->has('applicant_designation'))
                                    <span class="text-danger">{{ $errors->first('applicant_designation') }}</span>
                                @endif
                                <span id="span_applicant_designation" class="text-danger"></span>

                            </div>
                        </div>


                        <div class="form-row pl-3 pr-3">
                            <label class="form-lable col-md-12"><u>Details of the Head of the institution</u></label>
                            <div class="form-group col-md-6 pr-3">
                                <label>Email of the Head of Institution: *</label>
                                <input type="email" class="form-control" value="{{ old('email_of_head') }}"
                                       name="email_of_head" placeholder="Enter Email of the Head of Institution:"
                                       id="email_of_head" onkeyup="check_email(id)" />
                                @if ($errors->has('email_of_head'))
                                    <span class="text-danger">{{ $errors->first('email_of_head') }}</span>
                                @endif
                                <span id="span_email_of_head" class="text-danger"></span>

                            </div>

                            <div class="form-group col-md-6 pr-3">
                                <label>Date *</label>
                                <input type="text" class="form-control dates" name="date"
                                       value="{{ old('date',date('Y-m-d')) }}" id="submitdate" placeholder="YYYY-MM-DD" />
                                @if ($errors->has('date'))
                                    <span class="text-danger">{{ $errors->first('date') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <button type="submit" id="submitbtn" class="btn btn-primary">
                                Submit
                            </button>
                            <div class="row pl-2 pr-3">
                                <span id="span_submit_btn" class="text-danger"></span>
                            </div>
                            <h3 id="hidesubmitbtn"><span class="badge badge-success">You already submitted this form</span></h3>

    {{--                            @if ($formThreeCheck)--}}
    {{--                                <h3><span class="badge badge-success">You already filled</span></h3>--}}
    {{--                            @else--}}
    {{--                                <button type="submit" id="submitbtn" class="btn btn-primary">--}}
    {{--                                    Submit--}}
    {{--                                </button>--}}
    {{--                                <div class="row pl-2 pr-3">--}}
    {{--                                    <span id="span_submit_btn" class="text-danger"></span>--}}
    {{--                                </div>--}}
    {{--                            @endif--}}

                        </div>
                        </div>

                </form>
            @endforeach
        </div>
        <!-- /.card -->
</div>
<!--/.col (right) -->
</div>
<!-- /.row -->
</div>
<!-- /.container-fluid -->
</section>
<!-- /.content -->
</div>


<!-- /.content-wrapper -->
@include('admin_layout.footer')
<script>
    $(document).ready(function() {

        var institution_name = $('#institution_name').val();
        var institution_id = $('#institution_id').val();
        console.log(institution_id, institution_name)
        $('#implemented_place').append($('<option>', {
            value: institution_id + ',' + institution_name,
            text: institution_name,
            selected: true
        }));

        var iplaces = $("#implemented_place").val();
        $("#implemented_places_copy").val(iplaces);
        console.log(iplaces);


        $("#datepicker").datepicker({
            format: "yyyy",
            viewMode: "years",
            minViewMode: "years",
            autoclose: true
        });


        $(".dates").datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });

        var sig = $('#sig').signature({
            syncField: '#signature',
            syncFormat: 'PNG'
        });
        $('#clear').click(function(e) {
            e.preventDefault();
            sig.signature('clear');
            $("#signature").val('');
        });


        $('#clear_outcome_file').click(function (){
            $('#outcome').val('');

            $('#outcome').next('.custom-file-label').html('Choose Outcome (.PDF or .docx files only, 5MB max file size)' );

        });

        $('#clear_implemented_details_file').click(function (){
            $('#implemented_details').val('');

            $('#implemented_details').next('.custom-file-label').html('Choose Implemented Details (.PDF or .docx files only, 5MB max file size)' );

        });

    });



    //  function cTrig(clickedid) {
    //       if (document.getElementById(clickedid).checked == true) {
    //         return false;
    //       } else {
    //        var box= confirm("Are you sure you want to do this?");
    //         if (box==true){
    //             return true;
    //         }
    //         else{
    //             document.getElementById(clickedid).checked = true;
    //         }
    //       }
    //     }

    $('input:radio[name="changed"]').change(
        function() {
            if ($(this).is(':checked') && $(this).val() == 'Yes') {
                //    var box= confirm("Are you sure you want to do this?");
                // if (box==true){
                // var result = window.location.href.split('/').reverse()[0];
                // window.location.href = `/form_two_edit_page/${result}`
                // }else{
                // $("#no").prop("checked", true);
                // }
                $(`<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                <div class="modal-body text-center mt-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="orange" class="bi bi-question-octagon" viewBox="0 0 16 16">
  <path d="M4.54.146A.5.5 0 0 1 4.893 0h6.214a.5.5 0 0 1 .353.146l4.394 4.394a.5.5 0 0 1 .146.353v6.214a.5.5 0 0 1-.146.353l-4.394 4.394a.5.5 0 0 1-.353.146H4.893a.5.5 0 0 1-.353-.146L.146 11.46A.5.5 0 0 1 0 11.107V4.893a.5.5 0 0 1 .146-.353L4.54.146zM5.1 1 1 5.1v5.8L5.1 15h5.8l4.1-4.1V5.1L10.9 1H5.1z"/>
  <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286zm1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94z"/>
</svg>
</svg>
                    <h5 class="mt-3">Are you sure you want to do this?<h5>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="button" class="btn btn-primary btn-yes" style="width : 20%">Yes</button>
                    <button type="button" class="btn btn-secondary btn-no" style="width : 20%">No</button>
                </div>
                </div>
            </div>
            </div>`).appendTo('body');

                //Trigger the modal
                $("#myModal").modal({
                    backdrop: 'static',
                    keyboard: false
                });

                //Remove the modal once it is closed.
                $("#myModal").on('hidden.bs.modal', function() {
                    $("#myModal").remove();
                });

                //Pass true to callback function
                $(".btn-yes").click(function() {
                    var result = window.location.href.split('/').reverse()[0];
                    window.location.href = `/form_two_edit_page/${result}`

                });

                //Pass false to the callback function
                $(".btn-no").click(function() {
                    $("#no").prop("checked", true);
                    $("#myModal").modal("hide");
                });
            }
        })


    $(document).ready(function() {
        var formTwoId = $('#form_id').val();
        var institutionId = $('#institution_id').val();
        var systemName = $('#system_name').val();
        // alert(formThreeId);

        $.ajax({
            url: '/get_form_three_data',
            type: 'GET',
            data: {
                formTwoId: formTwoId
            },
            success: function(response) {
                if (response.formThreeData) {
                    // alert(response.formThreeData.no_of_health_workers);

                    $('#applicant_name').val(response.formThreeData.applicant_name);
                    $('#applicant_contact').val(response.formThreeData.applicant_contact);
                    $('#applicant_email').val(response.formThreeData.applicant_email);
                    $('#applicant_designation').val(response.formThreeData.applicant_designation);
                    $('#email_of_head').val(response.formThreeData.email_of_head);
                    $('#submitdate').val(response.formThreeData.date);
                    $('#developer_name').val(response.formThreeData.developer_name);
                    $('#developer_designation').val(response.formThreeData.developer_designation);
                    $('#developer_date').val(response.formThreeData.developer_date);
                    $('#clients').val(response.formThreeData.clients);
                    $('#current_users').val(response.formThreeData.current_users);
                    $('#full_users').val(response.formThreeData.full_users);
                    // $('#no_of_health_workers').val(response.formThreeData.no_of_health_workers);
                    $('input[name="no_of_health_workers"][value="' + response.formThreeData
                        .no_of_health_workers + '"]').prop('checked', true);
                    $('#implementation_duration').val(response.formThreeData
                        .implementation_duration);
                    $('input[name="geographic_scope"][value="' + response.formThreeData
                        .geographic_scope + '"]').prop('checked', true);




                } else {

                }
            },
        });

        //  $('#applicant_name').val('Abc');

        $.ajax({
            url: '/check_institution_form_three',
            type: 'GET',
            data: {
                institutionId: institutionId,
                systemName: systemName
            },
            success: function(response) {
                if (response.exists) {
                    $('#hidesubmitbtn').hide();
                } else {
                    $('#submitbtn').hide();
                    $('#hidesubmitbtn').show();
                    // $('#duplication_alert').show();
                    //
                    // setTimeout(function() {
                    //     window.location.href = "/load_applications_three";
                    // }, 3000);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error checking Institution ID.' + errorThrown);
            }
        });
    });
</script>

<body>

<script src="https://js.arcgis.com/4.15/"></script>
@if (Session::has('implemented_places'))
    <script type="text/javascript">
        (function() {
            var implemented = {!! json_encode(session('implemented_places')) !!};

            console.log(implemented);

            var implementedArray = []; // Initialize an empty array to hold the JSON objects

            for (var i = 0; i < implemented.length; i++) {


                var implementedObject = {
                    "implemented_places": implemented[i].implemented_places,
                    "institution_id": implemented[i].institution_id,
                    "status": implemented[i].status,
                    "form_three_id": implemented[i].form_three_id,
                    "system_name": implemented[i].system_name
                };

                var arr2 = {
                    "attributes": implementedObject
                }

                implementedArray.push(arr2);
            }

            require([
                "esri/Map",
                "esri/views/MapView",
                "esri/layers/FeatureLayer",
                "esri/Graphic",
                "esri/widgets/Expand",
                "esri/geometry/SpatialReference",
                "esri/geometry/Point",
                "dojo/dom", "esri/config", "esri/core/urlUtils",
                "esri/layers/GraphicsLayer",
                "dojo/on"
            ], function(
                Map,
                MapView,
                FeatureLayer,
                Graphic,
                Expand,
                SpatialReference,
                Point, dom, esriConfig, urlUtils,
                GraphicsLayer, on
            ) {


                urlUtils.addProxyRule({
                    urlPrefix: "gisapps.nsdi.gov.lk/server",
                    proxyUrl: "https://gisapps.nsdi.gov.lk/Dotnet/proxy.ashx"
                });


                console.log('nsdi');

                var layer_ = new FeatureLayer({
                    url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_Edit/FeatureServer/1"
                });

                const edits = {
                    addFeatures: implementedArray
                };

                console.log(edits);
                applyEditsToIncidents(edits);

                function applyEditsToIncidents(params) {

                    layer_.applyEdits(params).then(function(editsResult) {
                        console.log("Added", editsResult);
                    })
                        .catch(function(error) {
                            console.log(
                                "==============================================="
                            );
                            console.error(
                                "[ applyEdits ] FAILURE: ",
                                error.code,
                                error.name,
                                error.message
                            );
                            console.log("error = ", error);
                        });
                }
            });

        })();
    </script>
@endif
</body>
