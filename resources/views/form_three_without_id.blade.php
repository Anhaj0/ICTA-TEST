@include('admin_layout.header')


<meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    .select2bs4.select2-container--default .select2-selection--multiple .select2-selection__choice[aria-selected=true] {
      background-color: #007bff !important; /* Blue color */
      color: #fff !important; /* White text color */
    }
  </style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header"></section>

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

         @if ($data_approver_availability == 0)
                <div class="alert alert-danger container">
                    <label class="text-center">Before filling out the application, ask a data approver to register for this institution. You won't be able to proceed with the application without a data approver.</label>
                </div>
        @endif

        {{-- Modal for the add new health system --}}
        <div class="modal fade bd-example-modal-lg" id="myModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div>
                        <button id="hide-add-new-system" type="button" class="close" aria-label="Close"
                            style="font-size: 1.5em;">
                            <span class="text-danger rounded d-flex justify-content-center align-items-center"
                                aria-hidden="true"
                                style="width: 1.0em; height: 1.0em; border: 2px solid red;">&times;</span>
                        </button>
                    </div>
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">Add New Health System</h5>
                    </div>
                    <div class="modal-body">
                        <form class="addNewHealthSystem">
                            @csrf
                            <div class="form-row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="health_system_name" class="form-control"
                                        id="health_system_name" placeholder="System Name" maxlength="50" required>
                                    <span id="system-error" class="text-danger"></span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="health_system_short_name" class="form-control"
                                        id="health_system_short_name" placeholder="Short Name" maxlength="10" required>
                                    <span id="system-error2" class="text-danger"></span>
                                </div>

                                <div>
                                    <span id="duplicate_system_name" class="text-danger" style="display: none">This
                                        System name is already registered</span>
                                </div>
                            </div>
                            <div class="text-center">
                                <button id="add_system_name" type="submit" class="btn btn-primary my-1"
                                    style="width: 150px">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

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

            <form action={{ route('form.form_three_without_id') }} method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="card-header header-padding" >
                        <h2 class="card-title">
                           &nbsp; Institution Data
                        </h2>
                    </div>
                    <div class="form-row pl-3 pr-3">
                        <input name="form_two_id" id="form_two_id" value="{{ old('form_two_id') }}" hidden>
                        <div class="form-group col-md-6 pr-3">

                            <?php json_encode($allInstitutions); 
                              $institutionID = $institutionID->organization_id; ?>
                            <label>Health Institution Name * (The institution you chose when user registering)</label>
                            <select id="Institute_id" class="form-control select2bs4" style="width: 100%;"
                                name="HIN" readonly="readonly">
                                <option selected="selected" disabled>Select health institution Name</option>

                                @for ($i = 0; $i < count($allInstitutions); $i++)
                                    <option
                                       {{ (old('HIN') == $allInstitutions[$i]['attributes']['hospital_i'] || $institutionID ==  $allInstitutions[$i]['attributes']['hospital_i'])  ? 'selected' : '' }}
                                        value="{{ $allInstitutions[$i]['attributes']['hospital_i'] }}"
                                        data-type="{{ $allInstitutions[$i]['attributes']['hospital_c'] }}"
                                        data-x="{{ $allInstitutions[$i]['attributes']['x_coordina'] }}"
                                        data-y="{{ $allInstitutions[$i]['attributes']['y_coordina'] }}"
                                        data-address="{{ $allInstitutions[$i]['attributes']['address'] }}"
                                        data-name="{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                        {{ $allInstitutions[$i]['attributes']['hospital_n'] }}</option>
                                @endfor

                            </select>
                            @if ($errors->has('HIN'))
                                <span class="text-danger ">{{ $errors->first('HIN') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Health Institution Type *</label>
                            <select class="form-control select2bs4" id="institution_type" style="width: 100%;"
                                name="institution_type" readonly="readonly">
                                <option selected="selected" disabled="disabled">Select health Institution Type</option>

                                @for ($k = 0; $k < count($allInstitutions); $k++)
                                    <option
                                        {{ old('institution_type') == $allInstitutions[$k]['attributes']['hospital_c'] ? 'selected' : '' }}
                                        value="{{ $allInstitutions[$k]['attributes']['hospital_c'] }}"
                                        data-type="{{ $allInstitutions[$k]['attributes']['hospital_i'] }}">
                                        {{ $allInstitutions[$k]['attributes']['hospital_c'] }}</option>
                                @endfor

                            </select>
                            @if ($errors->has('institution_type'))
                                <span class="text-danger">{{ $errors->first('institution_type') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Health  Institution Location</u></label>
                        <div class="form-group col-md-3 pr-3">
                            <label> (Longitude) *</label>
                            <input type="text" class="form-control" id="long" value="{{ old('long') }}"
                                placeholder="Enter Longitude" name="long" readonly="readonly"/>
                            @if ($errors->has('long'))
                                <span class="text-danger">{{ $errors->first('long') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-3 pr-3">
                            <label>(Latitude) *</label>
                            <input type="text" class="form-control" name="lat" id="lat"
                                value="{{ old('lat') }}" placeholder="Enter Latitude" readonly="readonly"/>
                            @if ($errors->has('lat'))
                                <span class="text-danger">{{ $errors->first('lat') }}</span>
                            @endif
                        </div>

                        <input type="text" hidden id="institution_name" name="institution_name"
                            value="{{ old('institution_name') }}">

                        <div class="form-group col-md-6 pr-3">
                            <label>(Address)</label>

                            <select class="form-control select2bs4" id="institution_location" style="width: 100%;"
                                name="institution_location" readonly="readonly">

                                <option selected="selected" disabled="disabled"> Health Institution Location
                                </option>
                                @for ($y = 0; $y < count($allInstitutions); $y++)
                                    <option
                                        {{ old('institution_location') == $allInstitutions[$y]['attributes']['address'] ? 'selected' : '' }}
                                        value="{{ $allInstitutions[$y]['attributes']['address'] }}"
                                        data-address="{{ $allInstitutions[$y]['attributes']['hospital_i'] }}">
                                        {{ $allInstitutions[$y]['attributes']['address'] }}</option>
                                @endfor
                            </select>
                            @if ($errors->has('institution_location'))
                                <span class="text-danger">{{ $errors->first('institution_location') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-3 pr-3">
                            <label>No Of Health Care Workers</label>
                            <input type="number" class="form-control" name="no_of_workers"
                                value="{{ old('no_of_workers') }}" placeholder="Enter No of health care workers" onkeyup="check_number(id)"/>
                            @if ($errors->has('no_of_workers'))
                                <span class="text-danger">{{ $errors->first('no_of_workers') }}</span>
                            @endif
                            <span id="span_no_of_workers" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-9 pr-3">
                            <label>Facilities of the Institution</label>
                            <input type="text" class="form-control" name="no_of_facilities"
                                value="{{ old('no_of_facilities') }}" placeholder="Enter Facilities of the Institution"
                                   id="no_of_facilities"/>
                            @if ($errors->has('no_of_facilities'))
                                <span class="text-danger">{{ $errors->first('no_of_facilities') }}</span>
                            @endif
                            <span id="span_no_of_facilities" class="text-danger"></span>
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
                            <div style="display: flex">
                                <select class="form-control select2bs4" id="system_name" style="width: 70%;"
                                    name="system_name">

                                    <option selected="selected" disabled="disabled">Select health Information System
                                    </option>
                                    @foreach ($systems as $system)
                                        <option value="{{ $system->short_code }}"
                                            {{ old('system_name') == $system->short_code ? 'selected' : '' }}>
                                            {{ $system->system_name }} / {{ $system->short_code }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-info ml-3" data-toggle="modal"
                                    data-target="#myModal" value="">Add New</button>
                            </div>
                            @if ($errors->has('system_name'))
                                <span id="system_name_error" class="text-danger">{{ $errors->first('system_name') }}</span>
                            @endif
                            <span id="span_system_name" class="text-danger"></span>
                            <span id="is_institution_empty" class="text-danger" hidden>Select Institution First</span>
                            <span id="is_institution_exist" class="text-danger" hidden>This System Already Registered
                                for this Institution</span>
                        </div>

                        {{-- <div class="form-group col-md-6 pr-3">
                            <label>Health Focus Area</label>
                            <input type="text" class="form-control" name="focus_area"
                                value="{{ old('focus_area') }}"
                                   placeholder="Enter Health Focus Area.. Max length 255 characters" id="focus_area"
                                   onkeyup="check_dataset(id)"/>
                            @if ($errors->has('focus_area'))
                                <span class="text-danger">{{ $errors->first('focus_area') }}</span>
                            @endif
                            <span id="span_focus_area" class="text-danger"></span>
                        </div> --}}

                            <div class="form-group col-md-3 pr-3">
                                <label>Version</label>
                                <input type="text" class="form-control" name="version"
                                    value="{{ old('version') }}" placeholder="Enter Version"/>
                                @if ($errors->has('version'))
                                    <span class="text-danger">{{ $errors->first('version') }}</span>
                                @endif
                            </div>

                            <div class="form-group col-md-3 pr-3">
                                <label>Release Year</label>
                                <input type="text" class="form-control" name="release_year" id="datepicker"
                                    value="{{ old('release_year') }}" placeholder="Enter Release Year"/>
                                @if ($errors->has('release_year'))
                                    <span class="text-danger">{{ $errors->first('release_year') }}</span>
                                @endif
                            </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Main Scope (e.g.: NCD, MCH, Medical
                                Supplies)/Overview of digital health
                                Implementation *</label>
                            <input type="text" class="form-control" name="main_scope"
                                value="{{ old('main_scope') }}"
                                   placeholder="Enter Main Scope/Overview of digital health Implementation"
                                   id="main_scope" onkeyup="check_dataset(id)"/>
                            @if ($errors->has('main_scope'))
                                <span class="text-danger">{{ $errors->first('main_scope') }}</span>
                            @endif
                            <span id="span_main_scope" class="text-danger"></span>
                        </div>
                    </div>

                    {{-- newly created --}}

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>What is the Key Health System Challenge addressed by the Digital Health Intervention.? *</label>
                            <select class="form-control" name="system_challenges" id="system_challenges">
                                <option value="" style="font-weight: bold; color: rgb(0, 110, 255);">Need or problem to be addressed</option>

                                @php $topic1 = false; $topic2 = false;$topic3 = false;$topic4 = false; $topic5 = false; $topic6 = false;$topic7 = false;$topic8 = false; @endphp

                                @foreach($health_system_challenge as $system_challenges)

                                    @if ($system_challenges->topic == '1')
                                        @if (!$topic1)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">1.Information</option>
                                            @php $topic1 = true; @endphp
                                        @endif
                                        <option value="{{ $system_challenges->discription }}" @if(old('system_challenges') == $system_challenges->discription) selected @endif>{{ $system_challenges->discription }}</option>

                                    @elseif ($system_challenges->topic == '2' )
                                        @if (!$topic2)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">2.Availability</option>
                                            @php $topic2 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}" @if(old('system_challenges') == $system_challenges->discription) selected @endif>{{ $system_challenges->discription }}</option>

                                    @elseif ($system_challenges->topic == '3' )
                                        @if (!$topic3)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">3.Quality</option>
                                            @php $topic3 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}" @if(old('system_challenges') == $system_challenges->discription) selected @endif>{{ $system_challenges->discription }}</option>

                                    @elseif ($system_challenges->topic == '4' )
                                        @if (!$topic4)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">4.Acceptability</option>
                                            @php $topic4 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}" @if(old('system_challenges') == $system_challenges->discription) selected @endif>{{ $system_challenges->discription }}</option>

                                    @elseif ($system_challenges->topic == '5' )
                                        @if (!$topic5)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">5.Utilization</option>
                                            @php $topic5 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}" @if(old('system_challenges') == $system_challenges->discription) selected @endif>{{ $system_challenges->discription }}</option>

                                    @elseif ($system_challenges->topic == '6' )
                                        @if (!$topic6)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">6.Efficiency</option>
                                            @php $topic6 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}" @if(old('system_challenges') == $system_challenges->discription) selected @endif>{{ $system_challenges->discription }}</option>

                                    @elseif ($system_challenges->topic == '7' )
                                        @if (!$topic7)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">7.Cost</option>
                                            @php $topic7 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}" @if(old('system_challenges') == $system_challenges->discription) selected @endif>{{ $system_challenges->discription }}</option>

                                    @elseif ($system_challenges->topic == '8' )
                                        @if (!$topic8)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">8.Accountability</option>
                                            @php $topic8 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}" @if(old('system_challenges') == $system_challenges->discription) selected @endif>{{ $system_challenges->discription }}</option>

                                    @endif

                                @endforeach

                            </select>
                            @if ($errors->has('system_challenges'))
                                <span class="text-danger">{{ $errors->first('system_challenges') }}</span>
                            @endif
                            <span id="span_system_challenges" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>What is the Digital Health Intervention? *</label>
                            <select class="form-control" name="proposal_intervention" id="proposal_intervention">
                                <option value="">Select Digital Health Interventions</option>

                                @php $topic1 = false; $topic2 = false;$topic3 = false;$topic4 = false; @endphp

                                @foreach($digital_health_interventions as $intervention)

                                    @if ($intervention->topic == '1')
                                        @if (!$topic1)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">1.0 CLIENTS</option>
                                            @php $topic1 = true; @endphp
                                        @endif
                                            <option value="{{ $intervention->discription }}" @if(old('proposal_intervention') == $intervention->discription) selected="selected" @endif>{{ $intervention->discription }}</option>
                                    @elseif ($intervention->topic == '2' )
                                        @if (!$topic2)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">2.0 HEALTHCARE PROVIDERS</option>
                                            @php $topic2 = true; @endphp
                                        @endif
                                            <option value="{{ $intervention->discription }}" @if(old('proposal_intervention') == $intervention->discription) selected="selected" @endif>{{ $intervention->discription }}</option>
                                    @elseif ($intervention->topic == '3' )
                                        @if (!$topic3)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">3.0 HEALTH STSTEM MANAGERS</option>
                                            @php $topic3 = true; @endphp
                                        @endif
                                            <option value="{{ $intervention->discription }}" @if(old('proposal_intervention') == $intervention->discription) selected="selected" @endif>{{ $intervention->discription }}</option>
                                    @elseif ($intervention->topic == '4' )
                                        @if (!$topic4)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">4.0 DATA SERVICES</option>
                                            @php $topic4 = true; @endphp
                                        @endif
                                            <option value="{{ $intervention->discription }}" @if(old('proposal_intervention') == $intervention->discription) selected="selected" @endif>{{ $intervention->discription }}</option>
                                    @endif

                                @endforeach

                            </select>
                            @if ($errors->has('proposal_intervention'))
                                <span class="text-danger">{{ $errors->first('proposal_intervention') }}</span>
                            @endif
                            <span id="span_proposal_intervention" class="text-danger"></span>
                        </div>
                    </div>

                    {{-- .. --}}

                                   <div class="form-row pl-3 pr-3">
                        {{-- <div class="form-group col-md-6 pr-3">
                            <label>What is the Health System Category? *</label>
                            <input type="text" class="form-control" name="system_category"
                                value="{{ old('system_category') }}"
                                   placeholder=" ICT system that delivers one or more of the Digital Health Interventions.. Max length 255 characters"
                                   id="system_category" onkeyup="check_dataset(id)"/>
                            @if ($errors->has('system_category'))
                                <span class="text-danger">{{ $errors->first('system_category') }}</span>
                            @endif
                            <span id="span_system_category" class="text-danger"></span>
                        </div>  --}}
                        <div class="form-group col-md-12 pr-3">
                            <label for="system_category">What is the Health System Category? *</label>
                            <select class="form-control" name="system_category" id="system_category" onchange="check_dataset(this.value)">
                                <option selected="selected" disabled="disabled">ICT system that delivers one or more of the Digital Health Interventions</option>
                                <option value="Census, population information & data warehouse" {{ old('system_category') === 'Census, population information & data warehouse' ? 'selected' : '' }}>Census, population information & data warehouse</option>
                                <option value="Civil registration & vital statistics"            {{ old('system_category') === 'Civil registration & vital statistics' ? 'selected' : '' }}>Civil registration & vital statistics</option>
                                <option value="Client applications"                              {{ old('system_category') === 'Client applications' ? 'selected' : '' }}>Client applications</option>
                                <option value="Client communication systems"                     {{ old('system_category') === 'Client communication systems' ? 'selected' : '' }}>Client communication systems</option>
                                <option value="Clinical terminology & classifications"          {{ old('system_category') === 'Clinical terminology & classifications' ? 'selected' : '' }}>Clinical terminology & classifications</option>
                                <option value="Community-based information system"               {{ old('system_category') === 'Community-based information system' ? 'selected' : '' }}>Community-based information system</option>
                                <option value="Data interchange interoperability and accessibility" {{ old('system_category') === 'Data interchange interoperability and accessibility' ? 'selected' : '' }}>Data interchange interoperability and accessibility</option>
                                <option value="Electronic medical record"                       {{ old('system_category') === 'Electronic medical record' ? 'selected' : '' }}>Electronic medical record</option>
                                <option value="Emergency response systemI"                       {{ old('system_category') === 'Emergency response system' ? 'selected' : '' }}>Emergency response system</option>
                                <option value="Environmental monitoring system"                {{ old('system_category') === 'Environmental monitoring system' ? 'selected' : '' }}>Environmental monitoring system</option>
                                <option value="Facility management information system"           {{ old('system_category') === 'Facility management information system' ? 'selected' : '' }}>Facility management information system</option>
                                <option value="Geographic information system (GIS)"              {{ old('system_category') === 'Geographic information system (GIS)' ? 'selected' : '' }}>Geographic information system (GIS)</option>
                                <option value="Health finance & insurance information system"   {{ old('system_category') === 'Health finance & insurance information system' ? 'selected' : '' }}>Health finance & insurance information system</option>
                                <option value="Health management information system (HMIS)"      {{ old('system_category') === 'Health management information system (HMIS)' ? 'selected' : '' }}>Health management information system (HMIS)</option>
                                <option value="Human resource information system"                {{ old('system_category') === 'Human resource information system' ? 'selected' : '' }}>Human resource information system</option>
                                <option value="Identification registries and directories*"       {{ old('system_category') === 'Identification registries and directories' ? 'selected' : '' }}>Identification registries and directories</option>
                                <option value="Knowledge management system"                     {{ old('system_category') === 'Knowledge management system' ? 'selected' : '' }}>Knowledge management system</option>
                                <option value="Laboratory & diagnostics information system"     {{ old('system_category') === 'Laboratory & diagnostics information system' ? 'selected' : '' }}>Laboratory & diagnostics information system</option>
                                <option value="Learning & training system"                       {{ old('system_category') === 'Learning & training system' ? 'selected' : '' }}>Learning & training system</option>
                                <option value="Logistics management information system (LMIS)"   {{ old('system_category') === 'Logistics management information system (LMIS)' ? 'selected' : '' }}>Logistics management information system (LMIS)</option>
                                <option value="Pharmacy information system"                     {{ old('system_category') === 'Pharmacy information system' ? 'selected' : '' }}>Pharmacy information system</option>
                                <option value="Public health and disease surveillance system"    {{ old('system_category') === 'Public health and disease surveillance system' ? 'selected' : '' }}>Public health and disease surveillance system</option>
                                <option value="Research information system"                      {{ old('system_category') === 'Research information system' ? 'selected' : '' }}>Research information system</option>
                                <option value="Shared Health Record & health information repositories" {{ old('system_category') === 'Shared Health Record & health information repositories' ? 'selected' : '' }}>Shared Health Record & health information repositories</option>
                                <option value="Telemedicine"                                     {{ old('system_category') === 'Telemedicine' ? 'selected' : '' }}>Telemedicine</option>

                            </select>
                            @if ($errors->has('system_category'))
                                <span class="text-danger">{{ $errors->first('system_category') }}</span>
                            @endif
                            <span id="span_system_category" class="text-danger"></span>
                        </div>

                    </div>

                    {{-- <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Has the system changed from the specifications given with
                            Form-2 during the enlistment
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

                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="geographic_scope" name="geographic_scope" value="National"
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
                        <div class="form-group col-md-6 pr-3" id="implemented_place_div">
                            <label>Place/s implemented</label><br>

                            <?php json_encode($allInstitutions); ?>
                            <select onchange="places(this)" data-placeholder="Search and Select"
                                name="implemented_place" id="implemented_place" class="form-control select2bs4"
                                multiple>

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
                            @if ($errors->any())
                                <script>
                                    var id = $('#Institute_id').val();
                                    var name = $('option:selected', '#Institute_id').data("name");

                                    console.log(id,name)

                                  //  $('#implemented_place option:selected').remove();

                                    // $('#implemented_place').append($('<option>', {
                                    //     value: id + ',' + name,
                                    //     text: name,
                                    //     selected: true
                                    // }));

                                    var iplaces = $("#implemented_place").val();
                                    $("#implemented_places_copy").val(iplaces);
                                    console.log(iplaces);
                                </script>
                                <span class="text-danger"> Please choose the implemented places again.</span>
                            @endif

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
                        <label>
        <input type="checkbox" id="toggleCheckbox" onclick="toggleContent()"> Upload from a CSV file
    </label>
                        
                        <div class="form-group col-md-6 pr-3" id="csv_file_upload">
                             <label>Place/s implemented : (Please attach a CSV file)</label><br>
                             <div style="padding-bottom:10px">
                              <a href="{{ url('uploads/form_three_implemented_place.csv') }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Sample CSV Document </a><br>
                              </div>
                            <div class="custom-file col-md-12 pr-3">
                                <!-- <input type="file" id="outcome" name="outcome" class="form-control" /> -->
                                <input type="file" class="custom-file-input" name="csv_file" id="csv_file">
                                <label class="custom-file-label" id="csv_file_label" for="csv_file">Choose a CSV file (.csv files
                                    only, 5MB max file size)</label>
                            </div>
                            <div style="padding-top: 10px"><label id="clear_csv_file" class="btn btn-danger">Clear</label></div>
                            @if ($errors->has('csv_file'))
                                <span class="text-danger">{{ $errors->first('csv_file') }}</span>
                            @endif
                        </div>

                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Details of piloting
                        </h2>
                    </div>

                    <div class="form-row pr-3 pl-3">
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
                    </div>

                    <div class="form-row pr-3 pl-3">
                        <label>Outcome: (Please attach a detailed report)</label>
                        <div class="form-group col-md-12 pr-3">

                            <div class="custom-file col-md-5 pr-3">
                                <!-- <input type="file" id="outcome" name="outcome" class="form-control" /> -->
                                <input type="file" class="custom-file-input" name="outcome" id="outcome">
                                <label class="custom-file-label" for="customFile">Choose Outcome (.PDF or .docx files
                                    only, 5MB max file size)</label>
                            </div>
                            <div style="padding-top: 10px"><label id="clear_outcome_file" class="btn btn-danger">Clear</label></div>
                            @if ($errors->has('outcome'))
                                <span class="text-danger">{{ $errors->first('outcome') }}</span>
                            @endif
                        </div>
                    </div>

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
                                    value="10-100" {{ old('no_of_health_workers') == '10-100' ? 'checked' : '' }}>
                                <label class="form-check-label">10-100</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="no_of_health_workers" name="no_of_health_workers"
                                    value="100-1000" {{ old('no_of_health_workers') == '100-1000' ? 'checked' : '' }}>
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
                                    value=">10000" {{ old('no_of_health_workers') == '>10000' ? 'checked' : '' }}>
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
                            <input type="number" class="form-control" name="clients"
                                placeholder="Enter Your Answer" value="{{ old('clients') }}" />
                            @if ($errors->has('clients'))
                                <span class="text-danger">{{ $errors->first('clients') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label> Current users (at the date of submission of the form)?</label>
                            <input type="number" class="form-control" name="current_users"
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
                                name="full_users" placeholder="Enter Your Answer" />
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
                        <!-- <label class="form-group col-md-12"> I hereby attest that all details provided above are true -->
                            <!-- to my knowledge</label> -->
                        <div class="form-group col-md-12 pr-3">
                            <label>Name of the Developer / Company</label>
                            <input type="text" class="form-control" value="{{ old('developer_name') }}"
                                name="developer_name" id="developer_name" onkeyup="check_string(id)"
                                placeholder="Enter name of the Developer" />
                            @if ($errors->has('developer_name'))
                                <span class="text-danger">{{ $errors->first('developer_name') }}</span>
                            @endif
                            <span id="span_developer_name" class="text-danger"></span>

                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Contact Details</label>
                            <input type="text" class="form-control" value="{{ old('developer_designation') }}"
                                name="developer_designation" id="developer_designation"
                                placeholder="Enter Contact Details" />
                            @if ($errors->has('developer_designation'))
                                <span class="text-danger">{{ $errors->first('developer_designation') }}</span>
                            @endif
                            <span id="span_developer_designation" class="text-danger"></span>

                        </div>

                     <!--    <div class="form-group col-md-6 pr-3">
                            <label>Date</label>
                            <input type="text" class="form-control dates" value="{{ old('developer_date') }}"
                                name="developer_date" placeholder="YYYY-MM-DD" />
                            @if ($errors->has('developer_date'))
                                <span class="text-danger">{{ $errors->first('developer_date') }}</span>
                            @endif
                        </div> -->
                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Signatures of the Applicant/ Applicants
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Signatures of the developer and the applicant</label>
                            <ul class="list-group">
                                <li class="list-group-item">
                                 I hereby attest that all details provided above are true to the best of my knowledge.<br /><br />
                                    I understand that the Ministry of Health reserves the right, in its sole discretion, to decide on applications for enlisting and/or verification of electronic health information systems. The Ministry of Health shall not be liable for any loss whatsoever to the institution resulting from any such decision made.<br /><br />
                                    Furthermore, if our institution’s conduct violates any policies, regulations, or procedures of the Ministry of Health, I understand that the enlisting status and/or the verification status of the concerned health information system may be withdrawn at the sole discretion of the Ministry.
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
                            <input type="tel" pattern="[0-9]{10}" class="form-control" name="applicant_contact"
                                value="{{ session('mobile') }}" placeholder="0771234567 (10 Digits Only)"
                                maxlength="10" readonly />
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
                             @if($data_approver)
                            <input type="email" class="form-control" value="{{ old('email_of_head') }}"
                                name="email_of_head" placeholder="Enter Email of the Head of Institution:"
                                id="email_of_head" onkeyup="check_email(id)" />
                            @else
                                <input type="email" readonly class="form-control" value="No Data Approver available">
                            @endif
                            @if ($errors->has('email_of_head'))
                                <span class="text-danger">{{ $errors->first('email_of_head') }}</span>
                            @endif
                            <span id="span_email_of_head" class="text-danger"></span>

                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Date *</label>
                            <input type="text" class="form-control dates" name="date"
                                value="{{ old('date',date('Y-m-d')) }}" placeholder="YYYY-MM-DD" />
                            @if ($errors->has('date'))
                                <span class="text-danger">{{ $errors->first('date') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        @if ($errors->has('signed'))
                            <span class="text-danger">{{ $errors->first('signed') }}</span>
                        @endif
                    </div>


                    <div class="card-footer">
                        <button type="submit" id="submitbtn" class="btn btn-primary">
                            Submit
                        </button>
                        <div class="row pl-2 pr-3">
                            <span id="span_submit_btn" class="text-danger"></span>
                        </div>
                    </div>
            </form>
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

        $("#datepicker").datepicker({
            format: "yyyy",
            viewMode: "years",
            minViewMode: "years",
            autoclose: true
        });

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


        $('#hide-add-new-system').click(function() {
            $('#myModal').modal('hide');
        });


        $('#clear_outcome_file').click(function (){
            $('#outcome').val('');

            $('#outcome').next('.custom-file-label').html('Choose Outcome (.PDF or .docx files only, 5MB max file size)' );

        });

        $('#clear_csv_file').click(function (){
            $('#csv_file').val('');

            $('#csv_file').next('.custom-file-label').html('Choose a CSV file (.csv files only, 5MB max file size)' );

        });

        $('#clear_implemented_details_file').click(function (){
            $('#implemented_details').val('');

            $('#implemented_details').next('.custom-file-label').html('Choose Implemented Details (.PDF or .docx files only, 5MB max file size)' );

        });

    });


    $('input:radio[name="changed"]').change(
        function() {
            if ($(this).is(':checked') && $(this).val() == 'Yes') {

                $(`<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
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
                $("#myModal2").modal({
                    backdrop: 'static',
                    keyboard: false
                });

                //Remove the modal once it is closed.
                $("#myModal2").on('hidden.bs.modal', function() {
                    $("#myModal2").remove();
                });

                //Pass true to callback function
                $(".btn-yes").click(function() {
                    var result = window.location.href.split('/').reverse()[0];
                    window.location.href = `/form_two_edit_page/${result}`

                });

                //Pass false to the callback function
                $(".btn-no").click(function() {
                    $("#no").prop("checked", true);
                    $("#myModal2").modal("hide");
                });
            }
        })


    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        // $('#Institute_id').on('change', function() {

            var institutionId = $('#Institute_id').val();
            var systemName = $('#system_name').val();

            $.ajax({
                url: '/check_institution_form_three',
                type: 'GET',
                data: {
                    institutionId: institutionId,
                    systemName: systemName
                },
                success: function(response) {
                    if (response.exists) {
                        $('#is_institution_exist').prop('hidden', true);
                    } else {
                        $('#is_institution_exist').prop('hidden', false);
                        $('#system_name').val('');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error checking Institution ID.' + errorThrown);
                }
            });

            var allInstitutions = <?php echo json_encode($allInstitutions); ?>;
            $('#lat').val("");
            $('#long').val("");
            $('#institution_name').val("");
            $("#institution_location option[disabled='disabled']").attr("selected", "selected");
            $("#institution_location").trigger('change');
            $("#institution_type option[enabled='enabled']").attr("selected", "selected");
            // $("#institution_type option[disabled='disabled']").attr("selected", "selected");
            $("#institution_type").trigger('change');
            var id = $(this).val();
            var name = $('option:selected', this).data("name");
            var type = $('option:selected', this).data("type");
            var x = $('option:selected', this).data("x");
            var y = $('option:selected', this).data("y");
            var address = $('option:selected', this).data("address");
            console.log(name);

            $('#implemented_place option:selected').remove();
            $('#implemented_place').append($('<option>', {
                value: id + ',' + name,
                text: name,
                selected: true
            }));

            var iplaces = $("#implemented_place").val();
            $("#implemented_places_copy").val(iplaces);
            console.log(iplaces);

            $('#lat').val(y);
            $('#long').val(x);
            $('#institution_name').val(name);
            $("#institution_location option[data-address='" + id + "']").attr("selected", "selected");
            // $("#institution_location option[value='" + address + "']").attr("selected", "selected");
            $("#institution_location").val(address);
            $("#institution_location").trigger('change');
            $("#institution_type option[data-type='" + id + "']").attr("selected", "selected");
            // $("#institution_type option[value='" + type + "']").attr("selected", "selected");
            // $("#institution_type").trigger('change');
            $("#institution_type").val(type);
            $("#institution_type").change();
            $("#institution_type").attr('readonly', true);
            $("#institution_location").attr('readonly', true);
            $('#lat').prop('readonly', true);
            $('#long').prop('readonly', true);
        // });
        if ($("#Institute_id option[disabled]:selected").val() == null) {
            $("#institution_type").attr('readonly', true);
            $("#institution_location").attr('readonly', true);
            $('#lat').prop('readonly', true);
            $('#long').prop('readonly', true);
        };

    });

    $('#system_name').change(function() {

        $('#system_name_error').hide();

        console.log("changed:");
        if ($(this).val() == "") {
            console.log("checked:");
            $('#myModal').modal('show');
        }

        var institutionId = $('#Institute_id').val();
        var systemName = $('#system_name').val();

        if (institutionId == null) {

            $('#is_institution_empty').prop('hidden', false);
            $('#system_name').val('');
        } else {
            $('#is_institution_empty').prop('hidden', true);
        }

        // Send an AJAX request to check if the institutionId exists in the Institution table
        $.ajax({
            url: '/check_institution_form_three',
            type: 'GET',
            data: {
                institutionId: institutionId,
                systemName: systemName
            },
            success: function(response) {
                if (response.exists) {
                    $('#is_institution_exist').prop('hidden', true);
                } else {
                    $('#is_institution_exist').prop('hidden', false);
                    $('#system_name').val('');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error checking Institution ID.' + errorThrown);
            }
        });

        $.ajax({
            url: '/check_form_two_id',
            type: 'GET',
            data: {
                institutionId: institutionId,
                systemName: systemName
            },
            success: function(response) {
                if (response.exists) {
                    if (response.form_two_id) {
                        $('#form_two_id').val(response.form_two_id);

                    }

                } else {

                    $('#form_two_id').val(0);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error checking Institution ID.' + errorThrown);
            }
        });

    });


    $('#add_system_name').click(function(event) {
        event.preventDefault();
        var system_name = $('#health_system_name').val();
        var short_code = $('#health_system_short_name').val();
        // alert(system_name);
        $.ajax({
            url: '/addNewHealthSystem',
            type: 'post',
            data: {
                system_name: system_name,
                short_code: short_code
            },
            success: function(response) {
                // alert("keee");
                $('#myModal').modal('hide');
                $.ajax({
                    url: '/system_name',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        //  alert(data);
                        var dropdown = $('#system_name');
                        dropdown.empty();
                        $.each(data, function(index, value) {
                            dropdown.append($('<option/>', {
                                value: value.short_code,
                                text: value.system_name + ' / ' +
                                    value.short_code

                            }));
                        });
                        $('#system_name').val('');
                        $('#health_system_name').val('');
                        $('#health_system_short_name').val('');
                    },
                    error: function(xhr, textStatus, errorThrown) {
                        console.log("Error updating data: " + errorThrown);
                    }
                });
            },
            error: function(xhr, textStatus, errorThrown) {
                console.log("Error updating data: " + errorThrown);
                // alert("errorrr");
                $('#duplicate_system_name').show();
            }
        });
    });
</script>

<script>
    function clearImplementedPlace() {
        var implement_select = document.getElementById('implemented_place');
         $('#implemented_place option:selected').remove();
    }

     function toggleContent() {
            var checkbox = document.getElementById("toggleCheckbox");
            var csvUploadDiv = document.getElementById("csv_file_upload");
            var fileInput = document.getElementById("csv_file");
            var fileLabel = document.getElementById("csv_file_label");
            console.log(fileInput.value);

            if (checkbox.checked) {
                csvUploadDiv.style.display = "block";
                implemented_places_copy.value = "";
                clearImplementedPlace();
                $('#implemented_place').prop('disabled', true);
                // implemented_place_div.style.display = "none";
            } else {
                csvUploadDiv.style.display = "none";
                $('#implemented_place').prop('disabled', false);
                implemented_place_div.style.display = "block";
                fileInput.value = "";
                fileLabel.innerHTML = "Choose a CSV file (.csv files only, 5MB max file size)";
            }
        }

    $("#health_system_name").on("input", function() {
        $('#duplicate_system_name').hide();
        var health_system_name_val = $(this).val();
        var pattern = /^[A-Za-z0-9 _-]+$/;

        if (!pattern.test(health_system_name_val)) {
            $(this).get(0).setCustomValidity("Invalid characters.");
            $("#system-error").text("Invalid characters.");

            $('#add_system_name').prop('disabled', true);
        } else {
            $(this).get(0).setCustomValidity("");
            $("#system-error").text("");

            $('#add_system_name').prop('disabled', false);
        }
    });

    $("#health_system_short_name").on("input", function() {
        $('#duplicate_system_name').hide();
        var health_system_short_name_val = $(this).val();
        var pattern = /^[A-Za-z0-9 _-]+$/;

        if (!pattern.test(health_system_short_name_val)) {
            $(this).get(0).setCustomValidity("Invalid characters.");
            $("#system-error2").text("Invalid characters.");

            $('#add_system_name').prop('disabled', true);
        } else {
            $(this).get(0).setCustomValidity("");
            $("#system-error2").text("");

            $('#add_system_name').prop('disabled', false);
        }
    });


    $(document).ready(function() {
        $('.form-control').on('input', function() {
            var inputField = $(this);
            var validationMessage = inputField.siblings('.text-danger'); // Assuming the validation message element is a sibling

            // Hide the validation message
            validationMessage.hide();
        });

        $('#submitbtn').on('click', function (){
           var check_implemented_place = $('#implemented_places_copy').val();
           var institution_Id = $('#Institute_id').val();
           var institution_Name = $('#institution_name').val();
           var set_Institution = institution_Id+','+institution_Name;

           if(check_implemented_place === null || check_implemented_place === ''){
               // alert("it's null");
               $('#implemented_places_copy').val(set_Institution);
           }else {
               // alert(check_implemented_place);
           }

        });
    });
</script>

<body>
    {{-- <script src="https://js.arcgis.com/4.15/"></script>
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
            @endif
        </script> --}}
</body>
