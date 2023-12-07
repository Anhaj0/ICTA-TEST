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
              //  header("refresh:3;url=/load_applications_two");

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
                      Systems Form 02
                    </h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->

                  <form id="developer" action={{ route('form.form_two_approval_moh') }} method="POST" enctype="multipart/form-data">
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
                            id="y_coordina"
                            value="{{ $form_one_data->Latitude }}"
                            placeholder="Enter Latitude"
                            name="lat"
                            readonly
                          />
                        </div>

                         <div class="form-group col-md-6 pr-3">
                          <label
                            > (Address) *</label
                          >

                          <input type="text" class="form-control" value="{{ $form_one_data->institution_location }}" name="institution_location" readonly/>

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

                            />
                              @if ($errors->has('no_of_workers'))
                                  <span class="text-danger">{{ $errors->first('no_of_workers') }}</span>
                              @endif
                          </div>

                          <div class="form-group col-md-3 pr-3">
                            <label
                              >Facilities of the Institution</label
                            >
                            <input
                              type="number"
                              class="form-control"
                              value="{{ old("no_of_facilities", $form_one_data->no_of_facilities) }}"
                              name="no_of_facilities"

                            />
                              @if ($errors->has('no_of_facilities'))
                                  <span class="text-danger">{{ $errors->first('no_of_facilities') }}</span>
                              @endif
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
                            value="{{ old("focus_area", $form_one_data->focus_area)}}"
                            name="focus_area"

                          />
                            @if ($errors->has('focus_area'))
                                <span class="text-danger">{{ $errors->first('focus_area') }}</span>
                            @endif

                        </div> --}}
                      </div>

                      <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6 pr-3">
                            <label class="form-lable col-md-12"
                              >The Primary Purpose Of the Solution</label
                            >
                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" name="primary_purpose" value="Academic(Research)" {{( old("primary_purpose", $form_one_data->primary_purpose) == 'Academic(Research)') ? 'checked' : ''}}>
                                    <label class="form-check-label"
                                    >Academic (Research)</label>
                              </div>
                            </div>

                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" name="primary_purpose" value="Operational" {{(old("primary_purpose", $form_one_data->primary_purpose) == 'Operational') ? 'checked' : ''}}>
                                    <label class="form-check-label">Operational</label>
                              </div>
                            </div>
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
                            value="{{ old("main_scope", $form_one_data->main_scope) }}"
                            name="main_scope"

                          />
                            @if ($errors->has('main_scope'))
                                <span class="text-danger">{{ $errors->first('main_scope') }}</span>
                            @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>What is the Key Health System Challenge addressed by the Digital Health Intervention.?</label>
                            <select class="form-control" name="system_challenges" id="system_challenges">
                                <option value="" style="font-weight: bold; color: rgb(0, 110, 255);">Need or problem to be addressed</option>

                                @php $topic1 = false; $topic2 = false;$topic3 = false;$topic4 = false; $topic5 = false; $topic6 = false;$topic7 = false;$topic8 = false; @endphp

                                @foreach($health_system_challenge as $system_challenges)

                                    @if ($system_challenges->topic == '1')
                                        @if (!$topic1)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">1.Information</option>
                                            @php $topic1 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->system_challenges == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '2' )
                                        @if (!$topic2)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">2.Availability</option>
                                            @php $topic2 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->system_challenges == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '3' )
                                        @if (!$topic3)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">3.Quality</option>
                                            @php $topic3 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->system_challenges == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '4' )
                                        @if (!$topic4)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">4.Acceptability</option>
                                            @php $topic4 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->system_challenges == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '5' )
                                        @if (!$topic5)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">5.Utilization</option>
                                            @php $topic5 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->system_challenges == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '6' )
                                        @if (!$topic6)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">6.Efficiency</option>
                                            @php $topic6 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->system_challenges == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '7' )
                                        @if (!$topic7)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">7.Cost</option>
                                            @php $topic7 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->system_challenges == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
                                        </option>
                                    @elseif ($system_challenges->topic == '8' )
                                        @if (!$topic8)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">8.Accountability</option>
                                            @php $topic8 = true; @endphp
                                        @endif
                                            <option value="{{ $system_challenges->discription }}"
                                            {{ (old('proposal_intervention') == $system_challenges->discription || $form_one_data->system_challenges == $system_challenges->discription) ? 'selected' : '' }}>
                                            {{ $system_challenges->discription }}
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
                            <label>What is the Digital Health Intervention?</label>
                            <select class="form-control" name="proposal_intervention" id="proposal_intervention" >
                                <option value="">Select Digital Health Interventions</option>

                                @php $topic1 = false; $topic2 = false;$topic3 = false;$topic4 = false; @endphp

                                @foreach($digital_health_interventions as $intervention)

                                    @if ($intervention->topic == '1')
                                        @if (!$topic1)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">1.0 CLIENTS</option>
                                            @php $topic1 = true; @endphp
                                        @endif
                                        <option value="{{ $intervention->discription }}"
                                            {{ (old('system_challenges') == $intervention->discription || $form_one_data->proposal_intervention == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
                                    @elseif ($intervention->topic == '2' )
                                        @if (!$topic2)
                                        <option disabled="disabled" style="font-weight: bold; color: red;">2.0 HEALTHCARE PROVIDERS</option>
                                            @php $topic2 = true; @endphp
                                        @endif
                                           <option value="{{ $intervention->discription }}"
                                            {{ (old('system_challenges') == $intervention->discription || $form_one_data->proposal_intervention == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
                                    @elseif ($intervention->topic == '3' )
                                        @if (!$topic3)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">3.0 HEALTH STSTEM MANAGERS</option>
                                            @php $topic3 = true; @endphp
                                        @endif
                                           <option value="{{ $intervention->discription }}"
                                            {{ (old('system_challenges') == $intervention->discription || $form_one_data->proposal_intervention == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
                                    @elseif ($intervention->topic == '4' )
                                        @if (!$topic4)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">4.0 DATA SERVICES</option>
                                            @php $topic4 = true; @endphp
                                        @endif
                                           <option value="{{ $intervention->discription }}"
                                            {{ (old('system_challenges') == $intervention->discription || $form_one_data->proposal_intervention == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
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
                            <label>What is the Health System Category? *</label>
                           <!--  <input
                               type="text"
                               class="form-control"
                               value="{{ old("system_category", $form_one_data->system_category) }}"
                               name="system_category"

                            /> -->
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
                             <textarea class="form-control" name="proposed_solution" rows="5"  >{{ old("proposed_solution", $form_one_data->proposed_solution) }}</textarea>
                            @if ($errors->has('proposed_solution'))
                                <span class="text-danger">{{ $errors->first('proposed_solution') }}</span>
                            @endif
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
                            value="{{ old("rationale_of_proposed_solution", $form_one_data->rationale_of_proposed_solution) }}"
                            name="rationale_of_proposed_solution"

                          />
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

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >What other systems do you intended to interoperate with??</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{old("other_systems", $form_one_data->other_systems) }}"
                            name="other_systems"

                          />
                            @if ($errors->has('other_systems'))
                                <span class="text-danger">{{ $errors->first('other_systems') }}</span>
                            @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          ><u>Timeline of the project</u></label
                        >
                        <div class="form-group col-md-4">
                          <label >Start date</label>
                          <input
                            type="text"
                            class="form-control dates"
                            value="{{ old("project_start_date", $form_one_data->project_start_date) }}"
                            name="project_start_date"

                          />
                            @if ($errors->has('project_start_date'))
                                <span class="text-danger">{{ $errors->first('project_start_date') }}</span>
                            @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Current stage (Please select)</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
               <input type="radio" id="current_stage" value="Opportunity and Ideation" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Opportunity and Ideation') ? 'checked' : ''}}>
                                <label class="form-check-label">1. Opportunity and Ideation</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Preparation and Completion" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Preparation and Completion') ? 'checked' : ''}}>
                                <label class="form-check-label">2. Preparation and Completion</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Analysis and Design" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Analysis and Design') ? 'checked' : ''}}>
                                <label class="form-check-label">3. Analysis and Design</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Implementation Planning" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Implementation Planning') ? 'checked' : ''}}>
                                <label class="form-check-label">4. Implementation Planning</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Developing or Adopting Solution" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Developing or Adopting Solution') ? 'checked' : ''}}>
                                <label class="form-check-label">5. Developing or Adopting Solution</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" value="Piloting and Evidence Generation" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Piloting and Evidence Generation') ? 'checked' : ''}}>
                                <label class="form-check-label">6. Piloting and Evidence Generation</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" value="Package and Advocacy" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Package and Advocacy') ? 'checked' : ''}}>
                                <label class="form-check-label">7. Package and Advocacy</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Deploying" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Deploying') ? 'checked' : ''}}>
                                <label class="form-check-label">8. Deploying</label>
                          </div>
                      </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Scaling Up" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Scaling Up') ? 'checked' : ''}}>
                                <label class="form-check-label">9. Scaling Up</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Handover or Complete" name="current_stage" {{(old("current_stage", $form_one_data->current_stage) == 'Handover or Complete') ? 'checked' : ''}}>
                                <label class="form-check-label">10. Handover or Complete</label>
                          </div>
                        </div>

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

                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Security Standards?</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ old("security_standards", $form_one_data->security_standards) }}"
                            name="security_standards"

                          />
                            @if ($errors->has('security_standards'))
                                <span class="text-danger">{{ $errors->first('security_standards') }}</span>
                            @endif
                        </div>
                      </div>

                       <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Technical and the interoperability standards</label>
                            <textarea class="form-control" maxlength="500" name="interoperability_standards" rows="5"
                          placeholder="Technical and the interoperability standards ... max length 500 characters" id="interoperability_standards" onkeyup="check_textarea(id)">{{$form_one_data->interoperability_standards }}</textarea>
                            @if ($errors->has('interoperability_standards'))
                                <span class="text-danger">{{ $errors->first('interoperability_standards') }}</span>
                            @endif
                          <span id="span_interoperability_standards" class="text-danger"></span>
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

                          />
                            @if ($errors->has('implementation_place'))
                                <span class="text-danger">{{ $errors->first('implementation_place') }}</span>
                            @endif

                        </div>
                      </div>

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Details of piloting
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6 pr-3">
                            <label
                              >Institutions where the system is piloted</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              name="piloted_institution"
                              value="{{old("piloted_institution", $form_one_data->piloted_institution) }}"
                              placeholder="Enter Institutions"

                            />
                            @if ($errors->has('piloted_institution'))
                               <span class="text-danger">{{ $errors->first('piloted_institution') }}</span>
                            @endif
                          </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Duration</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="piloting_duration"
                            value="{{ old("piloting_duration", $form_one_data->piloting_duration) }}"
                            placeholder="Enter Principal Duration"

                          />
                          @if ($errors->has('piloting_duration'))
                             <span class="text-danger">{{ $errors->first('piloting_duration') }}</span>
                          @endif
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
                            value="{{ old("ownership", $form_one_data->ownership) }}"
                            name="ownership"
                            placeholder="Enter Ownership [Person(s) / Organisation(s)]"
                            onkeyup="check_dataset(id)"
                            />
                            @if ($errors->has('ownership'))
                                <span class="text-danger">{{ $errors->first('ownership') }}</span>
                            @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Owners Category</label
                        >
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="Local government" name="owners_category_01"  {{ (($ownerCategories["OwnerCate"]['owners_category_01'] == 'Local government') ? 'checked' : '') }}/>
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
                            <input class="form-check-input" type="checkbox" name="owners_category_other_check" id="owners_category_other_check" {{ (($ownerCategories["OwnerCate"]['owners_category_05']) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Others</label
                            >
                          </div>
                        </div>
                      </div>


                      @if ($ownerCategories["OwnerCate"]['owners_category_05'])
                      <div class="form-row pl-3 pr-3" id="ownersCategoryOther">
                        <div class="form-group col-md-5 pr-3">
                          <p
                            >Other (Please Specify)</p
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="owners_category_05"
                            value="{{ $ownerCategories["OwnerCate"]['owners_category_05'] }}"

                          />
                            @if ($errors->has('owners_category_05'))
                                <span class="text-danger">{{ $errors->first('owners_category_05') }}</span>
                            @endif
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
                          >Licensing Type * :</label
                        >
                           @if (($allFiles['files']['licenFile']))
                            <div class="input-group col-md-5 pr-3">
                                <a href="{{ url('/FileDownload'.'/'.$allFiles['files']['licenFile']. '/'. $allFiles['files']['licenFilePath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Licensing Document </a>
                            </div>
                        @endif
                       <!--  <div class="input-group col-md-5 pr-3">
                          <input type="file" id="licensing_type_file" name="licensing_type_file" class="form-control" style="display:"/>
                        </div> -->
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type"  value="No Licensing" name="licensing_type" {{(old("licensing_type", $form_one_data->licensing_type) == 'No Licensing') ? 'checked' : ''}}>
                                <label class="form-check-label">No Licensing</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type"  value="Commercial" name="licensing_type" {{(old("licensing_type", $form_one_data->licensing_type) == 'Commercial') ? 'checked' : ''}}>
                                <label class="form-check-label">Commercial</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type"  value="Freemium" name="licensing_type" {{(old("licensing_type", $form_one_data->licensing_type) == 'Freemium') ? 'checked' : ''}}>
                                <label class="form-check-label">Freemium</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type"  value="Public Domain" name="licensing_type" {{(old("licensing_type", $form_one_data->licensing_type) == 'Public Domain') ? 'checked' : ''}}>
                                <label class="form-check-label">Public Domain</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type"  value="Non-protective Free and Open Source Software" name="licensing_type" {{(old("licensing_type", $form_one_data->licensing_type) == 'Non-protective Free and Open Source Software') ? 'checked' : ''}}>
                                <label class="form-check-label">Non-protective Free and Open Source Software</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type"  value="protective Free and Open Source Software" name="licensing_type" {{(old("licensing_type", $form_one_data->licensing_type) == 'protective Free and Open Source Software') ? 'checked' : ''}}>
                                <label class="form-check-label">Protective Free and Open Source Software</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type"  value="Owned by an entity of GoSL" name="licensing_type" {{(old("licensing_type", $form_one_data->licensing_type) == 'Owned by an entity of GoSL') ? 'checked' : ''}}>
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

                        <div class="form-row pl-3 pr-3 pt-2">
                            <label class="form-lable col-md-12"
                              >Front user category of the proposing system</label
                            >
                            <div class="form-group col-md-4">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="user_category_01" value="Medical Administrators" {{ (($userCategories["UserCate"]['user_category_01'] == 'Medical Administrators') ? 'checked' : '') }} />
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
                                <input class="form-check-input" type="checkbox" name="user_category_04" value="Paramedical professions supplementary to medicine" {{ (($userCategories["UserCate"]['user_category_05']) ? 'checked' : '') }}/>
                                <label class="form-check-label"
                                  >Other</label
                                >
                              </div>
                            </div>
                          </div>

                          @if ($userCategories["UserCate"]['user_category_05'])

                          <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-5 pr-3">
                              <p
                                >Other (Please Specify)</p
                              >
                              <input
                                type="text"
                                class="form-control"
                                name="user_category_05"
                                value="{{ $userCategories["UserCate"]['user_category_05'] }}"

                              />
                                @if ($errors->has('user_category_05'))
                                    <span class="text-danger">{{ $errors->first('user_category_05') }}</span>
                                @endif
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
                                <input class="form-check-input" type="checkbox" name="deliverables_07" value="Source Code" {{ (($deliverables["deliverable"]['deliverables_07'] == 'Source Code') ? 'checked' : '') }}/>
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
                                value="{{ old("code_link", $form_one_data->code_link) }}"
                                name="code_link"
                                placeholder="Enter Link to Code Documentation"
                                onkeyup="check_url(id)"

                              />
                                @if ($errors->has('code_link'))
                                    <span class="text-danger">{{ $errors->first('code_link') }}</span>
                                @endif
                            </div>

                            <div class="form-group col-md-6 pr-3">
                              <label
                                >Please provide a link to a demo of the solution
                                (Optional)</label
                              >
                              <input
                                type="text"
                                class="form-control"
                                value="{{ old("demo_link", $form_one_data->demo_link) }}"
                                name="demo_link"
                                placeholder="Enter link to a demo of the solution"
                                onkeyup="check_url(id)"

                              />
                                @if ($errors->has('demo_link'))
                                    <span class="text-danger">{{ $errors->first('demo_link') }}</span>
                                @endif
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
                                value="{{ old("wiki_link", $form_one_data->wiki_link) }}"
                                name="wiki_link"
                                placeholder="Enter link to the solution wiki page"
                                onkeyup="check_url(id)"

                              />
                                @if ($errors->has('wiki_link'))
                                    <span class="text-danger">{{ $errors->first('wiki_link') }}</span>
                                @endif
                            </div>
                          </div>

                          <div class="card-header header-padding">
                            <h2 class="card-title">
                                &nbsp; Technical Details
                            </h2>
                        </div>

                        <div class="form-row pl-3 pr-3">

                            <label class="form-lable col-md-12"
                              >Nature of the development</label
                            >
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="development_nature"  value="Bespoke" name="development_nature" {{(old("development_nature", $form_one_data->development_nature) == 'Bespoke') ? 'checked' : ''}}>
                                    <label class="form-check-label">Bespoke</label>
                              </div>
                            </div>
                          </div>

                          <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="development_nature"  value="Off_the_shelf" name="development_nature" {{(old("development_nature", $form_one_data->development_nature) == 'Off_the_shelf') ? 'checked' : ''}}>
                                    <label class="form-check-label">Off the shelf</label>
                              </div>
                            </div>
                          </div>

                          <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="development_nature"  value="Customised" name="development_nature" {{(old("development_nature", $form_one_data->development_nature) == 'Customised') ? 'checked' : ''}}>
                                    <label class="form-check-label">Customised</label>
                              </div>
                            </div>
                          </div>

                          <div class="form-row pl-3 pr-3">
                            <label class="form-lable col-md-12"
                              >Nature of the software</label
                            >
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="software_nature" value="Stand-alone" name="software_nature" {{(old("software_nature", $form_one_data->software_nature) == 'Stand-alone') ? 'checked' : ''}}>
                                    <label class="form-check-label">Stand-alone</label>
                              </div>
                            </div>

                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="software_nature" value="Web-based" name="software_nature" {{(old("software_nature", $form_one_data->software_nature) == 'Web-based') ? 'checked' : ''}}>
                                    <label class="form-check-label">Web-based</label>
                              </div>
                            </div>
                          </div>

                          <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="software_nature" value="Predominantly Mobile-based" name="software_nature" {{(old("software_nature", $form_one_data->software_nature) == 'Predominantly Mobile-based') ? 'checked' : ''}}>
                                    <label class="form-check-label">Predominantly Mobile-based</label>
                              </div>
                            </div>

                            <div class="form-group col-md-4">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="software_nature" value="Mixed" name="software_nature" {{(old("software_nature", $form_one_data->software_nature) == 'Mixed') ? 'checked' : ''}}>
                                    <label class="form-check-label">Mixed</label>
                              </div>
                            </div>
                          </div>

                          <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-6 pr-3">
                              <label
                                >Software Architecture:</label>
                                   @if (($allFiles2['files']['software_architectureFile']))
                        <div class="form-row pl-3 pr-3 mb-3">
                            <div class="input-group col-md-5 pr-3">
                                <a href="{{ url('/FileDownload'.'/'.$allFiles2['files']['software_architectureFile']. '/'. $allFiles2['files']['software_architecturePath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Document </a>
                            </div>
                          </div>
                        @endif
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
                              <label
                                >Database structure:</label
                              >
                              @if (($allFiles2['files']['database_structureFile']))
                        <div class="form-row pl-3 pr-3 mb-3">
                            <div class="input-group col-md-5 pr-3">
                                <a href="{{ url('/FileDownload'.'/'.$allFiles2['files']['database_structureFile']. '/'. $allFiles2['files']['database_structurePath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Document </a>
                            </div>
                          </div>
                        @endif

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

                          <div class="form-row pl-3 pr-3">
                            <div class="form-group col-md-6 pr-3">
                              <label
                                >Technical and the interoperability standards used:</label>
                              @if (($allFiles2['files']['technical_standardsFile']))
                        <div class="form-row pl-3 pr-3 mb-3">
                            <div class="input-group col-md-5 pr-3">
                                <a href="{{ url('/FileDownload'.'/'.$allFiles2['files']['technical_standardsFile']. '/'. $allFiles2['files']['technical_standardsPath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Document </a>
                            </div>
                          </div>
                        @endif

                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="techAndinteratibility_file"
                                           id="techAndinteratibility_filesoftware_architecture">
                                    <label class="custom-file-label" for="customFile">Choose Technical and the
                                        interoperability standards (.PDF or .docx files only, 5MB max file size)</label>
                                </div>
                                <div style="padding-top: 10px"><label id="clear_techAndinteratibility_file" class="btn btn-danger">Clear</label></div>

                              @if ($errors->has('techAndinteratibility_file'))
                                 <span class="text-danger">{{ $errors->first('techAndinteratibility_file') }}</span>
                              @endif
                            </div>

                            <div class="form-group col-md-6 pr-3">
                              <label
                                >System Security Certificates:</label
                              >
                               @if (($allFiles2['files']['security_certificatesFile']))
                        <div class="form-row pl-3 pr-3 mb-3">
                            <div class="input-group col-md-5 pr-3">
                                <a href="{{ url('/FileDownload'.'/'.$allFiles2['files']['security_certificatesFile']. '/'. $allFiles2['files']['security_certificatesPath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Document </a>
                            </div>
                          </div>
                        @endif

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
                                &nbsp; Funding Details
                            </h2>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <label class="form-lable col-md-12"
                              >Funding source (Can select more than one)</label
                            >
                            <div class="form-group col-md-4">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_01" value="GoSL" {{ (($funding_sources["source"]['funding_source_01'] == 'GoSL') ? 'checked' : '') }}/>
                                <label class="form-check-label">GoSL</label>
                              </div>
                            </div>

                            <div class="form-group col-md-4">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="funding_source_02" value="UN body" {{ (($funding_sources["source"]['funding_source_02'] == 'UN body') ? 'checked' : '') }}/>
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
                            <div class="form-group col-md-6 pr-3">
                              <label
                                >Approximate Cost Of Development in LKR</label
                              >
                              <input
                                type="text"
                                class="form-control"
                                value="{{ old("development_cost", $form_one_data->development_cost) }}"
                                name="development_cost"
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
                                  >Conflicts of interests</label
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

                          <div class="card-header header-padding">
                            <h2 class="card-title">
                                &nbsp; Project Team
                            </h2>
                        </div>

                        <div class="form-row pl-3 pr-3">
                            <label class="form-lable col-md-12"><u>Principal contact (Mandatory)</u></label>
                            <div class="form-group col-md-6 pr-3">
                              <label
                                >Name</label
                              >
                              <input
                                type="text"
                                class="form-control"
                                name="principal_contact"
                                value="{{old("principal_contact", $form_one_data->principal_contact) }}"
                                maxlength="10"
                                placeholder="Enter Principal Contact Number"

                              />
                              @if ($errors->has('principal_contact'))
                                 <span class="text-danger">{{ $errors->first('principal_contact') }}</span>
                              @endif
                            </div>

                            <div class="form-group col-md-6 pr-3">
                              <label
                                >Email</label
                              >
                              <input
                                type="email"
                                class="form-control"
                                name="principal_email"
                                value="{{ old("principal_email", $form_one_data->principal_email) }}"
                                placeholder="Enter Principal Email"

                              />
                              @if ($errors->has('principal_email'))
                                 <span class="text-danger">{{ $errors->first('principal_email') }}</span>
                              @endif
                            </div>
                          </div>



                    <!--************ START OF NEW FORM ELIMENTS **************** -->

                    <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Details of the Developers
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3 mb-3">
                        <label class="form-lable col-md-12">Name</label>
                        <div class="input-group col-md-12 pr-3">
                            <input
                            type="text"
                            class="form-control"
                            name="developer_name"
                            value="{{ old("developer_name", $form_one_data->developer_name) }}"
                            placeholder="Enter Developer Name"

                          />
                        </div>
                        @if ($errors->has('developer_name'))
                        <span class="text-danger">{{ $errors->first('developer_name') }}</span>
                     @endif
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Contact Number</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="developer_contact"
                            value="{{ old("developer_contact", $form_one_data->developer_contact) }}"
                            placeholder="Enter Developer Contact Number"
                            maxlength="10"

                          />
                          @if ($errors->has('developer_contact'))
                             <span class="text-danger">{{ $errors->first('developer_contact') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Contact Email</label
                          >
                          <input
                            type="email"
                            class="form-control"
                            name="developer_email"
                            value="{{old("developer_email", $form_one_data->developer_email) }}"
                            placeholder="Enter Developer Email"

                          />
                          @if ($errors->has('developer_email'))
                             <span class="text-danger">{{ $errors->first('developer_email') }}</span>
                          @endif
                        </div>
                      </div>



                      <!-- Need to Add Other Team Members -->

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Other Team Members</u></label>

                               <div class="card col-md-8 pl-3 pr-3 mt-2 mb-2">
                              <div class="card-header" style="">
                                <div class="form-row pl-3 pr-3 mt-3">
                                    <div class="form-group col-md-5 pr-3" >
                                        <input
                                          type="text"
                                          class="form-control"
                                          id="name"
                                          name="developer"
                                          placeholder="Enter Developer Name"
                                        />
                                      </div>

                                      <div class="form-group col-md-5 pr-3">
                                        <input
                                          type="email"
                                          class="form-control"
                                          id="email"
                                          name="email"
                                          placeholder="Enter Developer Email"
                                        />
                                          <span id="emailError" class="text-danger" style="display: none;">Invalid email format.</span>
                                      </div>

                                      <div class="form-group col-md-2 pr-3">
                                            <input type="button" id="add" class="btn btn-primary"  value="Add Developer"/>

                                        </div>
                                </div>
                            </div>

                          <div class="card-header " id="cardBody">
                                <div class="table-responsive">

                                 <table id="developer_tbl" class="rounded table test container table-bordered" style="width: 100%;">
                                        <thead class="bg-primary">
                                            <tr>
                                             <th>Select</th>
                                                <th>Developer Name</th>
                                                <th>Developer Email</th>
                                            </tr>
                                        </thead>
                                        <tbody >
                                            @foreach($form_two_developer as $dev)
                                            <tr>
                                              <td><input type='checkbox' id='devChecked' name='select'></td>
                                                <td>{{ $dev->member_name }}</td>
                                                <td>{{ $dev->member_email }}</td>
                                            </tr>
                                             @endforeach
                                        </tbody>
                                </table>
                                  </div>

                             <div class="form-row pl-2 pr-3 mt-3">
                                <input type="button" id="delete" class="btn btn-danger" value="Remove Developer From Team"/>
                            </div>

                            </div>

                          </div>

                      </div>

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Signatures of the Applicant/ Applicants
                        </h2>
                    </div>


                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label >Signatures of the applicant/ applicants</label>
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
                                 <label>This application is filled by {{ $form_one_data->applicant_name }}  ( {{ $form_one_data->applicant_designation }} ) of {{ $form_one_data->institution_name }} *</label>
                                <!-- Need To Add Digital Signature -->
                                <div class="form-group col-md-5 pr-3">
                                    <!-- <div id="sig"></div> -->
                                    <!-- <br> -->
                                    <!-- <button id="clear" class="btn btn-danger">Clear Signature</button> -->

                                    <!-- <textarea id="signature" name="signed" style="display: none"></textarea> -->
                                    {{--                         <img class="img-fluid pad" onContextMenu="return false;" src="{{ $form_one_data->applicant_signature }}">--}}
                                </div>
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
                            value="{{ old("applicant_name",$form_one_data->applicant_name) }}"
                            name="applicant_name"
                            placeholder="Enter name of the applicant"

                          />
                            @if ($errors->has('applicant_name'))
                                <span class="text-danger">{{ $errors->first('applicant_name') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Contact Number *</label
                          >
                          <input
                            type="number"
                            class="form-control"
                            value="{{ old("applicant_contact",$form_one_data->applicant_contact) }}"
                            name="applicant_contact"
                            maxlength="10"
                            placeholder="0771234567 (10 Digits Only)"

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
                            value="{{ old("applicant_email",$form_one_data->applicant_email) }}"
                               name="applicant_email"
                            placeholder="Enter Contact Email"

                          />
                            @if ($errors->has('applicant_email'))
                                <span class="text-danger">{{ $errors->first('applicant_email') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Designation *</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ old("applicant_designation",$form_one_data->applicant_designation) }}"
                           name="applicant_designation"
                            placeholder="Enter designation"

                          />
                            @if ($errors->has('applicant_designation'))
                                <span class="text-danger">{{ $errors->first('applicant_designation') }}</span>
                            @endif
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
                            placeholder="Enter email of the head of institution"

                          />
                            @if ($errors->has('email_of_head'))
                                <span class="text-danger">{{ $errors->first('email_of_head') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Application Submitted Date *</label
                          >
                          <input
                            type="text"
                            class="form-control dates"
                            style="pointer-events: none"
                            value="{{ old("date", $form_one_data->date) }}"
                              name="date"
                            placeholder="YYYY-MM-DD"
                            readonly

                          />
                            @if ($errors->has('date'))
                                <span class="text-danger">{{ $errors->first('date') }}</span>
                            @endif
                        </div>
                      </div>


                      <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6 pr-3">
                          <label>Recommended and forwarded,</label><br>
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
                          <label
                            >Comments</label
                          >
                          <textarea class="form-control"  name="comments_of_head" rows="9" placeholder="Enter Your Comments">{{ old("comments_of_head", $form_one_data->comment) }}</textarea>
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
                            value="{{ old("name_of_head", $form_one_data->name_of_head) }}"
                            placeholder="Enter Name"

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
                            value="{{ old("designation_of_head", $form_one_data->designation_of_head) }}"
                            placeholder="Enter Designation"

                          />
                          @if ($errors->has('designation_of_head'))
                            <span class="text-danger">{{ $errors->first('designation_of_head') }}</span>
                         @endif
                        </div>
                      </div>

                               <!-- <div class="form-row pl-3 pr-3"> -->
                       <!--  <div class="form-group col-md-6 pr-3">
                          <label
                            >Email of the Head of Institution:</label
                          >
                          <input
                            type="email"
                            class="form-control"
                            value="{{ $form_one_data->email_of_head }}"
                            name="email_of_head"
                            placeholder="Enter Email of the Head of Institution:"

                          />
                          @if ($errors->has('email_of_head'))
                              <span class="text-danger">{{ $errors->first('email_of_head') }}</span>
                          @endif
                        </div> -->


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
                            value="{{old("approve_revert_date", $form_one_data->approve_revert_date) }}"
                            placeholder="YYYY-MM-DD"

                          />
                          @if ($errors->has('approve_revert_date'))
                              <span class="text-danger">{{ $errors->first('approve_revert_date') }}</span>
                          @endif
                        </div>
<?php if($form_one_data->status == Null) { ?>
                           <div class=" form-group col-md-6 pr-3 pl-3 pb-3 bg-secondary">

                               <label for="exampleSelectBorder" class="h5" >Approve or Reject or Revert</label>
                               <select class="custom-select h4 form-control" name="status" id="exampleSelectBorder">
                                   <option class="text-muted" selected disabled>Approve or Reject or Revert</option>
                                   <option class="text-success h4" value="1">Approve</option>
                                   <option class="text-danger h4" value="2">Reject</option>
                                   <option class="text-warning h4" value="3">Revert</option>
                               </select>
                           </div>
                           <?php }  else { ?>
                           <div class=" form-group col-md-6 pr-3 pl-3 pb-3">
                               <label for="exampleSelectBorder" >Status</label>
                                   <?php if($form_one_data->status == 1) { ?>
                               <h3><span class="badge badge-success">Approved</span></h3>
                               <?php      } else if($form_one_data->status == 2){ ?>
                               <h3><span class="badge badge-danger">Rejected</span></h3>
                           </div>
                           <?php }else {
                               ?>
                           <h3><span class="badge badge-warning">Reverted</span></h3>
                               <?php
                           } } ?>
                           @if ($errors->has('status'))
                               <span class="text-danger">{{ $errors->first('status') }}</span>
                           @endif


                       </div>

                 <div class="form-group col-md-6 pr-3">
                    <label class="form-lable col-md-12"><u>MoH Verification</u></label>
                          <label
                            >MOH Status Update Date</label
                          >
                          @if ($form_one_data->moh_updated)
                          <input
                            type="text"
                            class="form-control dates"
                            name="moh_updated"
                            value="{{ date('Y-m-d',strtotime($form_one_data->moh_updated)) }}"
                            placeholder="YYYY-MM-DD"

                          />
                          @else
                          <input
                          type="text"
                          class="form-control dates"
                          name="moh_updated"
                          value="{{ old('moh_updated',date('Y-m-d')) }}"
                          placeholder="YYYY-MM-DD"

                    />

                          @endif

                          @if ($errors->has('moh_updated'))
                              <span class="text-danger">{{ $errors->first('moh_updated') }}</span>
                          @endif
                        </div>
<?php if($form_one_data->moh_status == Null) { ?>
                          <div class=" form-group col-md-6 pr-3 pl-3 pb-3 bg-secondary">

                  <label for="exampleSelectBorder" class="h5" >Approve or Reject or Revert</label>
                  <select class="custom-select h4 form-control" name="moh_status" id="exampleSelectBorder">
                     <option class="text-muted" selected disabled>Approve or Reject or Revert</option>
                    <option class="text-success h4" value="1">Approve</option>
                    <option class="text-danger h4" value="2">Reject</option>
                    <option class="text-danger h4" value="3">Revert</option>
                  </select>
                              @if($errors->has('moh_status'))
                                  <span class="text-danger">{{ $errors->first('moh_status') }}</span>
                              @endif
                  </div>
                    <?php }  else { ?>
                       <div class=" form-group col-md-6 pr-3 pl-3 pb-3">
                         <label for="exampleSelectBorder" >MOH Status</label>
                        <?php if($form_one_data->moh_status == 1) { ?>
                       <h3><span class="badge badge-success">Approved</span></h3>
                   <?php      } else if($form_one_data->moh_status == 2){ ?>
 <h3><span class="badge badge-danger">Rejected</span></h3>
                         </div>
                         <?php }else {
                               ?><h3><span class="badge badge-warning">Reverted</span></h3><?php
                         } } ?>

{{--                        @if ($errors->has('moh_status'))--}}
{{--                            <span class="text-danger">{{ $errors->first('moh_status') }}</span>--}}
{{--                        @endif--}}

                        <input hidden name="developer" id="developoers" value="{{ old('developer') }}">











                   <div class="card-footer">
                    <?php if($form_one_data->moh_status == Null) { ?>
                      <button type="submit" class="btn btn-primary">
                       Submit
                      </button>
                    <?php }  else {?>
                         <div class="form-row">
                       <div class="form-group col-md-6">
                       <h3><span class="badge badge-success">Thank you for your feedback.</span></h3>
                    </div>
                      </div>
                        <?php }  ?>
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

$(document).ready(function () {
     $("input[name=licensing_type]").change(function(){

        if($("#licensing_type").is(':checked')){
            $("#licensing_type_file").hide();
        }else{
            $("#licensing_type_file").show();
        }
    });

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
        var Array = [];
    // $("#cardBody").hide();
    $("#add").click(function() {
        var name = $("#name").val();
        var email = $("#email").val();
        if(!(name == "" || email=="" )){
        $("#cardBody").show();
        Array.push({name , email});
        console.log(Array)
        var ligne = "<tr><td><input type='checkbox' id='devChecked' name='select'></td><td>" + name + "</td><td>" + email + "</td></tr>";
        $("table.test").append(ligne);
        $("#name").val('');
        $("#email").val('');
        }
        load_table();
    });


    $("#delete").click(function() {
        $("table.test").find('input[name="select"]').each(function() {
            if ($(this).is(":checked")) {
                $(this).parents("table.test tr").remove();
            }
        });
        load_table();
    });

    var sig = $('#sig').signature({syncField: '#signature', syncFormat: 'PNG'});
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature").val('');
    });

        function load_table(){
            var data = [];
            var i = 0;

            $('#developer_tbl tbody tr').each(function(index, tr){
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

// $("#developer").submit(function(e) {

//   data = $('#cardBody').serializeArray();
//   e.preventDefault();
//        $.ajax({
//       type: "POST",
//       url: "{{ url('form_two') }}",
//       data: data,
//       dataType: 'json',
//       success: function(response) {
//        toastr.success(response.success);
//        console.log(response);

// setTimeout(function(){
//           window.location.reload();
//              // window.location.href = "/users";

// }, 2000);

// },
// error : function(response){
//   $.each(response.responseJSON.errors, function(responseJSON,errors) {
//     toastr.error(errors);
//     // console.log(response);
// });
// }
//     });
//  });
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

        // Check if the row is unique before adding it to the table
        var isDuplicate = false;
        $('#developer_tbl tbody tr').each(function(){
            if ($(this).find('td:nth-child(2)').text() === value.member_name &&
                $(this).find('td:nth-child(3)').text() === value.member_email) {
                isDuplicate = true;
                return false; // break out of the loop
            }
        });

        if (!isDuplicate) {
            $('#developer_tbl tbody').append(row);
        }
        //  $('#developer_tbl tbody').append(row);
    });

});


</script>

<script>
    $(document).ready(function() {
        $('#email').keyup(function() {
            var email = $(this).val();
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var isValid = emailRegex.test(email);

            if (isValid) {
                $('#emailError').hide();
                $('#add').prop('disabled', false);
            } else {
                $('#emailError').show();
                $('#add').prop('disabled', true);
            }
        });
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
