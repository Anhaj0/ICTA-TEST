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
                header("refresh:3;url=/load_applications_one");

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
                      Systems Form 01
                    </h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->

                  <form action={{ route('form_one_edit') }} method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="text" name="form_id" value="{{ $form_one_data->id }}" hidden>
                    <div class="card-body">
                        <div class="card-header header-padding" >
                            <h2 class="card-title">
                               &nbsp; Institution Data
                            </h2>
                        </div>
                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">

                      <!-- <?php json_encode($form_one_data); ?> -->
                          <label
                            >Health Institution Name*</label>
                          <select id="Institute_id" class="form-control select2bs4" style="width: 100%;" name="HIN" disabled>
                              <option value="">{{ $form_one_data->institution_name }}</option>

                          </select>
                          @if ($errors->has('HIN'))
                             <span class="text-danger ">{{ $errors->first('HIN') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Health Institution Type *</label
                          >
                         <select class="form-control select2bs4" id="institution_type" style="width: 100%;" name="institution_type" disabled>

                              <option value="">{{ $form_one_data->institution_type }}</option>


                          </select>
                          @if ($errors->has('institution_type'))
                              <span class="text-danger">{{ $errors->first('institution_type') }}</span>
                          @endif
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
                            id="long"
                            value="{{ $form_one_data->Longitude }}"
                            placeholder="Enter Longitude"
                            name="long"
                            readonly

                          />
                        </div>

                        <div class="form-group col-md-3 pr-3">
                          <label> (Latitude) *</label
                        >
                          <input
                            type="text"
                            class="form-control"
                            name="lat"
                            id="lat"
                            value="{{ $form_one_data->Latitude }}"
                            placeholder="Enter Latitude"
                            readonly

                          />
                        </div>

                         <div class="form-group col-md-6 pr-3">
                          <label
                            > (Address) *</label
                          >

                          <select class="form-control select2bs4" id="institution_location" style="width: 100%;" name="institution_location" disabled>
                        <option value="">{{ $form_one_data->institution_location }}</option>
                          </select>
                          @if ($errors->has('institution_location'))
                              <span class="text-danger">{{ $errors->first('institution_location') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-3 pr-3">
                            <label
                              >No Of Health Care Workers</label
                            >
                            <input
                              type="number"
                              class="form-control"
                              name="no_of_workers"
                              value="{{ old("no_of_workers", $form_one_data->no_of_workers) }}"
                              placeholder="Enter No of health care workers"
                              id="no_of_workers"
                              onkeyup="check_number(id)"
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
                              name="no_of_facilities"
                              value="{{ old("no_of_facilities", $form_one_data->no_of_facilities) }}"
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
                            name="system_name"
                            value="{{ $form_one_data->system_name }}"
                            placeholder="Enter Name of the Health Information System/Digital Health Solution"
                            id="system_name"
                            onkeyup="check_dataset(id)"
                            readonly
                          />
                          @if ($errors->has('system_name'))
                          <span class="text-danger">{{ $errors->first('system_name') }}</span>
                      @endif
                      <span id="span_system_name" class="text-danger"></span>

                        </div>

                        <div class="form-group col-md-3 pr-3">
                            <label >Version</label>
                            <input
                              type="text"
                              class="form-control"
                              name="version"
                              value="{{ old("version", $form_one_data->version) }}"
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
                              name="release_year"
                              id="release_year"
                              value="{{ old("release_year", $form_one_data->release_year) }}"
                              placeholder="Enter Release Year"
                              onkeyup="check_number(id)"

                            />
                            @if ($errors->has('release_year'))
                            <span class="text-danger">{{ $errors->first('release_year') }}</span>
                        @endif
                        <span id="span_release_year" class="text-danger"></span>
                          </div>

                        {{-- <div class="form-group col-md-6 pr-3">
                          <label
                            >Health Focus Area</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="focus_area"
                            value="{{ old("focus_area", $form_one_data->focus_area) }}"
                            placeholder="Enter Health Focus Area.. Max length 255 characters"
                            maxlength="255"
                            id="focus_area"
                            onkeyup="check_dataset(id)"
                          />
                          @if ($errors->has('focus_area'))
                          <span class="text-danger">{{ $errors->first('focus_area') }}</span>
                      @endif
                      <span id="span_focus_area" class="text-danger"></span>
                        </div> --}}
                      </div>

                      <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6 pr-3">
                            <label class="form-lable col-md-12"
                              >The Primary Purpose Of the Solution</label
                            >
                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" value="Academic(Research)" name="primary_purpose" {{ old("primary_purpose", $form_one_data->primary_purpose) == 'Academic(Research)' ? 'checked' : ''}} >
                                    <label class="form-check-label"
                                    >Academic (Research)</label>
                              </div>
                            </div>

                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" value="Operational" name="primary_purpose" {{ old("primary_purpose", $form_one_data->primary_purpose) == 'Operational' ? 'checked' : ''}} >
                                    <label class="form-check-label">Operational</label>
                              </div>
                            </div>
                            @if ($errors->has('primary_purpose'))
                               <span class="text-danger">{{ $errors->first('primary_purpose') }}</span>
                            @endif
                          </div>



                        <div class="form-group col-md-6 pr-3">
                          <label
                            >What is the Digital Health Intervention?</label
                          >
                          <!-- <input
                            type="text"
                            class="form-control"
                            name="system_challenges"
                            value="{{ old("system_challenges", $form_one_data->system_challenges) }}"
                            placeholder="Enter Health system challenges.. Max length 255 characters"
                            maxlength="255"
                            id="system_challenges"
                            onkeyup="check_dataset(id)"
                          /> -->
                          @if ($errors->has('system_challenges'))
                          <span class="text-danger">{{ $errors->first('system_challenges') }}</span>
                      @endif
                      <span id="span_system_challenges" class="text-danger"></span>
                        </div>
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
                            name="main_scope"
                            value="{{ old("main_scope", $form_one_data->main_scope) }}"
                            placeholder="Enter Main Scope/Overview of digital health Implementation"
                            id="main_scope"
                            onkeyup="check_dataset(id)"
                          />
                          @if ($errors->has('main_scope'))
                          <span class="text-danger">{{ $errors->first('main_scope') }}</span>
                      @endif
                      <span id="span_main_scope" class="text-danger"></span>

                        </div>
                      </div>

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
                              >What is the Health System Category? *</label>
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
                            <!-- <input
                              type="text"
                              class="form-control"
                              name="system_category"
                              value="{{ old("system_category", $form_one_data->system_category) }}"
                              placeholder="ICT system that delivers one or more of the Digital Health Interventions"
                              maxlength="255"
                              id="system_category"
                              onkeyup="check_dataset(id)"
                            /> -->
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
                          <label
                            >Proposed Solution (Details)</label
                          >
                        <!--   <input
                            type="text"
                            class="form-control"
                            name="proposed_solution"
                            value="{{ old('proposed_solution') }}"
                            placeholder="Enter Your Solution"
                          /> -->
                             <textarea class="form-control"  name="proposed_solution" rows="5" placeholder="Enter ..." maxlength="500" id="proposed_solution" onkeyup="check_textarea(id)">{{ old("proposed_solution", $form_one_data->proposed_solution) }}</textarea>
                          @if ($errors->has('proposed_solution'))
                             <span class="text-danger">{{ $errors->first('proposed_solution') }}</span>
                          @endif
                          <span id="span_proposed_solution" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >If existing solutions are available for the same
                            scope, rationale of the proposed solution (Attach
                            separate sheets if needed)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="rationale_of_proposed_solution"
                            value="{{ old("rationale_of_proposed_solution", $form_one_data->rationale_of_proposed_solution) }}"
                            placeholder="Enter Your Solution"
                            id="rationale_of_proposed_solution"
                            onkeyup="check_dataset(id)"

                          />
                          @if ($errors->has('rationale_of_proposed_solution'))
                          <span class="text-danger">{{ $errors->first('rationale_of_proposed_solution') }}</span>
                          @endif
                          <span id="span_rationale_of_proposed_solution" class="text-danger"></span>
                        </div>
                      </div>

                       @if (($allFiles['files']['proposedSolutionFile']))
                    <div class="form-row pl-3 pr-3 mb-3">
                        <div class="input-group col-md-5 pr-3">
                            <a href="{{ url('/FileDownload'.'/'.$allFiles['files']['proposedSolutionFile']. '/'. $allFiles['files']['proposedSolutionFilePath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Document </a>
                        </div>
                      </div>
                    @endif

                    <div class="form-row form-row pl-3 pr-3">
                        <div class="form-group col-md-5 pr-3">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="rationale_of_proposed_solution_file_new" id="rationale_of_proposed_solution_file">
                                <label class="custom-file-label" for="customFile">Choose proposed solution (.PDF or .docx files only, 5MB max file size)</label>
                              </div>
                            <div style="padding-top: 10px"><label id="clear_proposed_solution_file" class="btn btn-danger">Clear</label></div>
                            @if ($errors->has('rationale_of_proposed_solution_file_new'))
                               <span class="text-danger">{{ $errors->first('rationale_of_proposed_solution_file_new') }}</span>
                            @endif
                          </div>
                    </div>


                  <!--     <div class="form-row pl-3 pr-3 mb-3">
                        <div class="input-group col-md-5 pr-3">
                          <a href="{{ route('downloadfile', ['file_path' => 'public/'.$form_one_data->file_path.$form_one_data->file_name] ) }}" download="{{ $form_one_data->file_name }}">{{ $form_one_data->file_name }}</a>

                        </div>
                        @if ($errors->has('rationale_of_proposed_solution_file'))
                             <span class="text-danger">{{ $errors->first('rationale_of_proposed_solution_file') }}</span>
                          @endif
                      </div> -->

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >What other systems do you intended to interoperate with??</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="other_systems"
                            placeholder="Enter Your Answer"
                            value="{{ old("other_systems", $form_one_data->other_systems) }}"
                            id="other_systems"
                            onkeyup="check_dataset(id)"
                          />
                          @if ($errors->has('other_systems'))
                             <span class="text-danger">{{ $errors->first('other_systems') }}</span>
                          @endif
                          <span id="span_other_systems" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          ><u>Timeline of the Project</u></label
                        >
                        <div class="form-group col-md-4">
                          <label >Start Date</label>
                          <input
                            type="text"
                            class="form-control dates"
                            name="project_start_date"
                            value="{{ old("project_start_date", $form_one_data->project_start_date) }}"
                            placeholder="YYYY-MM-DD"

                          />
                          @if ($errors->has('project_start_date'))
                             <span class="text-danger">{{ $errors->first('project_start_date') }}</span>
                           @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Current Stage (Please select)</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
               <input type="radio" id="current_stage" value="Opportunity and Ideation" name="current_stage" {{ old("current_stage", $form_one_data->current_stage) == 'Opportunity and Ideation' ? 'checked' : ''}} >
                                <label class="form-check-label">1. Opportunity and Ideation</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Preparation and Completion" {{ old("current_stage", $form_one_data->current_stage) == 'Preparation and Completion' ? 'checked' : ''}} >
                                <label class="form-check-label">2. Preparation and Completion</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Analysis and Design" {{ old("current_stage", $form_one_data->current_stage) == 'Analysis and Design' ? 'checked' : ''}} >
                                <label class="form-check-label">3. Analysis and Design</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Implementation Planning" {{ old("current_stage", $form_one_data->current_stage) == 'Implementation Planning' ? 'checked' : ''}} >
                                <label class="form-check-label">4. Implementation Planning</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Developing or Adopting Solution" {{old("current_stage", $form_one_data->current_stage) == 'Developing or Adopting Solution' ? 'checked' : ''}} >
                                <label class="form-check-label">5. Developing or Adopting Solution</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Piloting and Evidence Generation" {{ old("current_stage", $form_one_data->current_stage) == 'Piloting and Evidence Generation' ? 'checked' : ''}} >
                                <label class="form-check-label">6. Piloting and Evidence Generation</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Package and Advocacy" {{old("current_stage", $form_one_data->current_stage) == 'Package and Advocacy' ? 'checked' : ''}} >
                                <label class="form-check-label">7. Package and Advocacy</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Deploying" {{old("current_stage", $form_one_data->current_stage) == 'Deploying' ? 'checked' : ''}} >
                                <label class="form-check-label">8. Deploying</label>
                          </div>
                      </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Scaling Up" {{old("current_stage", $form_one_data->current_stage) == 'Scaling Up' ? 'checked' : ''}} >
                                <label class="form-check-label">9. Scaling Up</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Handover or Complete" {{ old("current_stage", $form_one_data->current_stage) == 'Handover or Complete' ? 'checked' : ''}} >
                                <label class="form-check-label">10. Handover or Complete</label>
                          </div>
                        </div>
                        @if ($errors->has('current_stage'))
                           <span class="text-danger">{{ $errors->first('current_stage') }}</span>
                        @endif
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          ><u>Standards</u></label
                        >

                      </div>



                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Data Standards?</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="data_standards"
                            value="{{ old("data_standards", $form_one_data->data_standards) }}"
                            placeholder="Enter Your Answer"
                            id="data_standards"
                            onkeyup="check_dataset(id)"
                          />
                          @if ($errors->has('data_standards'))
                              <span class="text-danger">{{ $errors->first('data_standards') }}</span>
                          @endif
                          <span id="span_data_standards" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Security Standards?</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="security_standards"
                            value="{{ old("security_standards", $form_one_data->security_standards) }}"
                            placeholder="Enter Your Answer"
                            id="security_standards"
                            onkeyup="check_dataset(id)"

                          />
                          @if ($errors->has('security_standards'))
                              <span class="text-danger">{{ $errors->first('security_standards') }}</span>
                          @endif
                          <span id="span_security_standards" class="text-danger"></span>

                        </div>
                      </div>

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Proposed Implementation
                        </h2>
                    </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Places (category) of Implementation</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ old("implementation_place", $form_one_data->implementation_place) }}"
                            name="implementation_place"
                            placeholder="Enter Places (category) of Implementation"
                            id="implementation_place"
                          />
                          @if ($errors->has('implementation_place'))
                             <span class="text-danger">{{ $errors->first('implementation_place') }}</span>
                          @endif
                          <span id="span_implementation_place" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Ownership Details
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-5">
                          <label
                            >Ownership [Person(s) / Organisation(s)]</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="ownership"
                            value="{{ old("ownership", $form_one_data->ownership)  }}"
                            id="ownership"
                            placeholder="Enter Ownership [Person(s) / Organisation(s)]"
                            onkeyup="check_dataset(id)"


                          />
                          @if ($errors->has('ownership'))
                             <span class="text-danger">{{ $errors->first('ownership') }}</span>
                          @endif
                          <span id="span_ownership" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Owners Category</label
                        >
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="Local government" name="owners_category_01" {{ (($ownerCategories["OwnerCate"]['owners_category_01'] == 'Local government') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Local government</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="NGO" name="owners_category_02"  {{ (($ownerCategories["OwnerCate"]['owners_category_02'] == 'NGO') ? 'checked' : '') }}/>
                            <label class="form-check-label">NGO</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="Provincial Department of Health Services" name="owners_category_03"  {{ (($ownerCategories["OwnerCate"]['owners_category_03'] == 'Provincial Department of Health Services') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Provincial Department of Health Services</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="Private Organisation" name="owners_category_04"  {{ (($ownerCategories["OwnerCate"]['owners_category_04'] == 'Private Organisation') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Private Organisation</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox"  name="owners_category_other_check" id="owners_category_other_check"  {{ (($ownerCategories["OwnerCate"]['owners_category_05']) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Others</label
                            >
                          </div>
                        </div>
                      </div>


                      @if ($ownerCategories["OwnerCate"]['owners_category_05'])
                        <div class="form-row pl-3 pr-3" id="ownersCategoryOther" >
                            <div class="form-group col-md-5 pr-3">
                            <p
                                >Other (Please Specify)</p
                            >
                            <input
                                type="text"
                                class="form-control"
                                name="owners_category_05"
                                value="{{ $ownerCategories["OwnerCate"]['owners_category_05'] }}"
                                id="owners_category_05"
                                onkeyup="check_string(id)"
                            />
                            <span id="span_owners_category_05" class="text-danger"></span>
                            </div>
                        </div>
                      @else
                        <div class="form-row pl-3 pr-3" id="ownersCategoryOther" style="display: none">
                            <div class="form-group col-md-5 pr-3">
                            <p
                                >Other (Please Specify)</p
                            >
                            <input
                                type="text"
                                class="form-control"
                                name="owners_category_05"
                                placeholder="Enter Other Owner Category"
                                id="owners_category_05"
                                onkeyup="check_string(id)"
                            />
                            <span id="span_owners_category_05" class="text-danger"></span>
                            </div>
                        </div>

                      @endif

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Copyright Details
                        </h2>
                    </div>

                      <div class="form-row pl-3 pr-3 mb-3">
                        <label class="form-lable col-md-12"
                          >Licensing Type* (Please attach the licensing
                          document)</label>
                            @if (($allFiles['files']['licenFile']))
                            <div class="input-group col-md-5 pr-3">
                                <a href="{{ url('/FileDownload'.'/'.$allFiles['files']['licenFile']. '/'. $allFiles['files']['licenFilePath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Licensing Document </a>
                            </div>
                        @endif
                        </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="No Licensing" {{ old("licensing_type", $form_one_data->licensing_type) == 'No Licensing' ? 'checked' : ''}} >
                                <label class="form-check-label">No Licensing</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Commercial" {{old("licensing_type", $form_one_data->licensing_type) == 'Commercial' ? 'checked' : ''}} >
                                <label class="form-check-label">Commercial</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Freemium" {{old("licensing_type", $form_one_data->licensing_type) == 'Freemium' ? 'checked' : ''}} >
                                <label class="form-check-label">Freemium</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Public Domain" {{old("licensing_type", $form_one_data->licensing_type) == 'Public Domain' ? 'checked' : ''}} >
                                <label class="form-check-label">Public Domain</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Non-protective Free and Open Source Software" {{ old("licensing_type", $form_one_data->licensing_type) == 'Non-protective Free and Open Source Software' ? 'checked' : ''}} >
                                <label class="form-check-label">Non-protective Free and Open Source Software</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="protective Free and Open Source Software" {{old("licensing_type", $form_one_data->licensing_type) == 'protective Free and Open Source Software' ? 'checked' : ''}} >
                                <label class="form-check-label">Protective Free and Open Source Software</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Owned by an entity of GoSL" {{old("licensing_type", $form_one_data->licensing_type) == 'Owned by an entity of GoSL' ? 'checked' : ''}} >
                                <label class="form-check-label">Owned by an entity of GoSL</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        @if ($errors->has('licensing_type'))
                            <span class="text-danger">{{ $errors->first('licensing_type') }}</span>
                        @endif
                      </div>

                      <div class="form-row form-row pl-3 pr-3" id="licensing_new_file">
                        <div class="form-group col-md-5 pr-3">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="licensing_type_file_new" id="licensing_type_file">
                                <label class="custom-file-label" for="customFile">Choose Licensing Type (.PDF or .docx files only, 5MB max file size)</label>
                              </div>
                            <div style="padding-top: 10px"><label id="clear_licensing_type_file" class="btn btn-danger">Clear</label></div>
                            @if ($errors->has('licensing_type_file_new'))
                               <span class="text-danger">{{ $errors->first('licensing_type_file_new') }}</span>
                            @endif
                          </div>
                    </div>


                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; User Category
                        </h2>
                    </div>


                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Front User Category of the Proposing System</label
                        >
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_01" value="Medical Administrators" {{ (($userCategories["UserCate"]['user_category_01'] == 'Medical Administrators') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Medical Administrators</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_02" value="Clinicians" {{ (($userCategories["UserCate"]['user_category_02'] == 'Clinicians') ? 'checked' : '') }}/>
                            <label class="form-check-label">Clinicians</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_03" value="Nurses" {{ (($userCategories["UserCate"]['user_category_03'] == 'Nurses') ? 'checked' : '') }}/>
                            <label class="form-check-label">Nurses</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_04" value="Paramedical professions supplementary to medicine" {{ (($userCategories["UserCate"]['user_category_04'] == 'Paramedical professions supplementary to medicine') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Paramedical professions supplementary to
                              medicine</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox"  name="user_category_other_check" id="user_category_other_check"  {{ (( $userCategories["UserCate"]['user_category_05']) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Others</label
                            >
                          </div>
                        </div>
                      </div>

                      @if ( $userCategories["UserCate"]['user_category_05'])
                      <div class="form-row pl-3 pr-3" id="userCategoryOther" style="">
                        <div class="form-group col-md-5 pr-3">
                          <p
                            >Other (Please Specify)</p
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="user_category_05"
                            value="{{ $userCategories["UserCate"]['user_category_05'] }}"
                            id="user_category_05"
                            onkeyup="check_string(id)"  />
                            <span id="span_user_category_05" class="text-danger"></span>
                        </div>
                      </div>
                      @else
                      <div class="form-row pl-3 pr-3" id="userCategoryOther" style="display: none">
                        <div class="form-group col-md-5 pr-3">
                          <p
                            >Other (Please Specify)</p
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="user_category_05"
                            placeholder="Enter Other User Category"
                            id="user_category_05"
                            onkeyup="check_string(id)"
                          />
                          <span id="span_user_category_05" class="text-danger"></span>
                        </div>
                      </div>
                      @endif

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Deliverables
                        </h2>
                    </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Deliverables (Can select more than one)</label
                        >

                          <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_01" value="Executable software" {{ (($deliverables["deliverable"]['deliverables_01'] == 'Executable software') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Executable software</label
                            >
                          </div>
                        </div>
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_02" value="Licences" {{ (($deliverables["deliverable"]['deliverables_02'] == 'Licences') ? 'checked' : '') }}/>
                            <label class="form-check-label">Licences</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_03" value="User Manual (for front end uses)" {{ (($deliverables["deliverable"]['deliverables_03'] == 'User Manual (for front end uses)') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >User Manual (for front end uses)</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_04" value="Development Guide" {{ (($deliverables["deliverable"]['deliverables_04'] == 'Development Guide') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Development Guide</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_05" value="Technical Manual" {{ (($deliverables["deliverable"]['deliverables_05'] == 'Technical Manual') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Technical Manual</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_06" value="Sustainability Plan" {{ (($deliverables["deliverable"]['deliverables_06'] == 'Sustainability Plan') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Sustainability Plan</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_07" value="Source Code"  {{ (($deliverables["deliverable"]['deliverables_07'] == 'Source Code') ? 'checked' : '') }}/>
                            <label class="form-check-label">Source Code</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Please provide a link to code documentation
                            (optional)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="code_link"
                            value="{{ old("code_link", $form_one_data->code_link) }}"
                            placeholder="Enter Link to Code Documentation"
                            id="code_link"
                            onkeyup="check_url(id)"
                          />
                          @if ($errors->has('code_link'))
                              <span class="text-danger">{{ $errors->first('code_link') }}</span>
                          @endif
                          <span id="span_code_link" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Please provide a link to a demo of the solution
                            (Optional)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="demo_link"
                            value="{{ old("demo_link", $form_one_data->demo_link) }}"
                            placeholder="Enter link to a demo of the solution"
                            id="demo_link"
                            onkeyup="check_url(id)"
                          />
                          @if ($errors->has('demo_link'))
                             <span class="text-danger">{{ $errors->first('demo_link') }}</span>
                          @endif
                          <span id="span_demo_link" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Please provide a link to the solution wiki page
                            (Optional)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="wiki_link"
                            value="{{ old("wiki_link", $form_one_data->wiki_link) }}"
                            placeholder="Enter link to the solution wiki page"
                            id="wiki_link"
                            onkeyup="check_url(id)"

                          />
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
                        <label class="form-lable col-md-12"
                          >Nature of the Development</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Bespoke" {{old("development_nature", $form_one_data->development_nature) == 'Bespoke' ? 'checked' : ''}} >
                                <label class="form-check-label">Bespoke</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Off_the_shelf" {{old("development_nature", $form_one_data->development_nature) == 'Off_the_shelf' ? 'checked' : ''}} >
                                <label class="form-check-label">Off the shelf</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Customised" {{old("development_nature", $form_one_data->development_nature) == 'Customised' ? 'checked' : ''}} >
                                <label class="form-check-label">Customised</label>
                          </div>
                        </div>
                        @if ($errors->has('development_nature'))
                            <span class="text-danger">{{ $errors->first('development_nature') }}</span>
                        @endif
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Nature of the Software</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Stand-alone" {{old("software_nature", $form_one_data->software_nature) == 'Stand-alone' ? 'checked' : ''}} >
                                <label class="form-check-label">Stand-alone</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Web-based" {{old("software_nature", $form_one_data->software_nature) == 'Web-based' ? 'checked' : ''}} >
                                <label class="form-check-label">Web-based</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Predominantly Mobile-based" {{old("software_nature", $form_one_data->software_nature) == 'Predominantly Mobile-based' ? 'checked' : ''}} >
                                <label class="form-check-label">Predominantly Mobile-based</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Mixed" {{old("software_nature", $form_one_data->software_nature) == 'Mixed' ? 'checked' : ''}} >
                                <label class="form-check-label">Mixed</label>
                          </div>
                        </div>
                        @if ($errors->has('software_nature'))
                            <span class="text-danger">{{ $errors->first('software_nature') }}</span>
                        @endif
                      </div>

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Funding Details
                        </h2>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Funding Source (Can select more than one)</label
                        >
                        <div class="form-group col-md-4">
                            <div class="form-check">
                              <input class="form-check-input" type="checkbox" name="funding_source_01" value="GoSL" {{ (($funding_sources["source"]['funding_source_01'] == 'GoSL') ? 'checked' : '') }} />
                              <label class="form-check-label">GoSL</label>
                            </div>
                          </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_02" value="UN body" {{ (($funding_sources["source"]['funding_source_02'] == 'UN body') ? 'checked' : '') }} />
                            <label class="form-check-label">UN body</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_03" value="Private institute" {{ (($funding_sources["source"]['funding_source_03'] == 'Private institute') ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Private institute</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_04" value="Other" {{ (($funding_sources["source"]['funding_source_04'] == 'Other') ? 'checked' : '') }}/>
                            <label class="form-check-label">Other</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6">
                            <label
                              >Approximate Cost Of Development</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              value="{{ old("development_cost", $form_one_data->development_cost)}}"
                              name="development_cost"
                              id="development_cost"
                              pattern="[0-9.,]+"
                              data-type="number"
                              placeholder="Enter Approximate cost of development"

                            />
                            @if ($errors->has('development_cost'))
                               <span class="text-danger">{{ $errors->first('development_cost') }}</span>
                            @endif
                          </div>

                         <div class="form-group col-md-6 pr-3">
                            <label
                              >Conflicts Of Interests</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              value="{{ old("conflicts", $form_one_data->conflicts) }}"
                              name="conflicts"
                              placeholder="Enter Conflicts of interests"

                            />
                            @if ($errors->has('conflicts'))
                               <span class="text-danger">{{ $errors->first('conflicts') }}</span>
                            @endif
                          </div>


                      </div>

                      {{-- <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          ><u>Reusability Support</u></label
                        >
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Implementation Mechanism/Support: 🛈 (Please provide
                            details on the Implementation mechanism)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ old("implementation_mechanism", $form_one_data->implementation_mechanism)}}"
                            name="implementation_mechanism"
                            placeholder="Enter Implementation mechanism/support"
                            id="implementation_mechanism"
                            onkeyup="check_dataset(id)"
                          />
                          @if ($errors->has('implementation_mechanism'))
                              <span class="text-danger">{{ $errors->first('implementation_mechanism') }}</span>
                          @endif
                          <span id="span_implementation_mechanism" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Training Support: 🛈 (Please provide details on the
                            training)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="training_support"
                            value="{{ old("training_support", $form_one_data->training_support) }}"
                            placeholder="Enter Training support"
                            id="training_support"
                            onkeyup="check_dataset(id)"

                          />
                          @if ($errors->has('training_support'))
                             <span class="text-danger">{{ $errors->first('training_support') }}</span>
                          @endif
                          <span id="span_training_support" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Investment Partner</label>
                          <input
                            type="text"
                            class="form-control"
                            name="investment_partner"
                            value="{{old("investment_partner", $form_one_data->investment_partner) }}"
                            placeholder="Enter Investment Partner"
                            id="investment_partner"
                            onkeyup="check_string(id)"
                          />
                          @if ($errors->has('investment_partner'))
                              <span class="text-danger">{{ $errors->first('investment_partner') }}</span>
                          @endif
                          <span id="span_investment_partner" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Investment Partner Contact Number</label
                          >
                          <input
                          type="tel"
                            pattern="[0-9]{10}"
                            class="form-control"
                            name="investor_contact"
                            value="{{ old("investor_contact", $form_one_data->investor_contact) }}"
                               placeholder="0771234567 (10 Digits Only)"
                               maxlength="10"

                          />
                          @if ($errors->has('investor_contact'))
                             <span class="text-danger">{{ $errors->first('investor_contact') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Investment Partner Email</label
                          >
                          <input
                            type="email"
                            class="form-control"
                            name="investor_email"
                            value="{{ old("investor_email", $form_one_data->investor_email) }}"
                            placeholder="Enter Investment Partner email"
                            id="investor_email"
                            onkeyup="check_email(id)"

                          />
                          @if ($errors->has('investor_email'))
                             <span class="text-danger">{{ $errors->first('investor_email') }}</span>
                          @endif
                          <span id="span_investor_email" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Implementing Partner</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="implementing_partner"
                            value="{{ old("implementing_partner", $form_one_data->implementing_partner) }}"
                            placeholder="Enter Implementing Partner"
                            id="implementing_partner"
                            onkeyup="check_string(id)"
                          />
                          @if ($errors->has('implementing_partner'))
                             <span class="text-danger">{{ $errors->first('implementing_partner') }}</span>
                          @endif
                          <span id="span_implementing_partner" class="text-danger"></span>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Implementing Partner Contact Number</label
                          >
                          <input
                             type="tel"
                            pattern="[0-9]{10}"
                            class="form-control"
                            name="implementor_contact"
                            value="{{ old("implementor_contact", $form_one_data->implementor_contact) }}"
                              placeholder="0771234567 (10 Digits Only)"
                              maxlength="10"

                          />
                          @if ($errors->has('implementor_contact'))
                             <span class="text-danger">{{ $errors->first('implementor_contact') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Implementing Partner Contact Email</label
                          >
                          <input
                            type="email"
                            class="form-control"
                            name="implementor_email"
                            value="{{ old("implementor_email", $form_one_data->implementor_email) }}"
                            placeholder="Enter Implementing Partner contact email"
                            id="implementor_email"
                            onkeyup="check_email(id)"

                          />
                          @if ($errors->has('implementor_email'))
                             <span class="text-danger">{{ $errors->first('implementor_email') }}</span>
                          @endif
                          <span id="span_implementor_email" class="text-danger"></span>
                        </div>
                      </div> --}}

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Signatures of the Applicant/ Applicants
                        </h2>
                    </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label >Signatures of the Applicant/ Applicants</label>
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
                              <label>This application is filled by {{ $form_one_data->applicant_name }}  ( {{ $form_one_data->applicant_designation }} ) of {{ $form_one_data->institution_name }} *</label>

                            @if ($errors->has('user_agree'))
                                <span class="text-danger">You need to accept the agreement</span>
                            @endif


                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Applicant Details</u></label>
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Name of the Applicant *</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="applicant_name"
                            value="{{ old("applicant_name",$form_one_data->applicant_name) }}"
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
                            >Contact Email *</label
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
                            >Date *</label
                          >
                          <input
                            type="text"
                            class="form-control dates"
                            name="date"
                            placeholder="YYYY-MM-DD"
                            value="{{old("date", $form_one_data->date) }}"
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

                        </div>
                          <div class="form-group col-md-6 pr-3">
                          <label> Comments </label
                          >
                          <textarea class="form-control"  readonly name="comments_of_head" rows="9" placeholder="Enter Your Comments">{{$form_one_data->comment }}</textarea>
                          @if ($errors->has('comments_of_head'))
                             <span class="text-danger">{{ $errors->first('comments_of_head') }}</span>
                          @endif
                        </div>


                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Name *</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="name_of_head"
                            value="{{ $form_one_data->name_of_head }}"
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
                            >Institution Head Status Update Date *</label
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
                   <?php      } else if($form_one_data->status == 2){ ?>
 <h3><span class="badge badge-danger">Rejected</span></h3>

                         <?php }else if($form_one_data->status == 3) {
        ?><h3><span class="badge badge-warning">Reverted</span></h3><?php
                         } else {
        ?><h3><span class="badge badge-warning">Reverted</span></h3><?php
                           }  ?>
                       </div>








                   </div>

                   <div class="form-row pl-3 pr-3">
                    <label class="form-lable col-md-12"><u>MoH Verification</u></label>
                    <div class="form-group col-md-6 pr-3">
                      <label
                        >MOH Status Update Date *</label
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
                      disabled

                    />
                      @endif
                      @if ($errors->has('moh_updated'))
                          <span class="text-danger">{{ $errors->first('moh_updated') }}</span>
                      @endif
                    </div>

                   <div class=" form-group col-md-6 pr-3 pl-3 pb-3">
                     <label for="exampleSelectBorder" >MOH Status</label>
                    <?php if($form_one_data->moh_status == 1) { ?>
                   <h3><span class="badge badge-success">Approved</span></h3>
               <?php      } else if($form_one_data->moh_status == 2) { ?>
                  <h3><span class="badge badge-danger">Rejected</span></h3>
                     <?php }else if($form_one_data->moh_status == 3) {
                       ?><h3><span class="badge badge-warning">Reverted</span></h3><?php
                     } else {
                       ?><h3><span class="badge badge-warning">Pending</span></h3><?php
                       }  ?>
                   </div>


                </div>
                    <div class="card-footer">
                        <button type="submit" id="submitbtn" class="btn btn-primary">Update Form</button> &nbsp;
                        <a href="#" class="btn btn-secondary">Cancel</a>
                        <div class="row pl-2 pr-3">
                            <span id="span_submit_btn" class="text-danger"></span>
                          </div>
                    </div>
                  </form>

                </div>

        </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  @include('admin_layout.footer')
  <script>

$(document).ready(function () {

     $("input[name=licensing_type]").change(function(){

        if($("#licensing_type").is(':checked')){
            $("#licensing_new_file").hide();
        }else{
            $("#licensing_new_file").show();
        }
    });

     $("#release_year").datepicker({
     format: "yyyy",
     viewMode: "years",
     minViewMode: "years",
     autoclose:true
  });


     $(".dates").datepicker({
     format: 'yyyy-mm-dd',
     autoclose:true
  });


    $('#clear_proposed_solution_file').click(function (){
        $('#rationale_of_proposed_solution_file').val('');

        $('#rationale_of_proposed_solution_file').next('.custom-file-label').html('Choose proposed solution (.PDF or .docx files only, 5MB max file size)' );
    });

    $('#clear_licensing_type_file').click(function (){
        $('#licensing_type_file').val('');

        $('#licensing_type_file').next('.custom-file-label').html('Choose Licensing Type (.PDF or .docx files only, 5MB max file size)' );

    });

 });

    var sig = $('#sig').signature({syncField: '#signature', syncFormat: 'PNG'});
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature").val('');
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

$(document).ready(function() {
    $('.form-control').on('input', function() {
        var inputField = $(this);
        var validationMessage = inputField.siblings('.text-danger'); // Assuming the validation message element is a sibling

        // Hide the validation message
        validationMessage.hide();
    });
});

</script>




