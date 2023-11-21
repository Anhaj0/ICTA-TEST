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
                    header('refresh:3;url=/load_applications_two');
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


        {{-- Modal for the add new health system --}}
        <div class="modal fade bd-example-modal-lg" id="myModal" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div>
                        <button id="hide-add-new-system" type="button" class="close"
                                aria-label="Close" style="font-size: 1.5em;">
                                            <span
                                                class="text-danger rounded d-flex justify-content-center align-items-center"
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
                                    <input type="text" name="health_system_name" class="form-control" id="health_system_name"
                                           placeholder="System Name" maxlength="50" required>
                                    <span id="system-error" class="text-danger"></span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="health_system_short_name" class="form-control" id="health_system_short_name"
                                           placeholder="Short Name" maxlength="10" required>
                                    <span id="system-error2" class="text-danger"></span>
                                </div>
                                <div>
                                    <span id="duplicate_system_name" class="text-danger" style="display: none">This System name is already registered</span>
                                </div>
                            </div>
                            <div class="text-center">
                                <button id="add_system_name" type="submit" class="btn btn-primary my-1" style="width: 150px">Submit</button>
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
                    Systems Form 02
                </h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->

            <?php json_encode($allInstitutions); ?>

            <form action="{{ route('form.form_two_without_id') }}" method="POST" enctype="multipart/form-data">

                <!-- <form id="developer" method="POST" enctype="multipart/form-data"> -->
                @csrf
                <div class="card-body">
                    <div class="card-header header-padding" >
                        <h2 class="card-title">
                           &nbsp; Institution Data
                        </h2>
                    </div>
                    <div class="form-row pl-3 pr-3">
                        <input name="form_one_id" id="form_one_id" value="{{ old('form_one_id') }}" hidden>
                        <div class="form-group col-md-6 pr-3">

                            <?php json_encode($allInstitutions); ?>
                            <label>Health Institution Name * (The institution you chose when user registering)</label>
                            <select id="Institute_id" class="form-control select2bs4" style="width: 100%;"
                                    name="HIN">
                                <option selected="selected" disabled>Select health institution Name</option>
                                @for ($i = 0; $i < count($allInstitutions); $i++)
                                    <option
                                        {{ old('HIN') == $allInstitutions[$i]['attributes']['hospital_i'] ? 'selected' : '' }}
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
                                    name="institution_type">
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
                                   placeholder="Enter Longitude" name="long" />
                            @if ($errors->has('long'))
                                <span class="text-danger">{{ $errors->first('long') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-3 pr-3">
                            <label> (Latitude) *</label>
                            <input type="text" class="form-control" name="lat" id="lat"
                                   value="{{ old('lat') }}" placeholder="Enter Latitude" />
                            @if ($errors->has('lat'))
                                <span class="text-danger">{{ $errors->first('lat') }}</span>
                            @endif
                        </div>

                        <input type="text" hidden id="institution_name" name="institution_name"
                               value="{{ old('institution_name') }}">

                        <div class="form-group col-md-6 pr-3">
                            <label> (Address) *</label>

                            <select class="form-control select2bs4" id="institution_location" style="width: 100%;"
                                    name="institution_location">

                                <option selected="selected" disabled="disabled">Select health Institution Location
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

                        <div class="form-group col-md-3 pr-3">
                            <label>No Of Health Care Workers</label>
                            <input type="text" class="form-control" name="no_of_workers"
                                   value="{{ old('no_of_workers') }}" placeholder="Enter No of health care workers"
                                   id="no_of_workers" onkeyup="check_number(id)" />
                            @if ($errors->has('no_of_workers'))
                                <span class="text-danger">{{ $errors->first('no_of_workers') }}</span>
                            @endif
                            <span id="span_no_of_workers" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-9 pr-3">
                            <label>Facilities of the Institution</label>
                            <input type="text" class="form-control" name="no_of_facilities"
                                   value="{{ old('no_of_facilities') }}" placeholder="Enter Facilities of the Institution"
                                   id="no_of_facilities" />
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

                                    <option selected disabled>Select health Information System
                                    </option>
                                    @foreach ($systems as $system)
                                        <option value="{{ $system->short_code }}"
                                            {{ old('system_name') == $system->short_code ? 'selected' : '' }}>
                                            {{ $system->system_name }}  /  {{$system->short_code}}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" data-toggle="modal" data-target="#myModal" value=""
                                        class="btn btn-info ml-3">Add New</button>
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
                                   onkeyup="check_dataset(id)" />
                            @if ($errors->has('focus_area'))
                                <span class="text-danger">{{ $errors->first('focus_area') }}</span>
                            @endif
                            <span id="span_focus_area" class="text-danger"></span>
                        </div> --}}
                        <div class="form-group col-md-3 pr-3">
                            <label>Version</label>
                            <input type="text" class="form-control" name="version"
                                   value="{{ old('version') }}" placeholder="Enter Version" />
                            @if ($errors->has('version'))
                                <span class="text-danger">{{ $errors->first('version') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-3 pr-3">
                            <label>Release Year</label>
                            <input type="text" class="form-control" name="release_year" id="datepicker"
                                   value="{{ old('release_year') }}" placeholder="Enter Release Year"
                                   onkeyup="check_number(id)" />
                            @if ($errors->has('release_year'))
                                <span class="text-danger">{{ $errors->first('release_year') }}</span>
                            @endif
                            <span id="span_release_year" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label class="form-lable col-md-12">The Primary Purpose Of the Solution</label>
                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" value="Academic(Research)"
                                           name="primary_purpose"
                                        {{ old('primary_purpose') == 'Academic(Research)' ? 'checked' : '' }}>
                                    <label class="form-check-label">Academic (Research)</label>
                                </div>
                            </div>

                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" value="Operational"
                                           name="primary_purpose"
                                        {{ old('primary_purpose') == 'Operational' ? 'checked' : '' }}>
                                    <label class="form-check-label">Operational</label>
                                </div>
                            </div>
                            @if ($errors->has('primary_purpose'))
                                <span class="text-danger">{{ $errors->first('primary_purpose') }}</span>
                            @endif
                        </div>                      
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Main Scope (e.g. NCD, MCH, Medical
                                Supplies)/Overview of digital health
                                Implementation</label>
                            <input type="text" class="form-control" name="main_scope"
                                   value="{{ old('main_scope') }}"
                                   placeholder="Enter Main Scope/Overview of digital health Implementation"
                                   id="main_scope" onkeyup="check_dataset(id)" />
                            @if ($errors->has('main_scope'))
                                <span class="text-danger">{{ $errors->first('main_scope') }}</span>
                            @endif
                            <span id="span_main_scope" class="text-danger"></span>

                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>What is the Key Health System Challenge addressed by
                                the Digital Health Intervention?</label>
                            <!--  <input
                            type="text-"
                            class="form-control"
                            name="proposal_intervention"
                            value="{{ old('proposal_intervention') }}"
                            placeholder="Enter Your Answer"
                          /> -->
                            {{-- <textarea class="form-control" maxlength="500" name="proposal_intervention" rows="5"
                                      placeholder="Details ... max length 500 characters" id="proposal_intervention" onkeyup="check_textarea(id)">{{ old('proposal_intervention') }}</textarea> --}}
                                      <select class="form-control" name="proposal_intervention" id="proposal_intervention" onchange="check_dataset(this.value)">
                                        <option selected="selected" disabled="disabled">Need or problem to be addressed</option>
                                        <option disabled="disabled" style="font-weight: bold; color: red;">Information</option>
                                        <option value="Lack of population denominator" {{ old('proposal_intervention') === 'Lack of population denominator' ? 'selected' : '' }}>Lack of population denominator</option>
                                        <option value="Delayed reporting of events" {{ old('proposal_intervention') === 'Delayed reporting of events' ? 'selected' : '' }}>Delayed reporting of events</option>
                                        <option value="Lack of quality/ reliable data" {{ old('proposal_intervention') === 'Lack of quality/ reliable data' ? 'selected' : '' }}>Lack of quality/ reliable data</option>
                                        <option value="Communication roadblocks" {{ old('proposal_intervention') === 'Communication roadblocks' ? 'selected' : '' }}>Communication roadblocks</option>
                                        <option value="Lack of access to information or data" {{ old('proposal_intervention') === 'Lack of access to information or data' ? 'selected' : '' }}>Lack of access to information or data</option>
                                        <option value="Insufficient utilization of data and information" {{ old('proposal_intervention') === 'Insufficient utilization of data and information' ? 'selected' : '' }}>Insufficient utilization of data and information</option>
                                        <option value="Lack of unique identifier" {{ old('proposal_intervention') === 'Lack of unique identifier' ? 'selected' : '' }}>Lack of unique identifier</option>
                                        <option disabled="disabled" style="font-weight: bold; color: red;">Availability</option>
                                        <option value="Insufficient supply of commodities" {{ old('proposal_intervention') === 'Insufficient supply of commodities' ? 'selected' : '' }}>Insufficient supply of commodities</option>
                                        <option value="Insufficient supply of services" {{ old('proposal_intervention') === 'Insufficient supply of services' ? 'selected' : '' }}>Insufficient supply of services</option>
                                        <option value="Insufficient supply of equipment" {{ old('proposal_intervention') === 'Insufficient supply of equipment' ? 'selected' : '' }}>Insufficient supply of equipment</option>
                                        <option value="Insufficient supply of qualified health workers" {{ old('proposal_intervention') === 'Insufficient supply of qualified health workers' ? 'selected' : '' }}>Insufficient supply of qualified health workers</option>
                                        <option disabled="disabled" style="font-weight: bold; color: red;">Quality</option>
                                        <option value="Poor patient experience" {{ old('proposal_intervention') === 'Poor patient experience' ? 'selected' : '' }}>Poor patient experience</option>
                                        <option value="Insufficient health worker competence" {{ old('proposal_intervention') === 'Insufficient health worker competence' ? 'selected' : '' }}>Insufficient health worker competence</option>
                                        <option value="Low quality health commodities" {{ old('proposal_intervention') === 'Low quality health commodities' ? 'selected' : '' }}>Low quality health commodities</option>
                                        <option value="Low health worker motivation" {{ old('proposal_intervention') === 'Low health worker motivation' ? 'selected' : '' }}>Low health worker motivation</option>
                                        <option value="Insufficient continuity of care" {{ old('proposal_intervention') === 'Insufficient continuity of care' ? 'selected' : '' }}>Insufficient continuity of care</option>
                                        <option value="Inadequate supportive supervision" {{ old('proposal_intervention') === 'Inadequate supportive supervision' ? 'selected' : '' }}>Inadequate supportive supervision</option>
                                        <option value="Poor adherence to guidelines" {{ old('proposal_intervention') === 'Poor adherence to guidelines' ? 'selected' : '' }}>Poor adherence to guidelines</option>
                                        <option disabled="disabled" style="font-weight: bold; color: red;">Acceptability</option>
                                        <option value="Lack of alignment with local norms" {{ old('proposal_intervention') === 'Lack of alignment with local norms' ? 'selected' : '' }}>Lack of alignment with local norms</option>
                                        <option value="Programs which do not address individual beliefs and practices " {{ old('proposal_intervention') === 'Programs which do not address individual beliefs and practices ' ? 'selected' : '' }}>Programs which do not address individual beliefs and practices </option>
                                        <option disabled="disabled" style="font-weight: bold; color: red;">Utilization</option>
                                        <option value="Low demand for services" {{ old('proposal_intervention') === 'Low demand for services' ? 'selected' : '' }}>Low demand for services</option>
                                        <option value="Geographic inaccessibility" {{ old('proposal_intervention') === 'Geographic inaccessibility' ? 'selected' : '' }}>Geographic inaccessibility</option>
                                        <option value="Low adherence to treatments" {{ old('proposal_intervention') === 'Low adherence to treatments' ? 'selected' : '' }}>Low adherence to treatments</option>
                                        <option value="Loss to follow up" {{ old('proposal_intervention') === 'Loss to follow up' ? 'selected' : '' }}>Loss to follow up</option>
                                        <option disabled="disabled" style="font-weight: bold; color: red;">Efficiency</option>
                                        <option value="Inadequate workflow management" {{ old('proposal_intervention') === 'Inadequate workflow management' ? 'selected' : '' }}>Inadequate workflow management</option>
                                        <option value="Lack of inappropriate referrals" {{ old('proposal_intervention') === 'Lack of inappropriate referrals' ? 'selected' : '' }}>Lack of inappropriate referrals</option>
                                        <option value="Poor planning and coordination" {{ old('proposal_intervention') === 'Poor planning and coordination' ? 'selected' : '' }}>Poor planning and coordination</option>
                                        <option value="Delayed provision of care" {{ old('proposal_intervention') === 'Delayed provision of care' ? 'selected' : '' }}>Delayed provision of care</option>
                                        <option value="Inadequate access to transportation" {{ old('proposal_intervention') === 'Inadequate access to transportation' ? 'selected' : '' }}>Inadequate access to transportation</option>
                                        <option disabled="disabled" style="font-weight: bold; color: red;">Cost</option>
                                        <option value="High cost of manual processes" {{ old('proposal_intervention') === 'High cost of manual processes' ? 'selected' : '' }}>High cost of manual processes</option>
                                        <option value="Lack of effective resource allocation" {{ old('proposal_intervention') === 'Lack of effective resource allocation' ? 'selected' : '' }}>Lack of effective resource allocation</option>
                                        <option value="Client-side expenses" {{ old('proposal_intervention') === 'Client-side expenses' ? 'selected' : '' }}>Client-side expenses</option>
                                        <option value="Lack of coordinated payer mechanism" {{ old('proposal_intervention') === 'Lack of coordinated payer mechanism' ? 'selected' : '' }}>Lack of coordinated payer mechanism</option>
                                        <option disabled="disabled" style="font-weight: bold; color: red;">Accountability</option>
                                        <option value="Insufficient patient engagement" {{ old('proposal_intervention') === 'Insufficient patient engagement' ? 'selected' : '' }}>Insufficient patient engagement</option>
                                        <option value="Unaware of service entitlement" {{ old('proposal_intervention') === 'Unaware of service entitlement' ? 'selected' : '' }}>Unaware of service entitlement</option>
                                        <option value="Absence of community feedback mechanisms" {{ old('proposal_intervention') === 'Absence of community feedback mechanisms' ? 'selected' : '' }}>Absence of community feedback mechanisms</option>
                                        <option value="Lack of transparency in commodity transactions" {{ old('proposal_intervention') === 'Lack of transparency in commodity transactions' ? 'selected' : '' }}>Lack of transparency in commodity transactions</option>
                                        <option value="Poor accountability between the levels of the health sector" {{ old('proposal_intervention') === 'Poor accountability between the levels of the health sector' ? 'selected' : '' }}>Poor accountability between the levels of the health sector</option>
                                        <option value="Inadequate understanding of beneficiary populations" {{ old('proposal_intervention') === 'Inadequate understanding of beneficiary populations' ? 'selected' : '' }}>Inadequate understanding of beneficiary populations</option>

                                    </select>
                                      @if ($errors->has('proposal_intervention'))
                                <span class="text-danger">{{ $errors->first('proposal_intervention') }}</span>
                            @endif
                            <span id="span_proposal_intervention" class="text-danger"></span>

                        </div>

                        {{-- <div class="form-group col-md-6 pr-3">
                            <label>What is the Health System Category? *</label>
                            <input type="text" class="form-control" name="system_category"
                                value="{{ old('system_category') }}"
                                placeholder=" ICT system that delivers one or more of the Digital Health Interventions.. Max length 255 characters"
                                id="system_category" onkeyup="check_dataset(id)" />
                            @if ($errors->has('system_category'))
                                <span class="text-danger">{{ $errors->first('system_category') }}</span>
                            @endif
                            <span id="span_system_category" class="text-danger"></span>

                        </div> --}}                    

                    </div>

                    <div class="form-row pl-3 pr-3">
                      <div class="form-group col-md-12 pr-3">
                            <label>What is the Digital Health Intervention?</label>
                            <input type="text" class="form-control" name="system_challenges"
                                   value="{{ old('system_challenges') }}"
                                   placeholder="Digital functionality for addressing the Health System Challenge.. Max length 255 characters"
                                   id="system_challenges" onkeyup="check_dataset(id)" />
                            @if ($errors->has('system_challenges'))
                                <span class="text-danger">{{ $errors->first('system_challenges') }}</span>
                            @endif
                            <span id="span_system_challenges" class="text-danger"></span>


                        </div>
                     </div>

                      <div class="form-row pl-3 pr-3">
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

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Proposed Solution Details
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Proposed Solution (Details)</label>
                            <!--   <input
                            type="text"
                            class="form-control"
                            name="proposed_solution"
                            value="{{ old('proposed_solution') }}"
                            placeholder="Enter Your Solution"
                          /> -->
                            <textarea class="form-control" maxlength="500" name="proposed_solution" rows="5"
                                      placeholder="Details ... max length 500 characters" id="proposed_solution" onkeyup="check_textarea(id)">{{ old('proposed_solution') }}</textarea>
                            @if ($errors->has('proposed_solution'))
                                <span class="text-danger">{{ $errors->first('proposed_solution') }}</span>
                            @endif
                            <span id="span_proposed_solution" class="text-danger"></span>
                        </div>
                    </div>


                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>If existing solutions are available for the same
                                scope, rationale of the proposed solution (Attach
                                separate sheets if needed)</label>
                            <input type="text" class="form-control" name="rationale_of_proposed_solution"
                                   value="{{ old('rationale_of_proposed_solution') }}" placeholder="Enter Your Solution"
                                   id="rationale_of_proposed_solution" onkeyup="check_dataset(id)" />

                            @if ($errors->has('rationale_of_proposed_solution'))
                                <span
                                    class="text-danger">{{ $errors->first('rationale_of_proposed_solution') }}</span>
                            @endif
                            <span id="span_rationale_of_proposed_solution" class="text-danger"></span>

                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3 mb-3">
                        <div class="custom-file col-md-6 ml-1">
                            <input type="file" class="custom-file-input"
                                   name="rationale_of_proposed_solution_file" id="rationale_of_proposed_solution_file">
                            <label class="custom-file-label" for="customFile">Choose proposed solution (.PDF or .docx
                                files only, 5MB max file size)</label>
                            <!--  <input type="file" value="{{ old('rationale_of_proposed_solution_file') }}" name="rationale_of_proposed_solution_file" class="form-control"/> -->
                        </div>
                        <div style="padding-left: 10px"><label id="clear_proposed_solution_file" class="btn btn-danger">Clear</label></div>
                        @if ($errors->has('rationale_of_proposed_solution_file'))
                            <span
                                class="text-danger">{{ $errors->first('rationale_of_proposed_solution_file') }}</span>
                        @endif
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>What other systems do you intended to interoperate with??</label>
                            <input type="text" class="form-control" name="other_systems"
                                   placeholder="Enter Your Answer" value="{{ old('other_systems') }}"
                                   id="other_systems" onkeyup="check_dataset(id)" />
                            @if ($errors->has('other_systems'))
                                <span class="text-danger">{{ $errors->first('other_systems') }}</span>
                            @endif
                            <span id="span_other_systems" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Timeline of the Project</u></label>
                        <div class="form-group col-md-3 pr-3">
                            <label>Start Date</label>
                            <input type="text" class="form-control dates" name="project_start_date"
                                   value="{{ old('project_start_date') }}" placeholder="YYYY-MM-DD" />
                            @if ($errors->has('project_start_date'))
                                <span class="text-danger">{{ $errors->first('project_start_date') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Current Stage (Please select)</label>
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" value="Opportunity and Ideation"
                                       name="current_stage"
                                    {{ old('current_stage') == 'Opportunity and Ideation' ? 'checked' : '' }}>
                                <label class="form-check-label">1. Opportunity and Ideation</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"
                                       value="Preparation and Completion"
                                    {{ old('current_stage') == 'Preparation and Completion' ? 'checked' : '' }}>
                                <label class="form-check-label">2. Preparation and Completion</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"
                                       value="Analysis and Design"
                                    {{ old('current_stage') == 'Analysis and Design' ? 'checked' : '' }}>
                                <label class="form-check-label">3. Analysis and Design</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"
                                       value="Implementation Planning"
                                    {{ old('current_stage') == 'Implementation Planning' ? 'checked' : '' }}>
                                <label class="form-check-label">4. Implementation Planning</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"
                                       value="Developing or Adopting Solution"
                                    {{ old('current_stage') == 'Developing or Adopting Solution' ? 'checked' : '' }}>
                                <label class="form-check-label">5. Developing or Adopting Solution</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"
                                       value="Piloting and Evidence Generation"
                                    {{ old('current_stage') == 'Piloting and Evidence Generation' ? 'checked' : '' }}>
                                <label class="form-check-label">6. Piloting and Evidence Generation</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"
                                       value="Package and Advocacy"
                                    {{ old('current_stage') == 'Package and Advocacy' ? 'checked' : '' }}>
                                <label class="form-check-label">7. Package and Advocacy</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Deploying"
                                    {{ old('current_stage') == 'Deploying' ? 'checked' : '' }}>
                                <label class="form-check-label">8. Deploying</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Scaling Up"
                                    {{ old('current_stage') == 'Scaling Up' ? 'checked' : '' }}>
                                <label class="form-check-label">9. Scaling Up</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"
                                       value="Handover or Complete"
                                    {{ old('current_stage') == 'Handover or Complete' ? 'checked' : '' }}>
                                <label class="form-check-label">10. Handover or Complete</label>
                            </div>
                        </div>
                        @if ($errors->has('current_stage'))
                            <span class="text-danger">{{ $errors->first('current_stage') }}</span>
                        @endif
                    </div>



                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Standards</u></label>
                        <div class="form-group col-md-12 pr-3">
                            <label> Data Standards?</label>
                            <input type="text" class="form-control" name="data_standards"
                                   value="{{ old('data_standards') }}" placeholder="Enter Your Answer"
                                   id="data_standards" onkeyup="check_dataset(id)" />
                            @if ($errors->has('data_standards'))
                                <span class="text-danger">{{ $errors->first('data_standards') }}</span>
                            @endif
                            <span id="span_data_standards" class="text-danger"></span>
                        </div>
                    </div>
{{-- newly added --}}
                    {{-- <div class="form-group col-md-12 pr-3">
                      <div class="form-group col-md-12 pr-3">
                            <label>Technical and the interoperability standards </label>
                            <input type="text" class="form-control" name="data_standards"
                                   value="{{ old('data_standards') }}" placeholder="Enter Your Answer"
                                   id="data_standards" onkeyup="check_dataset(id)" />
                            @if ($errors->has('data_standards'))
                           <span class="text-danger">{{ $errors->first('data_standards') }}</span>
                       @endif
                       <span id="span_data_standards" class="text-danger"></span>

                        </div>
                        <div class="form-group col-md-6 pr-3">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="techAndinteratibility_file"
                                     id="techAndinteratibility_filesoftware_architecture">
                                <label class="custom-file-label" for="customFile">Attach standards documents here (.PDF or .docx files only, 5MB max file size)</label>
                            </div>
                            <div style="padding-top: 10px"><label id="clear_techAndinteratibility_file" class="btn btn-danger">Clear</label></div>

                            @if ($errors->has('techAndinteratibility_file'))
                                <span class="text-danger">{{ $errors->first('techAndinteratibility_file') }}</span>
                            @endif
                        </div>
                    </div> --}}

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Security Standards?</label>
                            <input type="text" class="form-control" name="security_standards"
                                   value="{{ old('security_standards') }}" placeholder="Enter Your Answer"
                                   id="security_standards" onkeyup="check_dataset(id)" />
                            @if ($errors->has('security_standards'))
                                <span class="text-danger">{{ $errors->first('security_standards') }}</span>
                            @endif
                            <span id="span_security_standards" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label>System Security Certificates: (Please attach the document)</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="security_certificates_file"
                                       id="security_certificates_file">
                                <label class="custom-file-label" for="customFile">Choose Security Certificates (.PDF
                                    or .docx files only, 5MB max file size)</label>
                            </div>
                            <div style="padding-top: 10px"><label id="clear_security_certificates_file" class="btn btn-danger">Clear</label></div>
                            @if ($errors->has('security_certificates_file'))
                                <span class="text-danger">{{ $errors->first('security_certificates_file') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Proposed Implementation
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Places (Category) of Proposed Implementation</label>
                            <input type="text" class="form-control" value="{{ old('implementation_place') }}"
                                   name="implementation_place" placeholder="Enter Places (category) of Implementation"
                                   id="implementation_place" onkeyup="check_dataset(id)" />
                            @if ($errors->has('implementation_place'))
                                <span class="text-danger">{{ $errors->first('implementation_place') }}</span>
                            @endif
                            <span id="span_implementation_place" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Details of piloting
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6 pr-3">
                            <label>Institutions where the system is piloted</label>
                            <input type="text" class="form-control" name="piloted_institution"
                                   value="{{ old('piloted_institution') }}" placeholder="Enter Institutions"
                                   id="piloted_institution" onkeyup="check_dataset(id)" />
                            @if ($errors->has('piloted_institution'))
                                <span class="text-danger">{{ $errors->first('piloted_institution') }}</span>
                            @endif
                            <span id="span_piloted_institution" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Duration</label>
                            <input type="text" class="form-control" name="piloting_duration"
                                   value="{{ old('piloting_duration') }}" placeholder="Enter Principal Duration"
                                   id="piloting_duration" onkeyup="check_dataset(id)" />
                            @if ($errors->has('piloting_duration'))
                                <span class="text-danger">{{ $errors->first('piloting_duration') }}</span>
                            @endif
                            <span id="span_piloting_duration" class="text-danger"></span>

                        </div>

                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Ownership Details
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-5">
                            <label>Ownership [Person(s) / Organisation(s)]</label>
                            <input type="text" class="form-control" name="ownership"
                                   value="{{ old('ownership') }}" id="ownership"
                                   placeholder="Enter Ownership [Person(s) / Organisation(s)]"
                                   onkeyup="check_dataset(id)" />
                            @if ($errors->has('ownership'))
                                <span class="text-danger">{{ $errors->first('ownership') }}</span>
                            @endif
                            <span id="span_ownership" class="text-danger"></span>
                        </div>
                    </div>


                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Owners Category</label>
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Local government"
                                       name="owners_category_01"
                                    {{ !empty(old('owners_category_01')) ? 'checked' : '' }} />
                                <label class="form-check-label">Local government</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="NGO"
                                       name="owners_category_02"
                                    {{ !empty(old('owners_category_02')) ? 'checked' : '' }} />
                                <label class="form-check-label">NGO</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                       value="Provincial Department of Health Services" name="owners_category_03"
                                    {{ !empty(old('owners_category_03')) ? 'checked' : '' }} />
                                <label class="form-check-label">Provincial Department of Health Services</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Private Organisation"
                                       name="owners_category_04"
                                    {{ !empty(old('owners_category_04')) ? 'checked' : '' }} />
                                <label class="form-check-label">Private Organisation</label>
                            </div>
                        </div>
                    </div>


                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"  name="owners_category_other_check" id="owners_category_other_check"  {{ !empty(old('owners_category_05')) ? 'checked' : '' }}/>
                                <label class="form-check-label"
                                >Others</label
                                >
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3" id="ownersCategoryOther" style="display: none">
                        <div class="form-group col-md-5 pr-3">
                            <p>Other (Please Specify)</p>
                            <input type="text" class="form-control" name="owners_category_05"
                                   value="{{ old('owners_category_05') }}" placeholder="Enter Other Owner Category"
                                   id="owners_category_05" onkeyup="check_string(id)" />
                            @if ($errors->has('owners_category_05'))
                                <span class="text-danger">{{ $errors->first('owners_category_05') }}</span>
                            @endif
                            <span id="span_owners_category_05" class="text-danger"></span>
                        </div>

                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Copyright Details
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3 mb-3">
                        <label class="form-lable col-md-12">Licensing Type *</label>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="no" class="licensing_type" name="licensing_type"
                                       value="No Licensing"
                                    {{ old('licensing_type') == 'No Licensing' ? 'checked' : '' }}>
                                <label class="form-check-label">No Licensing</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" class="licensing_type" name="licensing_type"
                                       value="Commercial" {{ old('licensing_type') == 'Commercial' ? 'checked' : '' }}>
                                <label class="form-check-label">Commercial</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" class="licensing_type" name="licensing_type" value="Freemium"
                                    {{ old('licensing_type') == 'Freemium' ? 'checked' : '' }}>
                                <label class="form-check-label">Freemium</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" class="licensing_type" name="licensing_type"
                                       value="Public Domain"
                                    {{ old('licensing_type') == 'Public Domain' ? 'checked' : '' }}>
                                <label class="form-check-label">Public Domain</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" class="licensing_type" name="licensing_type"
                                       value="Non-protective Free and Open Source Software"
                                    {{ old('licensing_type') == 'Non-protective Free and Open Source Software' ? 'checked' : '' }}>
                                <label class="form-check-label">Non-protective Free and Open Source Software</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" class="licensing_type" name="licensing_type"
                                       value="protective Free and Open Source Software"
                                    {{ old('licensing_type') == 'protective Free and Open Source Software' ? 'checked' : '' }}>
                                <label class="form-check-label">Protective Free and Open Source Software</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" class="licensing_type" name="licensing_type"
                                       value="Owned by an entity of GoSL"
                                    {{ old('licensing_type') == 'Owned by an entity of GoSL' ? 'checked' : '' }}>
                                <label class="form-check-label">Owned by an entity of GoSL</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        @if ($errors->has('licensing_type'))
                            <span class="text-danger">{{ $errors->first('licensing_type') }}</span>
                        @endif
                    </div>

                    <div id="hide_licencing_type_file" class="form-row pl-3 pr-3 mb-3">
                        <label class="form-lable col-md-12">Please attach the licensing
                            document</label>
                        <div class="custom-file col-md-6 ml-1">

                            <input type="file" class="custom-file-input" name="licensing_type_file"
                                   id="licensing_type_file">
                            <label class="custom-file-label" for="customFile" id="licensing_type_file_label">Choose
                                Licensing Type (.PDF or .docx files only, 5MB max file size)</label>
                        </div>
                        <div style="padding-left: 10px"><label id="clear_licensing_type_file" class="btn btn-danger">Clear</label></div>
                        @if ($errors->has('licensing_type_file'))
                            <span class="text-danger">{{ $errors->first('licensing_type_file') }}</span>
                        @endif
                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; User Category
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Front User Category of the Proposing System</label>
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="user_category_01"
                                       value="Medical Administrators"
                                    {{ !empty(old('user_category_01')) ? 'checked' : '' }} />
                                <label class="form-check-label">Medical Administrators</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="user_category_02"
                                       value="Clinicians" {{ !empty(old('user_category_02')) ? 'checked' : '' }} />
                                <label class="form-check-label">Clinicians</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="user_category_03"
                                       value="Nurses" {{ !empty(old('user_category_03')) ? 'checked' : '' }} />
                                <label class="form-check-label">Nurses</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="user_category_04"
                                       value="Paramedical professions supplementary to medicine"
                                    {{ !empty(old('user_category_04')) ? 'checked' : '' }} />
                                <label class="form-check-label">Paramedical professions supplementary to
                                    medicine</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"  name="user_category_other_check" id="user_category_other_check"  {{ !empty(old('user_category_05')) ? 'checked' : '' }}/>
                                <label class="form-check-label"
                                >Others</label
                                >
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3" id="userCategoryOther" style="display: none">
                        <div class="form-group col-md-5 pr-3">
                            <p>Other (Please Specify)</p>
                            <input type="text" class="form-control" name="user_category_05"
                                   value="{{ old('user_category_05') }}" placeholder="Enter Other Front User Category"
                                   id="user_category_05" onkeyup="check_string(id)" />
                            @if ($errors->has('user_category_05'))
                                <span class="text-danger">{{ $errors->first('user_category_05') }}</span>
                            @endif
                            <span id="span_user_category_05" class="text-danger"></span>

                        </div>
                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Deliverables
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Deliverables (Can select more than one)</label>
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_01"
                                       value="Executable software"
                                    {{ !empty(old('deliverables_01')) ? 'checked' : '' }} />
                                <label class="form-check-label">Executable software</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_02"
                                       value="Licences" {{ !empty(old('deliverables_02')) ? 'checked' : '' }} />
                                <label class="form-check-label">Licences</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_03"
                                       value="User Manual (for front end uses)"
                                    {{ !empty(old('deliverables_03')) ? 'checked' : '' }} />
                                <label class="form-check-label">User Manual (for front end uses)</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_04"
                                       value="Development Guide"
                                    {{ !empty(old('deliverables_04')) ? 'checked' : '' }} />
                                <label class="form-check-label">Development Guide</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_05"
                                       value="Technical Manual" {{ !empty(old('deliverables_05')) ? 'checked' : '' }} />
                                <label class="form-check-label">Technical Manual</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_06"
                                       value="Sustainability Plan"
                                    {{ !empty(old('de6liverables_06')) ? 'checked' : '' }} />
                                <label class="form-check-label">Sustainability Plan</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_07"
                                       value="Source Code" {{ !empty(old('deliverables_07')) ? 'checked' : '' }} />
                                <label class="form-check-label">Source Code</label>
                            </div>
                        </div>
                    </div>


                    {{-- <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label>Please provide a link to code documentation
                                (optional)</label>
                            <input type="text" class="form-control" value="" />
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Please provide a link to a demo of the solution
                                (Optional)</label>
                            <input type="text" class="form-control" value="" />
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label>Please provide a link to the solution wiki page
                                (Optional)</label>
                            <input type="text" class="form-control" value="" />
                        </div>
                    </div> --}}


                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label>Please provide a link to code documentation
                                (optional)</label>
                            <input type="text" class="form-control" name="code_link"
                                   value="{{ old('code_link') }}"
                                   placeholder="Enter Link to Code Documentation.. e.g. https://example.lk/"
                                   id="code_link" onkeyup="check_url(id)" />
                            @if ($errors->has('code_link'))
                                <span class="text-danger">{{ $errors->first('code_link') }}</span>
                            @endif
                            <span id="span_code_link" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Please provide a link to a demo of the solution
                                (Optional)</label>
                            <input type="text" class="form-control" name="demo_link"
                                   value="{{ old('demo_link') }}"
                                   placeholder="Enter link to a demo of the solution.. e.g. https://example.lk/"
                                   id="demo_link" onkeyup="check_url(id)" />
                            @if ($errors->has('demo_link'))
                                <span class="text-danger">{{ $errors->first('demo_link') }}</span>
                            @endif
                            <span id="span_demo_link" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label>Please provide a link to the solution wiki page
                                (Optional)</label>
                            <input type="text" class="form-control" name="wiki_link"
                                   value="{{ old('wiki_link') }}"
                                   placeholder="Enter link to the solution wiki page.. e.g. https://example.lk/"
                                   id="wiki_link" onkeyup="check_url(id)" />
                            @if ($errors->has('wiki_link'))
                                <span class="text-danger">{{ $errors->first('wiki_link') }}</span>
                            @endif
                            <span id="span_wiki_link" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Technical Details
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Nature of the Development</label>
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature"
                                       value="Bespoke" {{ old('development_nature') == 'Bespoke' ? 'checked' : '' }}>
                                <label class="form-check-label">Bespoke</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature"
                                       value="Off_the_shelf"
                                    {{ old('development_nature') == 'Off_the_shelf' ? 'checked' : '' }}>
                                <label class="form-check-label">Off the shelf</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature"
                                       value="Customised"
                                    {{ old('development_nature') == 'Customised' ? 'checked' : '' }}>
                                <label class="form-check-label">Customised</label>
                            </div>
                        </div>
                        @if ($errors->has('development_nature'))
                            <span class="text-danger">{{ $errors->first('development_nature') }}</span>
                        @endif
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Nature of the Software</label>
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature"
                                       value="Stand-alone"
                                    {{ old('software_nature') == 'Stand-alone' ? 'checked' : '' }}>
                                <label class="form-check-label">Stand-alone</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Web-based"
                                    {{ old('software_nature') == 'Web-based' ? 'checked' : '' }}>
                                <label class="form-check-label">Web-based</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature"
                                       value="Predominantly Mobile-based"
                                    {{ old('software_nature') == 'Predominantly Mobile-based' ? 'checked' : '' }}>
                                <label class="form-check-label">Predominantly Mobile-based</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Mixed"
                                    {{ old('software_nature') == 'Mixed' ? 'checked' : '' }}>
                                <label class="form-check-label">Mixed</label>
                            </div>
                        </div>
                        @if ($errors->has('software_nature'))
                            <span class="text-danger">{{ $errors->first('software_nature') }}</span>
                        @endif
                    </div>


                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label>Software Architecture: (Please attach the document)</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="software_architecture_file"
                                       id="software_architecture">
                                <label class="custom-file-label" for="customFile">Choose Software Architecture (.PDF
                                    or .docx files only, 5MB max file size)</label>
                            </div>
                            <div style="padding-top: 10px"><label id="clear_software_architecture_file" class="btn btn-danger">Clear</label></div>

                            @if ($errors->has('software_architecture_file'))
                                <span class="text-danger">{{ $errors->first('software_architecture_file') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Database structure: (Please attach the document)</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="database_structure_file"
                                       id="database_structure">
                                <label class="custom-file-label" for="customFile">Choose Database Structure (.PDF or
                                    .docx files only, 5MB max file size)</label>
                            </div>
                            <div style="padding-top: 10px"><label id="clear_database_structure_file" class="btn btn-danger">Clear</label></div>
                            @if ($errors->has('database_structure_file'))
                                <span class="text-danger">{{ $errors->first('database_structure_file') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Funding Details
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Funding Source (Can select more than one)</label>
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_01"
                                       value="GoSL" {{ !empty(old('funding_source_01')) ? 'checked' : '' }} />
                                <label class="form-check-label">GoSL</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_02"
                                       value="UN body" {{ !empty(old('funding_source_02')) ? 'checked' : '' }} />
                                <label class="form-check-label">UN body</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_03"
                                       value="Private institute"
                                    {{ !empty(old('funding_source_03')) ? 'checked' : '' }} />
                                <label class="form-check-label">Private institute</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_04"
                                       value="Other" {{ !empty(old('funding_source_04')) ? 'checked' : '' }} />
                                <label class="form-check-label">Other</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6 pr-3">
                            <label>Approximate Cost Of Development in LKR</label>
                            <input type="text" class="form-control" value="{{ old('development_cost') }}"
                                   name="development_cost" id="development_cost" pattern="[0-9.,]+" data-type="number"
                                   placeholder="Enter Approximate cost of development in LKR" />
                            @if ($errors->has('development_cost'))
                                <span class="text-danger">{{ $errors->first('development_cost') }}</span>
                            @endif
                            <span id="span_development_cost" class="text-danger"></span>

                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Conflicts Of Interests</label>
                            <input type="text" class="form-control" value="{{ old('conflicts') }}" name="conflicts"
                                    placeholder="Enter Conflicts of interests" />
                            @if ($errors->has('conflicts'))
                                <span class="text-danger">{{ $errors->first('conflicts') }}</span>
                            @endif
                        </div>

                    </div>
 {{-- newly added --}}
                    {{-- <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Project Team
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Principal contact (Mandatory)</u></label>
                        <div class="form-group col-md-6 pr-3">
                            <label>Contact Number</label>
                            <input type="tel" class="form-control" pattern="[0-9]{10}" name="principal_contact"
                                   value="{{ old('principal_contact') }}" placeholder="0771234567 (10 Digits Only)"
                                   maxlength="10" />
                            @if ($errors->has('principal_contact'))
                                <span class="text-danger">{{ $errors->first('principal_contact') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="principal_email"
                                   value="{{ old('principal_email') }}" placeholder="Enter Principal Email"
                                   id="principal_email" onkeyup="check_email(id)" />
                            @if ($errors->has('principal_email'))
                                <span class="text-danger">{{ $errors->first('principal_email') }}</span>
                            @endif
                            <span id="span_principal_email" class="text-danger"></span>

                        </div>
                    </div> --}}


                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Details of the Developers
                        </h2>
                    </div>
                    <!--************ START OF NEW FORM ELEMENTS **************** -->

                    <div class="form-row pl-3 pr-3 mb-3">
                        <label class="form-lable col-md-12">Name</label>
                        <div class="input-group col-md-12 pr-3">
                            <input type="text" class="form-control" name="developer_name"
                                   value="{{ old('developer_name') }}" placeholder="Enter Developer Name"
                                   id="developer_name" onkeyup="check_string(id)" />
                        </div>
                        @if ($errors->has('developer_name'))
                            <span class="text-danger">{{ $errors->first('developer_name') }}</span>
                        @endif
                        <span id="span_developer_name" class="text-danger"></span>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label>Contact Number</label>
                            <input type="tel" pattern="[0-9]{10}" class="form-control" name="developer_contact"
                                   value="{{ old('developer_contact') }}" placeholder="0771234567 (10 Digits Only)"
                                   maxlength="10" />
                            @if ($errors->has('developer_contact'))
                                <span class="text-danger">{{ $errors->first('developer_contact') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Contact Email</label>
                            <input type="email" class="form-control" name="developer_email"
                                   value="{{ old('developer_email') }}" placeholder="Enter Developer Email"
                                   id="developer_email" onkeyup="check_email(id)" />
                            @if ($errors->has('developer_email'))
                                <span class="text-danger">{{ $errors->first('developer_email') }}</span>
                            @endif
                            <span id="span_developer_email" class="text-danger"></span>
                        </div>
                    </div>



                    <!-- Need to Add Other Team Members -->

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Other Team Members</u></label>

                        <div class="card col-md-8 pl-3 pr-3 mt-2 mb-2">
                            <div class="card-header" style="">
                                <div class="form-row pl-3 pr-3 mt-3">
                                    <div class="form-group col-md-5 pr-3 text-center">
                                        <input type="text" class="form-control" id="developer" name="developer"
                                               placeholder="Enter Developer Name" />
                                        <span class="text-danger" id="develper_msg"></span>
                                    </div>

                                    <div class="form-group col-md-5 pr-3 text-center">
                                        <input type="email" class="form-control" id="email" name="email"
                                               placeholder="Enter Developer Email" />
                                        <span class="text-danger" id="email_msg"></span>
                                    </div>

                                    <div class="form-group col-md-2 pr-3">
                                        <input type="button" id="add" class="btn btn-primary"
                                               value="Add Developer" />

                                    </div>
                                </div>
                            </div>

                            <div class="card-header " id="cardBody">
                                <div class="table-responsive">

                                    <table id="developer_tbl" class="rounded table test container table-bordered"
                                           style="width: 100%;">
                                        <thead class="bg-primary">
                                        <tr>
                                            <th>Select</th>
                                            <th>Developer Name</th>
                                            <th>Developer Email</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        {{--                                        @foreach ($form_two_developer as $dev) --}}
                                        {{--                                            <tr> --}}
                                        {{--                                                <td><input type='checkbox' id='devChecked' name='select'></td> --}}
                                        {{--                                                <td>{{ $dev->member_name }}</td> --}}
                                        {{--                                                <td>{{ $dev->member_email }}</td> --}}
                                        {{--                                            </tr> --}}
                                        {{--                                        @endforeach --}}
                                        </tbody>
                                    </table>
                                </div>

                                <div class="form-row pl-2 pr-3 mt-3">
                                    <input type="button" id="delete" class="btn btn-danger"
                                           value="Remove Developer From Team" />
                                </div>

                            </div>

                        </div>
                    </div>


                    {{--                    @if ($userCategories['UserCate']['user_category_05']) --}}

                    {{--                        <div class="form-row pl-3 pr-3"> --}}
                    {{--                            <div class="form-group col-md-5 pr-3"> --}}
                    {{--                                <label --}}
                    {{--                                >Other (Please Specify)</label --}}
                    {{--                                > --}}
                    {{--                                <input --}}
                    {{--                                    type="text" --}}
                    {{--                                    class="form-control" --}}
                    {{--                                    name="user_category_05" --}}
                    {{--                                    value="{{ $userCategories["UserCate"]['user_category_05'] }}" --}}
                    {{--                                    readonly --}}
                    {{--                                /> --}}
                    {{--                            </div> --}}
                    {{--                        </div> --}}
                    {{--                    @endif --}}

                    {{-- <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Deliverables (Can select more than one)</label>
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_01"
                                    value="Executable software" />
                                <label class="form-check-label">Executable software</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_02"
                                    value="Licences" />
                                <label class="form-check-label">Licences</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_03"
                                    value="User Manual (for front end uses)" />
                                <label class="form-check-label">User Manual (for front end uses)</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_04"
                                    value="Development Guide" />
                                <label class="form-check-label">Development Guide</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_05"
                                    value="Technical Manual" />
                                <label class="form-check-label">Technical Manual</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_06"
                                    value="Sustainability Plan" />
                                <label class="form-check-label">Sustainability Plan</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="deliverables_07"
                                    value="Source Code" />
                                <label class="form-check-label">Source Code</label>
                            </div>
                        </div>
                    </div> --}}


                    {{-- <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Technical Details</u></label>
                        <label class="form-lable col-md-12">Nature of the development</label>
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" value="Bespoke">
                                <label class="form-check-label">Bespoke</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" value="Off_the_shelf">
                                <label class="form-check-label">Off the shelf</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" value="Customised">
                                <label class="form-check-label">Customised</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12">Nature of the software</label>
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" value="Stand-alone">
                                <label class="form-check-label">Stand-alone</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" value="Web-based">
                                <label class="form-check-label">Web-based</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" value="Predominantly Mobile-based">
                                <label class="form-check-label">Predominantly Mobile-based</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" value="Mixed">
                                <label class="form-check-label">Mixed</label>
                            </div>
                        </div>
                    </div> --}}




                    {{-- <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Funding details</u></label>
                        <label class="form-lable col-md-12">Funding source (Can select more than one)</label>
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_01"
                                    valu="GoSL" />
                                <label class="form-check-label">GoSL</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_02"
                                    value="UN body" />
                                <label class="form-check-label">UN body</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_03"
                                    value="Private institute" />
                                <label class="form-check-label">Private institute</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_04"
                                    value="Other" />
                                <label class="form-check-label">Other</label>
                            </div>
                        </div>
                    </div> --}}


                    {{-- <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Digital Signature of the Applicant(s) *</label>
                            <!-- Need To Add Digital Signature -->
                            <div class="form-group col-md-5 pr-3">
                                <div id="sig"></div>
                                <br>
                                <button id="clear" class="btn btn-danger">Clear Signature</button>

                                <textarea id="signature" name="signed" style="display: none"></textarea>
                                <!--   <img
                            src="" style="border: 3px solid #737575"; class="img-fluid " onContextMenu="return false;"  alt="Responsive image"/> -->
                            </div>
                        </div>
                    </div>
                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            @if ($errors->has('signed'))
                                <span class="text-danger">{{ $errors->first('signed') }}</span>
                            @endif

                        </div>
                    </div> --}}

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Signatures of the Applicant/ Applicants

                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <ul class="list-group">
                                <li class="list-group-item">
                                    I/we/The company hereby attest that all details
                                    provided above are true to my/our/company’s
                                    knowledge.<br /><br />
                                    I understand that the Ministry of Health reserves
                                    the right, in its sole discretion, to decide on
                                    applications for enlisting and/ or verification of
                                    electronic health information systems and the
                                    Ministry of Health shall not be liable for any
                                    loss whatsoever to me/us/the company by reason of
                                    any such decision made.<br /><br />
                                    Similarly, if my/our/company’s conduct violates
                                    any policies, regulations or procedures of the
                                    Ministry of Health, I/we/the company understand
                                    that enlisting status and/ or the verification
                                    status of the concerned health information system
                                    may be withdrawn, at the sole discretion of the
                                    Ministry.
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <input type="radio" id="user_agree" value="agree" name="user_agree">
                            <label>This application is filled by  {{ session('fname') }} {{ session('lname') }} ( {{ session('user_category') }} ) of {{ session('institute') }} *</label>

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
                            <input type="text" class="form-control" value="{{ session('fname'). ' '. session('lname') }}"
                                   name="applicant_name" id="applicant_name" onkeyup="check_string(id)"
                                   placeholder="Enter name of the applicant" readonly/>
                            @if ($errors->has('applicant_name'))
                                <span class="text-danger">{{ $errors->first('applicant_name') }}</span>
                            @endif
                            <span id="span_applicant_name" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Contact Number *</label>
                            <input type="tel" pattern="[0-9]{10}" class="form-control"
                                   value="{{ session('mobile') }}" name="applicant_contact"
                                   placeholder="0771234567 (10 Digits Only)" maxlength="10" readonly/>
                            @if ($errors->has('applicant_contact'))
                                <span class="text-danger">{{ $errors->first('applicant_contact') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label>Contact email *</label>
                            <input type="email" class="form-control" value="{{ session('email') }}"
                                   name="applicant_email" id="applicant_email" onkeyup="check_email(id)"
                                   placeholder="Enter Contact Email" readonly/>
                            @if ($errors->has('applicant_email'))
                                <span class="text-danger">{{ $errors->first('applicant_email') }}</span>
                            @endif
                            <span id="span_applicant_email" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label>Designation *</label>
                            <input type="text" class="form-control" value="{{ session('designation') }}"
                                   name="applicant_designation" id="applicant_designation" onkeyup="check_string(id)"
                                   placeholder="Enter designation" readonly/>
                            @if ($errors->has('applicant_designation'))
                                <span class="text-danger">{{ $errors->first('applicant_designation') }}</span>
                            @endif
                            <span id="span_applicant_designation" class="text-danger"></span>
                        </div>
                    </div>


                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Details of the Head of the institution</u></label>
                     <!--    <div class="form-group col-md-6 pr-3">
                            <label>Name of Head of the institution *</label>
                            <input type="text" class="form-control" name="nameof_head" placeholder="Enter Name of Head of the institution:"
                                {{-- value="{{ session('fname').' '. session('lname') }}" placeholder="Enter Applicant Name" --}}
                                id="nameof_head" onkeyup="check_string(id)" maxlength="255"/>
                            @if ($errors->has('nameof_head'))
                                <span class="text-danger">{{ $errors->first('nameof_head') }}</span>
                            @endif
                            <span id="span_nameof_head" class="text-danger"></span>
                        </div> -->

                        <div class="form-group col-md-6 pr-3">
                            <label>Email of the Head of Institution: *</label>
                            <input type="email" class="form-control" value="{{ old('email_of_head') }}"
                                   name="email_of_head" id="email_of_head" onkeyup="check_email(id)"
                                   placeholder="Enter email of the head of institution" />
                            @if ($errors->has('email_of_head'))
                                <span class="text-danger">{{ $errors->first('email_of_head') }}</span>
                            @endif
                            <span id="span_email_of_head" class="text-danger"></span>

                        </div>

                      <!--   <div class="form-group col-md-6 pr-3">
                            <label>Designation *</label>
                            <input type="text" class="form-control" name="designation_of_head"
                                {{-- id="applicant_designation" value="{{ session('designation') }}" --}}
                                placeholder="Enter Designation" onkeyup="check_string(id)" maxlength="255" />
                            @if ($errors->has('designation_of_head'))
                                <span class="text-danger">{{ $errors->first('designation_of_head') }}</span>
                            @endif
                            <span id="span_designation_of_head" class="text-danger"></span>
                        </div> -->

                        <div class="form-group col-md-6 pr-3">
                            <label>Date *</label>
                            <input type="text" class="form-control dates" value="{{ old('date',date('Y-m-d')) }}"
                                   name="date" placeholder="YYYY-MM-DD" />
                            @if ($errors->has('date'))
                                <span class="text-danger">{{ $errors->first('date') }}</span>
                            @endif
                        </div>
                    </div>

                    <input hidden name="developer" id="developoers" value="{{ old('developer') }}">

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
        $("input[name=licensing_type]").change(function() {

            if ($("#no").is(':checked')) {
                $('#hide_licencing_type_file').hide();
               // $("#licensing_type_file").hide();
               // $("#licensing_type_file_label").hide();
            } else {
                $('#hide_licencing_type_file').show();
              //  $("#licensing_type_file").show();
               // $("#licensing_type_file_label").show();
            }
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

        $('#hide-add-new-system').click(function() {
            $('#myModal').modal('hide');
        });


        $('#clear_proposed_solution_file').click(function (){
            $('#rationale_of_proposed_solution_file').val('');

            $('#rationale_of_proposed_solution_file').next('.custom-file-label').html('Choose Proposed Solution (.PDF or .docx files only, 5MB max file size)' );
        });

        $('#clear_licensing_type_file').click(function (){
            $('#licensing_type_file').val('');

            $('#licensing_type_file').next('.custom-file-label').html('Choose Licensing Type (.PDF or .docx files only, 5MB max file size)' );

        });

        $('#clear_software_architecture_file').click(function (){
            $('#software_architecture').val('');

            $('#software_architecture').next('.custom-file-label').html('Choose Software Architecture (.PDF or .docx files only, 5MB max file size)' );

        });

        $('#clear_database_structure_file').click(function (){
            $('#database_structure').val('');

            $('#database_structure').next('.custom-file-label').html('Choose Database Structure (.PDF or .docx files only, 5MB max file size)' );

        });

        $('#clear_techAndinteratibility_file').click(function (){
            $('#techAndinteratibility_filesoftware_architecture').val('');

            $('#techAndinteratibility_filesoftware_architecture').next('.custom-file-label').html('Choose Technical and the interoperability standards (.PDF or .docx files only, 5MB max file size)' );

        });

        $('#clear_security_certificates_file').click(function (){
            $('#security_certificates_file').val('');

            $('#security_certificates_file').next('.custom-file-label').html('Choose Security Certificates (.PDF or .docx files only, 5MB max file size)' );

        });

    });


    $(document).ready(function() {

        $("#add").click(function() {
            var name = $("#developer").val();
            var email = $("#email").val();
            var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
            if (!(name === "" || email === "")) {

                if (email.match(mailformat)) {
                    $("#cardBody").show();
                    var ligne =
                        "<tr><td><input type='checkbox' id='devChecked' name='select'></td><td>" +
                        name + "</td><td>" + email + "</td></tr>";
                    $("table.test").append(ligne);
                    $("#developer").val('');
                    $("#email").val('');
                    $("#develper_msg").text('');
                    $("#email_msg").text('');
                } else {
                    $("#email_msg").text('Please Enter Valid Email');
                }

            } else if (!name && !email) {
                $("#develper_msg").text('Please Enter Developer Name');
                $("#email_msg").text('Please Enter Developer Email');
            } else if (!email) {
                $("#email_msg").text('Please Enter Developer Email');
            }

            load_table();
        });

        $("#delete").click(function() {
            $("#developer_tbl").find('input[name="select"]').each(function() {
                if ($(this).is(":checked")) {
                    $(this).parents("#developer_tbl tr").remove();
                }
            });
            load_table();
        });

        // var sig = $('#sig').signature({
        //     syncField: '#signature',
        //     syncFormat: 'PNG'
        // });
        // $('#clear').click(function(e) {
        //     e.preventDefault();
        //     sig.signature('clear');
        //     $("#signature").val('');
        // });

    });

    function load_table() {
        var data = [];
        var i = 0;

        $('#developer_tbl tbody tr').each(function(index, tr) {
            var tds = $(tr).find('td');
            if (tds.length > 1) {
                data[i++] = {
                    member_name: tds[1].textContent,
                    member_email: tds[2].textContent
                }
            }
        });
        console.log(data);
        const myJSON = JSON.stringify(data);
        $('#developoers').val(myJSON);

    };

    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('#Institute_id').on('change', function() {

            var institutionId = $(this).val();
            var systemName = $('#system_name').val();

            $.ajax({
                url: '/check_institution_form_two',
                type: 'GET',
                data: {institutionId: institutionId, systemName: systemName},
                success: function(response) {
                    if (response.exists) {
                        $('#is_institution_exist').prop('hidden', true);
                    }else {
                        $('#is_institution_exist').prop('hidden', false);
                        $('#system_name').val('');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    // alert('Error checking Institution ID.'+ errorThrown);
                }
            });

            // var institutionId = $(this).val();
            // if(institutionId){
            //     $('#system_name').prop('disabled', false);
            // }

            var allInstitutions = <?php echo json_encode($allInstitutions); ?>;
            $('#lat').val("");
            $('#long').val("");
            $('#institution_name').val("");
            $("#institution_location option[disabled='disabled']").attr("selected", "selected");
            $("#institution_location").trigger('change');
            $("#institution_type option[disabled='disabled']").attr("selected", "selected");
            $("#institution_type").trigger('change');
            var id = $(this).val();
            var name = $('option:selected', this).data("name");
            var type = $('option:selected', this).data("type");
            var x = $('option:selected', this).data("x");
            var y = $('option:selected', this).data("y");
            var address = $('option:selected', this).data("address");
            console.log(type);
            $('#lat').val(y);
            $('#long').val(x);
            $('#institution_name').val(name);
            $("#institution_location option[data-address='" + id + "']").attr("selected", "selected");
            $("#institution_location option[value='" + address + "']").attr("selected", "selected");
            $("#institution_location").trigger('change');
            $("#institution_type option[data-type='" + id + "']").attr("selected", "selected");
            $("#institution_type option[value='" + type + "']").attr("selected", "selected");
            $("#institution_type").trigger('change');
            $("#institution_type").attr('readonly', true);
            $("#institution_location").attr('readonly', true);
            $('#lat').prop('readonly', true);
            $('#long').prop('readonly', true);
        });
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

        if(institutionId==null){

            $('#is_institution_empty').prop('hidden', false);
            $('#system_name').val('');
        }else {
            $('#is_institution_empty').prop('hidden', true);
        }

        // Send an AJAX request to check if the institutionId exists in the Institution table
        $.ajax({
            url: '/check_institution_form_two',
            type: 'GET',
            data: {institutionId: institutionId, systemName: systemName},
            success: function(response) {
                if (response.exists) {
                    $('#is_institution_exist').prop('hidden', true);
                }else {
                    $('#is_institution_exist').prop('hidden', false);
                    $('#system_name').val('');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
               // alert('Error checking Institution ID.'+ errorThrown);
            }
        });


        // Send an AJAX request to check if the institutionId exists in the Institution table

        // $.ajax({
        //     url: '/check_institution',
        //     type: 'GET',
        //     data: {institutionId: institutionId, systemName: systemName},
        //     success: function(response) {
        //         if (response.exists) {
        //             $('#form_one_id').val(0);
        //         }else {
        //             $('#form_one_id').val(response.form_one_id);
        //         }
        //     },
        //     error: function(jqXHR, textStatus, errorThrown) {
        //         alert('Error checking Institution ID.'+ errorThrown);
        //     }
        // });

        $.ajax({
            url: '/check_form_one',
            type: 'GET',
            data: {institutionId: institutionId, systemName: systemName},
            success: function(response) {
                if (response.exists) {
                    if(response.form_one_id){
                        $('#form_one_id').val(response.form_one_id);

                    }

                } else {

                    $('#form_one_id').val(0);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
             //   alert('Error checking Institution ID.'+ errorThrown);
            }
        });


    });


    $(document).ready(function() {
        // Retrieve the data from the hidden input field
        var dataString = $('#developoers').val();
        var data = JSON.parse(dataString);

        // Loop through the data and populate the table
        $.each(data, function(index, value){
            var row = '<tr>';
            row += '<td><input type="checkbox" name="select" value="'+index+'"></td>';
            row += '<td>'+value.member_name+'</td>';
            row += '<td>'+value.member_email+'</td>';
            row += '</tr>';
            $('#developer_tbl tbody').append(row);
        });
    });

    $('#add_system_name').click(function (event){
        event.preventDefault();
        var system_name = $('#health_system_name').val();
        var short_code = $('#health_system_short_name').val();
        // alert(system_name);
        $.ajax({
            url: '/addNewHealthSystem',
            type: 'post',
            data: {system_name: system_name, short_code: short_code},
            success: function (response){
                // alert("keee");
                $('#myModal').modal('hide');
                $.ajax({
                    url: '/system_name',
                    type: 'GET',
                    dataType: 'json',
                    success: function (data){
                        //  alert(data);
                        var dropdown = $('#system_name');
                        dropdown.empty();
                        $.each(data, function (index, value){
                            dropdown.append($('<option/>', {
                                value : value.short_code,
                                text : value.system_name + ' / ' + value.short_code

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

          $("input[name=owners_category_other_check]").change(function(){
        if($("#owners_category_other_check").is(':checked')){
            $('#ownersCategoryOther').css('display','');
        }else{
            $('#ownersCategoryOther').css('display','none');
        }})

    $("input[name=user_category_other_check]").change(function(){
        if($("#user_category_other_check").is(':checked')){
            $('#userCategoryOther').css('display','');
        }else{
            $('#userCategoryOther').css('display','none');
        }
    })

    });
</script>

