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
        @if(Session::has('success'))
        <div class="alert alert-success container">
            {{ Session::get('success') }}
            @php
                Session::forget('success');
                header("refresh:3;url=/load_applications_three");

            @endphp
        </div>
@endif

@if(Session::has('fail'))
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

                  <form action={{ route('form_three_edit') }} method="POST" enctype="multipart/form-data">
                    @csrf
                      <input type="text" name="form_id" value="{{ $form_one_data->id }}" hidden>
                      <input type="text" name="form_two_id" id="form_two_id" value="{{ $form_one_data->form_two_id }}" hidden>
                    <div class="card-body">
                        <div class="card-header header-padding" >
                            <h2 class="card-title">
                               &nbsp; Institution Data
                            </h2>
                        </div>
                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">

                          <label
                            >Health Institution Name *</label>
                            <input type="text" class="form-control" value="{{ $form_one_data->institution_name }}" readonly />
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Health Institution Type *</label
                          >
                          <input type="text" class="form-control" value="{{ $form_one_data->institution_type }}" readonly/>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Health  Institution Location</u></label>
                        <div class="form-group col-md-3 pr-3">
                          <label> (Longitude) *</label
                        >
                        <input
                        type="text"
                        class="form-control"
                        id="x_coordina"
                        value="{{  $form_one_data->Longitude }}"
                        readonly
                      />
                        </div>

                        <div class="form-group col-md-3 pr-3">
                          <label> (Latitude) *</label
                        >
                        <input
                        type="text"
                        class="form-control"
                        id="y_coordina"
                        value="{{ $form_one_data->Latitude }}"
                        readonly
                      />
                        </div>

                         <div class="form-group col-md-6 pr-3">
                          <label
                            > (Address) *</label
                          >

                          <input type="text" class="form-control" value="{{  $form_one_data->institution_location }}" readonly/>
                        </div>

                        <div class="form-group col-md-3 pr-3">
                            <label
                              >No Of Health Care Workers</label
                            >
                            <input
                            type="number"
                            class="form-control"
                            value="{{ old("no_of_workers", $form_one_data->no_of_workers) }}"
                            name="no_of_workers"
                            placeholder="Enter No of health care workers" onkeyup="check_number(id)"

                          />
                              @if ($errors->has('no_of_workers'))
                                  <span class="text-danger">{{ $errors->first('no_of_workers') }}</span>
                              @endif
                              <span id="span_no_of_workers" class="text-danger"></span>
                          </div>

                          <div class="form-group col-md-9 pr-3">
                            <label
                              >Facilities of the Institution</label
                            >
                            <input
                            type="text"
                            class="form-control"
                            value="{{ old("no_of_facilities", $form_one_data->no_of_facilities) }}"
                            name="no_of_facilities"
                            placeholder="Enter Facilities of the Institution"
                            id="no_of_facilities"

                          />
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
                          <label
                            >Name of the Health Information System/Digital
                            Health Solution *</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ $form_one_data->system_name}}"
                            name="system_name"
                            readonly/>
                        </div>

                        <div class="form-group col-md-3 pr-3">
                            <label >Version</label>
                            <input
                              type="text"
                              class="form-control"
                              value="{{ old("version", $form_one_data->version) }}"
                              name="version"
                              placeholder="Enter Version"

                            />
                              @if ($errors->has('version'))
                                  <span class="text-danger">{{ $errors->first('version') }}</span>
                              @endif
                          </div>

                          <div class="form-group col-md-3 pr-3">
                            <label >Release Year</label>
                            <input
                              type="text"
                              class="form-control"
                              value="{{ old("release_year", $form_one_data->release_year) }}"
                              name="release_year"
                              id="datepicker"
                              placeholder="Enter Release Year"

                            />
                              @if ($errors->has('release_year'))
                                  <span class="text-danger">{{ $errors->first('release_year') }}</span>
                              @endif
                          </div>


                        {{-- <div class="form-group col-md-6 pr-3">
                          <label
                            >Health Focus Area</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ old('focus_area', $form_one_data->focus_area)}}"
                            name="focus_area"
                            placeholder="Enter Health Focus Area.. Max length 255 characters" id="focus_area"
                            onkeyup="check_dataset(id)"

                          />
                            @if ($errors->has('focus_area'))
                                <span class="text-danger">{{ $errors->first('focus_area') }}</span>
                            @endif
                            <span id="span_focus_area" class="text-danger"></span>
                        </div> --}}
                      </div>



                      <div class="form-row pl-3 pr-3">


                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Main Scope (e.g.: NCD, MCH, Medical
                            Supplies)/Overview of digital health
                            Implementation</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ old("main_scope", $form_one_data->main_scope) }}"
                            name="main_scope"
                            placeholder="Enter Main Scope/Overview of digital health Implementation"
                            id="main_scope" onkeyup="check_dataset(id)"

                          />
                            @if ($errors->has('main_scope'))
                                <span class="text-danger">{{ $errors->first('main_scope') }}</span>
                            @endif
                            <span id="span_main_scope" class="text-danger"></span>
                        </div>
                      </div>

                      {{-- newly created --}}


                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>What is the Key Health System Challenge addressed by the Digital Health Intervention.?</label>
                            <select class="form-control" name="proposal_intervention" id="proposal_intervention">
                                <option  style="font-weight: bold; color: rgb(0, 110, 255);">Need or problem to be addressed</option>

                                @php $topic1 = false; $topic2 = false;$topic3 = false;$topic4 = false; $topic5 = false; $topic6 = false;$topic7 = false;$topic8 = false; @endphp

                                @foreach($health_system_challenge as $system_challenges)

                                    @if ($system_challenges->topic == '1')
                                        @if (!$topic1)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">1.Information</option>
                                            @php $topic1 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->proposal_intervention == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '2' )
                                        @if (!$topic2)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">2.Availability</option>
                                            @php $topic2 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->proposal_intervention == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '3' )
                                        @if (!$topic3)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">3.Quality</option>
                                            @php $topic3 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->proposal_intervention == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '4' )
                                        @if (!$topic4)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">4.Acceptability</option>
                                            @php $topic4 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->proposal_intervention == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '5' )
                                        @if (!$topic5)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">5.Utilization</option>
                                            @php $topic5 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->proposal_intervention == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '6' )
                                        @if (!$topic6)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">6.Efficiency</option>
                                            @php $topic6 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->proposal_intervention == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '7' )
                                        @if (!$topic7)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">7.Cost</option>
                                            @php $topic7 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->proposal_intervention == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '8' )
                                        @if (!$topic8)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">8.Accountability</option>
                                            @php $topic8 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->proposal_intervention == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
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
                        <div class="form-group col-md-12 pr-3">
                            <label>What is the Digital Health Intervention?</label>
                            <select class="form-control" name="system_challenges" id="system_challenges" >
                                <option value="">Select Digital Health Interventions</option>

                                @php $topic1 = false; $topic2 = false;$topic3 = false;$topic4 = false; @endphp

                                @foreach($digital_health_interventions as $intervention)

                                    @if ($intervention->topic == '1')
                                        @if (!$topic1)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">1.0 CLIENTS</option>
                                            @php $topic1 = true; @endphp
                                        @endif
                                        <option value="{{ $intervention->discription }}"
                                            {{ (old('system_challenges') == $intervention->discription || $form_one_data->system_challenges == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
                                    @elseif ($intervention->topic == '2' )
                                        @if (!$topic2)
                                        <option disabled="disabled" style="font-weight: bold; color: red;">2.0 HEALTHCARE PROVIDERS</option>
                                            @php $topic2 = true; @endphp
                                        @endif
                                           <option value="{{ $intervention->discription }}"
                                            {{ (old('system_challenges') == $intervention->discription || $form_one_data->system_challenges == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
                                    @elseif ($intervention->topic == '3' )
                                        @if (!$topic3)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">3.0 HEALTH STSTEM MANAGERS</option>
                                            @php $topic3 = true; @endphp
                                        @endif
                                           <option value="{{ $intervention->discription }}"
                                            {{ (old('system_challenges') == $intervention->discription || $form_one_data->system_challenges == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
                                    @elseif ($intervention->topic == '4' )
                                        @if (!$topic4)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">4.0 DATA SERVICES</option>
                                            @php $topic4 = true; @endphp
                                        @endif
                                           <option value="{{ $intervention->discription }}"
                                            {{ (old('system_challenges') == $intervention->discription || $form_one_data->system_challenges == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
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
                          <label
                            >What is the Health System Category? *</label
                          >
                          {{-- <input
                          type="text"
                          class="form-control"
                          value="{{ old('system_category', $form_one_data->system_category) }}"
                          name="system_category" id="system_category"
                          placeholder="ICT system that delivers one or more of the Digital Health Interventions" onkeyup="check_dataset(id)"

                        /> --}}

                                  <select class="form-control" name="system_category" id="system_category" onchange="check_dataset(this.value)">
                                <option selected="selected" disabled="disabled">ICT system that delivers one or more of the Digital Health Interventions</option>
                                <option value="Census, population information & data warehouse" {{ $form_one_data->system_category === 'Census, population information & data warehouse' ? 'selected' : '' }}>Census, population information & data warehouse</option>
                                <option value="Civil registration & vital statistics"            {{ $form_one_data->system_category === 'Civil registration & vital statistics' ? 'selected' : '' }}>Civil registration & vital statistics</option>
                                <option value="Client applications"                              {{ $form_one_data->system_category === 'Client applications' ? 'selected' : '' }}>Client applications</option>
                                <option value="Client communication systems"                     {{ $form_one_data->system_category === 'Client communication systems' ? 'selected' : '' }}>Client communication systems</option>
                                <option value="Clinical terminology & classifications"          {{ $form_one_data->system_category === 'Clinical terminology & classifications' ? 'selected' : '' }}>Clinical terminology & classifications</option>
                                <option value="Community-based information system"               {{ $form_one_data->system_category === 'Community-based information system' ? 'selected' : '' }}>Community-based information system</option>
                                <option value="Data interchange interoperability and accessibility" {{ $form_one_data->system_category === 'Data interchange interoperability and accessibility' ? 'selected' : '' }}>Data interchange interoperability and accessibility</option>
                                <option value="Electronic medical record"                       {{ $form_one_data->system_category === 'Electronic medical record' ? 'selected' : '' }}>Electronic medical record</option>
                                <option value="Emergency response systemI"                       {{ $form_one_data->system_category === 'Emergency response system' ? 'selected' : '' }}>Emergency response system</option>
                                <option value="Environmental monitoring system"                {{ $form_one_data->system_category === 'Environmental monitoring system' ? 'selected' : '' }}>Environmental monitoring system</option>
                                <option value="Facility management information system"           {{ $form_one_data->system_category === 'Facility management information system' ? 'selected' : '' }}>Facility management information system</option>
                                <option value="Geographic information system (GIS)"              {{ $form_one_data->system_category === 'Geographic information system (GIS)' ? 'selected' : '' }}>Geographic information system (GIS)</option>
                                <option value="Health finance & insurance information system"   {{ $form_one_data->system_category === 'Health finance & insurance information system' ? 'selected' : '' }}>Health finance & insurance information system</option>
                                <option value="Health management information system (HMIS)"      {{ $form_one_data->system_category === 'Health management information system (HMIS)' ? 'selected' : '' }}>Health management information system (HMIS)</option>
                                <option value="Human resource information system"                {{ $form_one_data->system_category === 'Human resource information system' ? 'selected' : '' }}>Human resource information system</option>
                                <option value="Identification registries and directories*"       {{ $form_one_data->system_category === 'Identification registries and directories' ? 'selected' : '' }}>Identification registries and directories</option>
                                <option value="Knowledge management system"                     {{ $form_one_data->system_category === 'Knowledge management system' ? 'selected' : '' }}>Knowledge management system</option>
                                <option value="Laboratory & diagnostics information system"     {{ $form_one_data->system_category === 'Laboratory & diagnostics information system' ? 'selected' : '' }}>Laboratory & diagnostics information system</option>
                                <option value="Learning & training system"                       {{ $form_one_data->system_category === 'Learning & training system' ? 'selected' : '' }}>Learning & training system</option>
                                <option value="Logistics management information system (LMIS)"   {{ $form_one_data->system_category === 'Logistics management information system (LMIS)' ? 'selected' : '' }}>Logistics management information system (LMIS)</option>
                                <option value="Pharmacy information system"                     {{ $form_one_data->system_category === 'Pharmacy information system' ? 'selected' : '' }}>Pharmacy information system</option>
                                <option value="Public health and disease surveillance system"    {{ $form_one_data->system_category === 'Public health and disease surveillance system' ? 'selected' : '' }}>Public health and disease surveillance system</option>
                                <option value="Research information system"                      {{ $form_one_data->system_category === 'Research information system' ? 'selected' : '' }}>Research information system</option>
                                <option value="Shared Health Record & health information repositories" {{ $form_one_data->system_category === 'Shared Health Record & health information repositories' ? 'selected' : '' }}>Shared Health Record & health information repositories</option>
                                <option value="Telemedicine"                                     {{ $form_one_data->system_category === 'Telemedicine' ? 'selected' : '' }}>Telemedicine</option>

                            </select>
                            @if ($errors->has('system_category'))
                                <span class="text-danger">{{ $errors->first('system_category') }}</span>
                            @endif
                            <span id="span_system_category" class="text-danger"></span>
                        </div>


                      </div>

{{--                       <div class="form-row pl-3 pr-3">--}}
{{--                        <label class="form-lable col-md-12"--}}
{{--                          >Has the system changed from the specifications given with Form-2 during the enlistment--}}
{{--                          process? (If the answer is “Yes”, Please attach a new Form-2.)</label--}}
{{--                        >--}}
{{--                        <div class="form-group col-md-4">--}}
{{--                            <div class="icheck-primary d-inline">--}}
{{--                                <input type="radio" id="yes" value="Yes" name="changed" {{(  'Yes') ? 'checked' : ''}}>--}}
{{--                                <label class="form-check-label"--}}
{{--                                >Yes</label>--}}
{{--                          </div>--}}
{{--                        </div>--}}

{{--                        <div class="form-group col-md-4">--}}
{{--                            <div class="icheck-primary d-inline">--}}
{{--                                <input type="radio" id="no" value="No" name="changed" {{('No') ? 'checked' : ''}} checked>--}}
{{--                                <label class="form-check-label">No</label>--}}
{{--                          </div>--}}
{{--                        </div>--}}
{{--                      </div>--}}

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Details of Implementation
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Geographic Scope of the project</label
                        >
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="geographic_scope" name="geographic_scope" value="National" {{( old("geographic_scope", $form_one_data->geographic_scope) == 'National') ? 'checked' : ''}}>
                                <label class="form-check-label">National</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="geographic_scope" name="geographic_scope" value="Sub National"{{(old("geographic_scope", $form_one_data->geographic_scope) == 'Sub National') ? 'checked' : ''}}>
                                <label class="form-check-label">Sub National</label>
                          </div>
                        </div>
                      </div>

                    <div class="form-row pl-3 pr-3" id="implemented_details_file_new">
                        <div class="form-group col-md-5 pr-3">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="implemented_details_file_new" id="implemented_details">
                                <label class="custom-file-label" for="customFile">Choose Implemented Details (.PDF or .docx files only, 5MB max file size)</label>
                              </div>
                            <div style="padding-top: 10px"><label id="clear_implemented_details_file" class="btn btn-danger">Clear</label></div>
                            @if ($errors->has('implemented_details_file_new'))
                               <span class="text-danger">{{ $errors->first('implemented_details_file_new') }}</span>
                            @endif
                          </div>
                      </div>

                      <div class="form-row pl-3 pr-3 mb-3">

                      <div class="form-group col-md-6 pr-3">
                        <label>Place/s implemented</label>

                        <?php json_encode($allInstitutions); ?>

                            <select onchange="places(this)" data-placeholder="Search and Select"
                                name="implemented_place" id="implemented_place" class="form-control select2bs4"
                                multiple>

                                <option disabled>Select health institution Name</option>
                                @for ($i = 0; $i < count($implemented_places); $i++)
                                    <option value="{{$implemented_places[$i]->institution_id}},{{$implemented_places[$i]->implemented_places}}" selected>
                                      {{ $implemented_places[$i]->implemented_places }}</option>
                                @endfor

                                @for ($i = 0; $i < count($allInstitutions); $i++)
                                    <option
{{--                                        {{ old('HIN') == $allInstitutions[$i]['attributes']['hospital_i'] ? 'selected' : '' }}--}}
                                        value="{{ $allInstitutions[$i]['attributes']['hospital_i'] }},{{ $allInstitutions[$i]['attributes']['hospital_n'] }}"
                                        data-type="{{ $allInstitutions[$i]['attributes']['hospital_c'] }}"
                                        data-x="{{ $allInstitutions[$i]['attributes']['x_coordina'] }}"
                                        data-y="{{ $allInstitutions[$i]['attributes']['y_coordina'] }}"
                                        data-address="{{ $allInstitutions[$i]['attributes']['address'] }}"
                                        data-name="{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                        {{ $allInstitutions[$i]['attributes']['hospital_n'] }}</option>
                                @endfor

                            </select>
                            @if ($errors->has('implemented_place'))
                               <span class="text-danger">{{ $errors->first('implemented_place') }}</span>
                             @endif
                             <span id="span_implemented_place" class="text-danger"></span>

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
                      </div>

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Details of piloting
                        </h2>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label >Duration</label>
                          <input
                            type="text"
                            class="form-control"
                            name="implementation_duration"
                            value="{{ old("implementation_duration", $form_one_data->implementation_duration) }}"
                            placeholder="Enter Duration"
                            id="implementation_duration"
                            onkeyup="check_dataset(id)"

                          />
                          @if ($errors->has('implementation_duration'))
                             <span class="text-danger">{{ $errors->first('implementation_duration') }}</span>
                           @endif
                           <span id="span_implementation_duration" class="text-danger"></span>
                        </div>
                      </div>


                      <div class="form-row pl-3 pr-3">
                           <div class="form-group col-md-12 pr-3">
                        <label>Outcome: (Please attach a detailed report)</label
                        >
                      </div>
                    </div>

                                        @if (($allFiles3['files']['outcomeFile']))
                    <div class="form-row pl-3 pr-3 mb-3">
                        <div class="form-group col-md-6 pr-3">
                            <a href="{{ url('/FileDownload'.'/'.$allFiles3['files']['outcomeFile']. '/'. $allFiles3['files']['outcomeFilePath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Outcome Document </a>
                        </div>
                      </div>
                    @endif

                       <div class="form-row pl-3 pr-3" id="outcome_file_new">
                        <div class="form-group col-md-5 pr-3">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="outcome_file_new" id="outcome">
                                <label class="custom-file-label" for="customFile">Choose Outcome (.PDF or .docx files only, 5MB max file size)</label>
                              </div>
                            <div style="padding-top: 10px"><label id="clear_outcome_file" class="btn btn-danger">Clear</label></div>
                            @if ($errors->has('outcome_file_new'))
                               <span class="text-danger">{{ $errors->first('outcome_file_new') }}</span>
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
                        <label class="form-lable col-md-12"
                          >How many health workers will use the system? (Please provide an approximate value)</label
                        >
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="no_of_health_workers" name="no_of_health_workers" value="1-10" {{(old("no_of_health_workers", $form_one_data->no_of_health_workers) == '1-10') ? 'checked' : ''}}>
                                <label class="form-check-label">1-10</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="no_of_health_workers" name="no_of_health_workers" value="10-100" {{(old("no_of_health_workers", $form_one_data->no_of_health_workers) == '10-100') ? 'checked' : ''}}>
                                <label class="form-check-label">10-100</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="no_of_health_workers" name="no_of_health_workers" value="100-1000" {{(old("no_of_health_workers", $form_one_data->no_of_health_workers) == '100-1000') ? 'checked' : ''}}>
                                <label class="form-check-label">100-1000</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="no_of_health_workers" name="no_of_health_workers" value="1000-10000" {{(old("no_of_health_workers", $form_one_data->no_of_health_workers) == '1000-10000') ? 'checked' : ''}}>
                                <label class="form-check-label">1000-10000</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="no_of_health_workers" name="no_of_health_workers" value=">10000" {{(old("no_of_health_workers", $form_one_data->no_of_health_workers) == '>10000') ? 'checked' : ''}}>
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
                          <label
                            >How many clients will use the system? (Please provide an approximate value)
                            ?</label
                          >
                          <input
                            type="number"
                            class="form-control"
                            name="clients"
                            placeholder="Enter Your Answer"
                            value="{{ old("clients", $form_one_data->clients) }}"

                          />
                          @if ($errors->has('clients'))
                             <span class="text-danger">{{ $errors->first('clients') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            > Current users (at the date of submission of the form)?</label
                          >
                          <input
                            type="number"
                            class="form-control"
                            name="current_users"
                            value="{{ old("current_users", $form_one_data->current_users) }}"
                            placeholder="Enter Your Answer"

                          />
                          @if ($errors->has('current_users'))
                              <span class="text-danger">{{ $errors->first('current_users') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Users after full implementation</label
                          >
                          <input
                            type="number"
                            class="form-control"
                            value="{{ old("full_users", $form_one_data->full_users) }}"
                            name="full_users"
                            placeholder="Enter Your Answer"

                          />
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
                        <label class="form-group col-md-12"> I hereby attest that all details provided above are true to my knowledge</label
                        >
                         <div class="form-group col-md-12 pr-3">
                        <label
                          >Name of the Developer</label>
                            <input
                            type="text"
                            class="form-control"
                            value="{{ old("developer_name", $form_one_data->developer_name) }}"
                            name="developer_name"
                            id="developer_name" onkeyup="check_string(id)"
                            placeholder="Enter name of the Developer"

                          />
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
                          <label
                            >Designation:</label
                          >
                          <input
                    type="text"
                    class="form-control"
                    value="{{ old("developer_designation", $form_one_data->developer_designation) }}"
                    name="developer_designation"
                    id="developer_designation"
                    onkeyup="check_string(id)"

                  />
                          @if ($errors->has('developer_designation'))
                              <span class="text-danger">{{ $errors->first('developer_designation') }}</span>
                          @endif
                          <span id="span_developer_designation" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Date</label
                          >
                           <input
                            type="text"
                            class="form-control dates"
                            value="{{old("developer_date", $form_one_data->developer_date) }}"
                            name="developer_date"
                            placeholder="YYYY-MM-DD"

                          />
                          @if ($errors->has('developer_date'))
                              <span class="text-danger">{{ $errors->first('developer_date') }}</span>
                          @endif
                        </div>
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
                                I/we/The company hereby attest that all details provided above are true to my/our/company’s
                                knowledge.<br /><br />
                                I understand that the Ministry of Health reserves the right, in its sole discretion, to decide on
                                applications for enlisting and/ or verification of electronic health information systems and the
                                Ministry of Health shall not be liable for any loss whatsoever to me/us/the company by reason of
                                any such decision made.
                                <br /><br />
                                Similarly, if my/our/company’s conduct violates any policies, regulations or procedures of the
                                Ministry of Health, I/we/the company understand that enlisting status and/ or the verification status
                                of the concerned health information system may be withdrawn, at the sole discretion of the
                                Ministry.
                            </li>
                          </ul>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <input type="radio" id="user_agree" value="agree" name="user_agree">
                              <label>This application is filled by {{ $form_one_data->applicant_name }}  ( {{ $form_one_data->applicant_designation }} ) of {{ $form_one_data->institution_name }} *</label>

                            @if ($errors->has('user_agree'))
                                <span class="text-danger">You need to accept the agreement</span>
                            @endif
{{--                          <label>Digital Signature of the Applicant(s) *</label>--}}
{{--                          <!-- Need To Add Digital Signature -->--}}
{{--                          <div class="form-group col-md-5 pr-3">--}}
{{--                            <div id="sig"></div>--}}
{{--                              <br>--}}
{{--                        <button id="clear" class="btn btn-danger">Clear Signature</button>--}}
{{--                          <textarea id="signature" name="signed" style="display: none"></textarea>--}}
{{--                            <!--   <img class="img-fluid pad" onContextMenu="return false;" src="{{ $form_one_data->applicant_signature }}"> -->--}}
{{--                          <!--   <img--}}
{{--                            src="{{ $form_one_data->applicant_signature }}" style="border: 3px solid #737575"; class="img-fluid " onContextMenu="return false;"  alt="Responsive image"/> -->--}}
                          {{-- </div> --}}
                        </div>
                         <div class="form-row pl-3 pr-3">
{{--                        <div class="form-group col-md-12 pr-3">--}}
                        @if ($errors->has('signed'))
                            <span class="text-danger">{{ $errors->first('signed') }}</span>
                        @endif

{{--                        </div>--}}
                      </div>
                      </div>


                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Applicant Details</u></label>
                        <div class="form-group col-md-6 pr-3">
                          <label>Name of the Applicant *</label>
                           <input
                            type="text"
                            class="form-control"
                            name="applicant_name"
                            value="{{old("applicant_name",$form_one_data->applicant_name) }}"
                            placeholder="Enter Applicant Name"
                            id="applicant_name"
                            onkeyup="check_string(id)"
                          />
                            @if ($errors->has('applicant_name'))
                                <span class="text-danger">{{ $errors->first('applicant_name') }}</span>
                            @endif
                          <span id="span_applicant_name" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Contact Number *</label
                          >
                           <input
                             type="tel"
                            pattern="[0-9]{10}"
                            class="form-control"
                            name="applicant_contact"
                            value="{{ old("applicant_contact",$form_one_data->applicant_contact) }}"
                             placeholder="0771234567 (10 Digits Only)"
                             maxlength="10"

                          />
                            @if ($errors->has('applicant_contact'))
                                <span class="text-danger">{{ $errors->first('applicant_contact') }}</span>
                            @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Contact email *</label
                          >
                         <input
                            type="email"
                            class="form-control"
                            name="applicant_email"
                            value="{{ old("applicant_email",$form_one_data->applicant_email) }}"
                            placeholder="Enter Contact email"
                            id="applicant_email"
                            onkeyup="check_email(id)"
                          />
                            @if ($errors->has('applicant_email'))
                                <span class="text-danger">{{ $errors->first('applicant_email') }}</span>
                            @endif
                          <span id="span_applicant_email" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Designation *</label
                          >
                             <input
                            type="text"
                            class="form-control"
                            name="applicant_designation"
                            value="{{ old("applicant_designation",$form_one_data->applicant_designation) }}"
                            placeholder="Enter Designation"
                            id="applicant_designation"
                            onkeyup="check_string(id)"
                          />
                            @if ($errors->has('applicant_designation'))
                                <span class="text-danger">{{ $errors->first('applicant_designation') }}</span>
                            @endif
                          <span id="span_applicant_designation" class="text-danger"></span>
                        </div>
                      </div>


                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Details of the Head of the institution</u></label>
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Email of the Head of Institution: *</label
                          >
                         <input
                            type="email"
                            class="form-control"
                            value="{{ old("email_of_head", $form_one_data->email_of_head) }}"
                            name="email_of_head"
                            placeholder="Enter Email of the Head of Institution:"
                            id="email_of_head"
                            onkeyup="check_email(id)"
                          />
                            @if ($errors->has('email_of_head'))
                                <span class="text-danger">{{ $errors->first('email_of_head') }}</span>
                            @endif
                          <span id="span_email_of_head" class="text-danger"></span>

                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Application Submitted Date *</label
                          >
                          <input
                            type="text"
                            class="form-control dates"
                            name="date"
                            value="{{ old("date", $form_one_data->date) }}"
                            placeholder="YYYY-MM-DD"

                          />
                            @if ($errors->has('date'))
                                <span class="text-danger">{{ $errors->first('date') }}</span>
                            @endif
                        </div>
                      </div>

                        <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6 pr-3">
                            <label>Recommended and forwarded,</label>
                            <?php if($form_one_data->status == Null) { ?>
                            <label>Not approved</label>
                            <?php }  else { ?>
                            <label>{{ $form_one_data->designation_of_head }} of {{ $form_one_data->institution_name }}</label>

                            <?php }  ?>

                            <div class="form-row pl-3 pr-3">
                                <div class="form-group col-md-12 pr-3">
                                    @if ($errors->has('signed'))
                                        <span class="text-danger">{{ $errors->first('signed') }}</span>
                                    @endif

                                </div>
                            </div>

{{--                          <label>Recommended and forwarded,<br>Digital Signature of the Head of the institution, Head of decentralised unit/ special campaign :</label>--}}
{{--                          <?php if($form_one_data->status == Null) { ?>--}}
{{--                          <div id="sig"></div>--}}
{{--                          <textarea id="signature"  style="display: none"></textarea>--}}
{{--                        <br>--}}
{{--                          <button id="clear" class="btn btn-danger">Clear Signature</button>--}}
{{--                          <?php }  else { ?>--}}
{{-- <img class="img-fluid pad" onContextMenu="return false;" src="{{ $form_one_data->signature_of_head }}">--}}

{{--                             <?php }  ?>--}}





                        </div>
                          <div class="form-group col-md-6 pr-3">
                          <label
                            >Comments</label
                          >
                          <textarea class="form-control"   name="comments_of_head" rows="9" placeholder="Enter Your Comments" readonly>{{$form_one_data->comment }}</textarea>
                          @if ($errors->has('comments_of_head'))
                             <span class="text-danger">{{ $errors->first('comments_of_head') }}</span>
                          @endif
                        </div>


                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Name of the Approver *</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="name_of_head"
                            value="{{ old("name_of_head", $form_one_data->name_of_head) }}"
                            placeholder="Enter Name"
                            readonly

                          />
                          @if ($errors->has('name_of_head'))
                             <span class="text-danger">{{ $errors->first('name_of_head') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Designation *</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="designation_of_head"
                            value="{{ $form_one_data->designation_of_head }}"
                            placeholder="Enter Designation"
                            readonly

                          />
                          @if ($errors->has('designation_of_head'))
                            <span class="text-danger">{{ $errors->first('designation_of_head') }}</span>
                         @endif
                        </div>
                      </div>

                       <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Status Update</u></label>
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Institution Head Status Update Date</label
                          >
                          <input
                            type="text"
                            class="form-control dates"
                            name="approve_revert_date"
                            placeholder="YYYY-MM-DD"
                            value="{{$form_one_data->approve_revert_date }}"
                            disabled
                          />
                          @if ($errors->has('approve_revert_date'))
                              <span class="text-danger">{{ $errors->first('approve_revert_date') }}</span>
                          @endif
                        </div>
                       <div class=" form-group col-md-6 pr-3 pl-3 pb-3">
                         <label for="exampleSelectBorder" >Head of Institution Status Update</label>
                        <?php if($form_one_data->status == 1) { ?>
                       <h3><span class="badge badge-success">Approved</span></h3>
{{--                        </div>--}}
                   <?php      } else if($form_one_data->status == 2){ ?>
 <h3><span class="badge badge-danger">Rejected</span></h3>

                         <?php } else if($form_one_data->status == 3){
                             ?><h3><span class="badge badge-warning">Reverted</span></h3><?php

                         } else {
                         ?><h3><span class="badge badge-warning">Pending</span></h3><?php
                           } ?>
                       </div>


                      </div>


                       <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>MoH Verification</u></label>
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >MOH Status Update Date</label
                          >
                          @if ($form_one_data->moh_updated)
                          <input
                          type="text"
                          class="form-control dates"
                          name="moh_updated"
                          placeholder="YYYY-MM-DD"
                          value="{{ date('Y-m-d',strtotime($form_one_data->moh_updated)) }}"
                          disabled

                        />
                          @else
                          <input
                          type="text"
                          class="form-control dates"
                          name="moh_updated"
                          placeholder="YYYY-MM-DD"
                          value="{{ old('moh_updated') }}"

                        />
                          @endif
                          @if ($errors->has('moh_updated'))
                              <span class="text-danger">{{ $errors->first('moh_updated') }}</span>
                          @endif
                        </div>
<?php if($form_one_data->moh_status == Null) { ?>
                          <div class=" form-group col-md-6 pr-3 pl-3 pb-3">
                              <label for="exampleSelectBorder" >MOH Status</label>
                            <h3><span class="badge badge-warning">Pending</span></h3>
                 <!--  <label for="exampleSelectBorder" class="h5" >Approve or Reject</label>
                  <select class="custom-select h4 form-control" name="moh_status" id="exampleSelectBorder">
                     <option class="text-muted" selected disabled>Approve or Reject</option>
                    <option class="text-success h4" value="1">Approve</option>
                    <option class="text-danger h4" value="2">Reject</option>
                  </select> -->
                  </div>
                    <?php }  else { ?>
                       <div class=" form-group col-md-6 pr-3 pl-3 pb-3">
                         <label for="exampleSelectBorder" >MOH Status</label>
                        <?php if($form_one_data->moh_status == 1) { ?>
                       <h3><span class="badge badge-success">Approved</span></h3>
                   <?php      } else if($form_one_data->moh_status == 2){ ?>
 <h3><span class="badge badge-danger">Rejected</span></h3>


                         <?php }else {
                             ?><h3><span class="badge badge-warning">Reverted</span></h3><?php
                         } } ?>
                       </div>



                <div class="card-footer">

                    <button type="submit" id="submitbtn" class="btn btn-primary">
                        Update Form
                    </button>
                    <a href="#" class="btn btn-secondary">Cancel</a>

                    <div class="row pl-2 pr-3">
                        <span id="span_submit_btn" class="text-danger"></span>
                      </div>

                  </div>
                       </div>
                    </form>
                <!-- /.card -->
              </div>
              <!--/.col (right) -->
{{--            </div>--}}
            <!-- /.row -->
{{--          </div>--}}
          <!-- /.container-fluid -->
        </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  @include('admin_layout.footer')
  <script>

$(document).ready(function () {

    var iplaces = $("#implemented_place").val();
    $("#implemented_places_copy").val(iplaces);

     $("#datepicker").datepicker({
     format: "yyyy",
     viewMode: "years",
     minViewMode: "years",
     autoclose:true
  });


     $(".dates").datepicker({
     format: 'yyyy-mm-dd',
     autoclose:true
  });

      var sig = $('#sig').signature({syncField: '#signature', syncFormat: 'PNG'});
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature").val('');
    });


    $('input:radio[name="changed"]').change(
    function(){
        if ($(this).is(':checked') && $(this).val() == 'Yes') {
            $('#submitbtn').attr('disabled', true);
            $('#span_submit_btn').show();
            $('#span_submit_btn').text("There are any errors in some text filed.Please check form again..");

    }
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

 $('input:radio[name="changed"]').change(
    function(){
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
  $("#myModal").on('hidden.bs.modal', function () {
      $("#myModal").remove();
  });

    //Pass true to callback function
    $(".btn-yes").click(function () {
        var form_two_id = $('#form_two_id').val();
        window.location.href = `/form_two_edit_page/${form_two_id}`

    });

    //Pass false to the callback function
    $(".btn-no").click(function () {
        $("#no").prop("checked", true);
        $("#myModal").modal("hide");
    });
    }
})



</script>

<script>
    $(document).ready(function() {
        $('.form-control').on('input', function() {
            var inputField = $(this);
            var validationMessage = inputField.siblings('.text-danger'); // Assuming the validation message element is a sibling

            // Hide the validation message
            validationMessage.hide();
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
      </script>
  @endif --}}
  </body>




