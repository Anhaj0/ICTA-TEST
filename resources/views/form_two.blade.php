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
                header("refresh:3;url=/load_applications_two");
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

{{--            <div id="duplication_alert" style="display: none;" class="alert alert-success container">--}}
{{--                <label class="text-center">You already submitted this form.</label>--}}
{{--            </div>--}}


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

                  <form action="{{ route('form.form_two',$form_one_data->id) }}" method="POST" enctype="multipart/form-data">

                     <!-- <form id="developer" method="POST" enctype="multipart/form-data"> -->
                    @csrf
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
                          <input type="text" class="form-control" name="institution_name" id="institution_name" value="{{ $form_one_data->institution_name }}" readonly />
                          <input type="hidden"  id="form1_id" value="{{ $form_one_data->id }}" readonly />
                          <input type="hidden" name="institution_id" id="institution_id" value="{{ $form_one_data->institution_id }}" readonly />
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label>Health Institution Type *</label>
                          <input type="text" class="form-control" name="institution_type" value="{{ $form_one_data->institution_type }}" readonly/>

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
                            name="lat"
                            readonly
                          />
                        </div>

                         <div class="form-group col-md-6 pr-3">
                          <label
                            > (Address) *</label
                          >

                          <input type="text" class="form-control" name="institution_location" value="{{ $form_one_data->institution_location }}" readonly/>

                        </div>

                        <div class="form-group col-md-3 pr-3">
                            <label
                              >No Of Health Care Workers</label
                            >
                            <input
                              type="number"
                              class="form-control"
                              value="{{ $form_one_data->no_of_workers }}"
                              name="no_of_workers"
                              readonly
                            />
                          </div>

                          <div class="form-group col-md-9 pr-3">
                            <label
                              >Facilities of the Institution</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              value="{{ $form_one_data->no_of_facilities }}"
                              name="no_of_facilities"
                              readonly
                            />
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
                            id="system_name"
                            readonly/>

                        </div>
                        <div class="form-group col-md-3 pr-3">
                            <label >Version</label>
                            <input
                              type="text"
                              class="form-control"
                              value="{{ $form_one_data->version }}"
                              name="version"
                              readonly
                            />
                          </div>

                          <div class="form-group col-md-3 pr-3">
                            <label >Release Year</label>
                            <input
                              type="text"
                              class="form-control"
                              value="{{ $form_one_data->release_year }}"
                              name="release_year"
                              readonly
                            />
                          </div>

                        {{-- <div class="form-group col-md-6 pr-3">
                          <label
                            >Health Focus Area</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ $form_one_data->focus_area}}"
                            name="focus_area"
                            readonly= true
                          />

                        </div> --}}
                      </div>

                      <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6 pr-3">
                            <label class="form-lable col-md-12"
                              >The Primary Purpose Of the Solution</label
                            >
                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" name="primary_purpose" value="Academic(Research)" {{( $form_one_data->primary_purpose == 'Academic(Research)') ? 'checked' : 'disabled'}}>
                                    <label class="form-check-label"
                                    >Academic (Research)</label>
                              </div>
                            </div>

                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" name="primary_purpose" value="Operational" {{($form_one_data->primary_purpose == 'Operational') ? 'checked' : 'disabled'}}>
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
                            value="{{ $form_one_data->main_scope }}"
                            name="main_scope"
                            readonly
                          />
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-12 pr-3">
                            <label
                              >What is the Key Health System Challenge addressed by
                              the Digital Health Intervention?</label
                            >
                            <input
                            type="text-"
                            class="form-control"
                            name="system_challenges"
                            value="{{ $form_one_data->system_challenges }}"
                            {{-- placeholder="Enter Your Answer" --}}
                            readonly
                          />
                              {{-- <textarea class="form-control" name="system_challenges"  rows="5" readonly>{{ $form_one_data->system_challenges }}</textarea> --}}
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
                                            {{ (old('proposal_intervention') == $intervention->discription || $form_one_data->proposal_intervention == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
                                    @elseif ($intervention->topic == '2' )
                                        @if (!$topic2)
                                        <option disabled="disabled" style="font-weight: bold; color: red;">2.0 HEALTHCARE PROVIDERS</option>
                                            @php $topic2 = true; @endphp
                                        @endif
                                           <option value="{{ $intervention->discription }}"
                                            {{ (old('proposal_intervention') == $intervention->discription || $form_one_data->proposal_intervention == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
                                    @elseif ($intervention->topic == '3' )
                                        @if (!$topic3)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">3.0 HEALTH STSTEM MANAGERS</option>
                                            @php $topic3 = true; @endphp
                                        @endif
                                           <option value="{{ $intervention->discription }}"
                                            {{ (old('proposal_intervention') == $intervention->discription || $form_one_data->proposal_intervention == $intervention->discription) ? 'selected' : '' }}>
                                            {{ $intervention->discription }}
                                        </option>
                                    @elseif ($intervention->topic == '4' )
                                        @if (!$topic4)
                                            <option disabled="disabled" style="font-weight: bold; color: red;">4.0 DATA SERVICES</option>
                                            @php $topic4 = true; @endphp
                                        @endif
                                           <option value="{{ $intervention->discription }}"
                                            {{ (old('proposal_intervention') == $intervention->discription || $form_one_data->proposal_intervention == $intervention->discription) ? 'selected' : '' }}>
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
                            <label
                              >What is the Health System Category? *</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              value="{{ $form_one_data->system_category }}"
                              name="system_category"
                              readonly
                            />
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
                             <textarea class="form-control" name="proposed_solution"  rows="5" readonly >{{ $form_one_data->proposed_solution }}</textarea>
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
                            value="{{ $form_one_data->rationale_of_proposed_solution }}"
                            name="rationale_of_proposed_solution"
                            readonly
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

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >What other systems do you intended to interoperate with??</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{$form_one_data->other_systems }}"
                            name="other_systems"
                            readonly
                          />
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
                            class="form-control"
                            value="{{ $form_one_data->project_start_date }}"
                            name="project_start_date"
                            readonly
                          />
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Current stage (Please select)</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
               <input type="radio" id="current_stage" name="current_stage" value="Opportunity and Ideation" {{($form_one_data->current_stage == 'Opportunity and Ideation') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">1. Opportunity and Ideation</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"  value="Preparation and Completion" {{($form_one_data->current_stage == 'Preparation and Completion') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">2. Preparation and Completion</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"  value="Analysis and Design" {{($form_one_data->current_stage == 'Analysis and Design') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">3. Analysis and Design</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"  value="Implementation Planning" {{($form_one_data->current_stage == 'Implementation Planning') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">4. Implementation Planning</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"  value="Developing or Adopting Solution" {{($form_one_data->current_stage == 'Developing or Adopting Solution') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">5. Developing or Adopting Solution</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Piloting and Evidence Generation" {{($form_one_data->current_stage == 'Piloting and Evidence Generation') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">6. Piloting and Evidence Generation</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Package and Advocacy" {{($form_one_data->current_stage == 'Package and Advocacy') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">7. Package and Advocacy</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"  value="Deploying" {{($form_one_data->current_stage == 'Deploying') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">8. Deploying</label>
                          </div>
                      </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"  value="Scaling Up" {{($form_one_data->current_stage == 'Scaling Up') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">9. Scaling Up</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage"  value="Handover or Complete" {{($form_one_data->current_stage == 'Handover or Complete') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">10. Handover or Complete</label>
                          </div>
                        </div>

                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Standards</u></label>
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Data Standards?</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ $form_one_data->data_standards }}"
                            name="data_standards"
                            readonly
                          />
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
                                    value="{{ $form_one_data->security_standards }}"
                                    name="security_standards"
                                    readonly
                                />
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
                            value="{{ $form_one_data->implementation_place }}"
                            name="implementation_place"
                            readonly
                          />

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
                            value="{{ old('piloted_institution') }}"
                            placeholder="Enter Institutions"
                            id="piloted_institution"
                            onkeyup="check_dataset(id)"
                          />
                          @if ($errors->has('piloted_institution'))
                             <span class="text-danger">{{ $errors->first('piloted_institution') }}</span>
                          @endif
                          <span id="span_piloted_institution" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label
                              >Duration</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              name="piloting_duration"
                              value="{{ old('piloting_duration') }}"
                              placeholder="Enter Principal Duration"
                              id="piloting_duration"
                              onkeyup="check_dataset(id)"
                            />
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
                          <label
                            >Ownership [Person(s) / Organisation(s)]</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ $form_one_data->ownership }}"
                            name="ownership"
                            readonly/>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Owners Category</label
                        >
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="Local government" name="owners_category_01"  {{ (($ownerCategories["OwnerCate"]['owners_category_01'] == 'Local government') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >Local government</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="NGO" name="owners_category_02"  {{ (($ownerCategories["OwnerCate"]['owners_category_02'] == 'NGO') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label">NGO</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="Provincial Department of Health Services" name="owners_category_03"  {{ (($ownerCategories["OwnerCate"]['owners_category_03'] == 'Provincial Department of Health Services') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >Provincial Department of Health Services</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="Private Organisation" name="owners_category_04"  {{ (($ownerCategories["OwnerCate"]['owners_category_04'] == 'Private Organisation') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >Private Organisation</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox"  name="owners_category_05"  {{ (($ownerCategories["OwnerCate"]['owners_category_05']) ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >Others</label
                            >
                          </div>
                        </div>
                      </div>


                      @if ($ownerCategories["OwnerCate"]['owners_category_05'])
                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-5 pr-3">
                          <p
                            >Other (Please Specify)</p
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="owners_category_05"
                            value="{{ $ownerCategories["OwnerCate"]['owners_category_05'] }}"
                            readonly
                          />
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
                          document)</label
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
                                <input type="radio" id="licensing_type" name="licensing_type"  value="No Licensing" {{($form_one_data->licensing_type == 'No Licensing') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">No Licensing</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type"  value="Commercial" {{($form_one_data->licensing_type == 'Commercial') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Commercial</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type"  value="Freemium" {{($form_one_data->licensing_type == 'Freemium') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Freemium</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Public Domain" {{($form_one_data->licensing_type == 'Public Domain') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Public Domain</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Non-protective Free and Open Source Software" {{($form_one_data->licensing_type == 'Non-protective Free and Open Source Software') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Non-protective Free and Open Source Software</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="protective Free and Open Source Software" {{($form_one_data->licensing_type == 'protective Free and Open Source Software') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Protective Free and Open Source Software</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Owned by an entity of GoSL" {{($form_one_data->licensing_type == 'Owned by an entity of GoSL') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Owned by an entity of GoSL</label>
                          </div>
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
                            <input class="form-check-input" type="checkbox" name="user_category_01" value="Medical Administrators" {{ (($userCategories["UserCate"]['user_category_01'] == 'Medical Administrators') ? 'checked' : 'disabled') }} />
                            <label class="form-check-label"
                              >Medical Administrators</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_02" value="Clinicians" {{ (($userCategories["UserCate"]['user_category_02'] == 'Clinicians') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label">Clinicians</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_03" value="Nurses" {{ (($userCategories["UserCate"]['user_category_03'] == 'Nurses') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label">Nurses</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_04" value="Paramedical professions supplementary to medicine" {{ (($userCategories["UserCate"]['user_category_04'] == 'Paramedical professions supplementary to medicine') ? 'checked' : 'disabled') }}/>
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
                            <input class="form-check-input" type="checkbox" name="user_category_04" value="Paramedical professions supplementary to medicine" {{ (($userCategories["UserCate"]['user_category_05']) ? 'checked' : 'disabled') }}/>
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
                            readonly
                          />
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
                            <input class="form-check-input" type="checkbox" name="deliverables_01" value="Executable software" {{ (($deliverables["deliverable"]['deliverables_01'] == 'Executable software') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >Executable software</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_02" value="Licences" {{ (($deliverables["deliverable"]['deliverables_02'] == 'Licences') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label">Licences</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_03" value="User Manual (for front end uses)" {{ (($deliverables["deliverable"]['deliverables_03'] == 'User Manual (for front end uses)') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >User Manual (for front end uses)</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_04" value="Development Guide" {{ (($deliverables["deliverable"]['deliverables_04'] == 'Development Guide') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >Development Guide</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_05" value="Technical Manual" {{ (($deliverables["deliverable"]['deliverables_05'] == 'Technical Manual') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >Technical Manual</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_06" value="Sustainability Plan" {{ (($deliverables["deliverable"]['deliverables_06'] == 'Sustainability Plan') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >Sustainability Plan</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_07" value="Source Code" {{ (($deliverables["deliverable"]['deliverables_07'] == 'Source Code') ? 'checked' : 'disabled') }}/>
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
                            value="{{ $form_one_data->code_link }}"
                            name="code_link"
                            readonly
                          />
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Please provide a link to a demo of the solution
                            (Optional)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ $form_one_data->demo_link }}"
                            name="demo_link"
                            readonly
                          />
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
                            value="{{ $form_one_data->wiki_link }}"
                            name="wiki_link"
                            readonly
                          />
                        </div>
                      </div>

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Technical Details
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          ><u>Technical Details</u></label
                        >
                        <label class="form-lable col-md-12"
                          >Nature of the development</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Bespoke" {{($form_one_data->development_nature == 'Bespoke') ? 'checked' : ''}}>
                                <label class="form-check-label">Bespoke</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Off_the_shelf" {{($form_one_data->development_nature == 'Off_the_shelf') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Off the shelf</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Customised" {{($form_one_data->development_nature == 'Customised') ? 'checked' : 'disabled'}}>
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
                                <input type="radio" id="software_nature" name="software_nature" value="Stand-alone" {{($form_one_data->software_nature == 'Stand-alone') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Stand-alone</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Web-based" {{($form_one_data->software_nature == 'Web-based') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Web-based</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Predominantly Mobile-based" {{($form_one_data->software_nature == 'Predominantly Mobile-based') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Predominantly Mobile-based</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Mixed" {{($form_one_data->software_nature == 'Mixed') ? 'checked' : 'disabled'}}>
                                <label class="form-check-label">Mixed</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Software Architecture: (Please attach the document)</label>
                          <div class="custom-file">
                            <input type="file" class="custom-file-input" name="software_architecture_file" id="software_architecture">
                            <label class="custom-file-label" for="customFile">Choose Software Architecture (.PDF or .docx files only, 5MB max file size)</label>
                          </div>
                            <div style="padding-top: 10px"><label id="clear_software_architecture_file" class="btn btn-danger">Clear</label></div>

                          @if ($errors->has('software_architecture_file'))
                             <span class="text-danger">{{ $errors->first('software_architecture_file') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Database structure: (Please attach the document)</label
                          >
                          <div class="custom-file">
                            <input type="file" class="custom-file-input" name="database_structure_file" id="database_structure">
                            <label class="custom-file-label" for="customFile">Choose Database Structure (.PDF or .docx files only, 5MB max file size)</label>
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
                            >Technical and the interoperability standards used (Please attach the document)</label>
                          <div class="custom-file">
                            <input type="file" class="custom-file-input" name="techAndinteratibility_file" id="techAndinteratibility_filesoftware_architecture"customFile">
                            <label class="custom-file-label" for="customFile">Choose Technical and the interoperability standards (.PDF or .docx files only, 5MB max file size)</label>
                          </div>
                            <div style="padding-top: 10px"><label id="clear_techAndinteratibility_file" class="btn btn-danger">Clear</label></div>

                          @if ($errors->has('techAndinteratibility_file'))
                             <span class="text-danger">{{ $errors->first('techAndinteratibility_file') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >System Security Certificates: (Please attach the document)</label
                          >
                          <div class="custom-file">
                            <input type="file" class="custom-file-input" name="security_certificates_file" id="security_certificates_file">
                            <label class="custom-file-label" for="customFile">Choose Security Certificates (.PDF or .docx files only, 5MB max file size)</label>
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
                            <input class="form-check-input" type="checkbox" name="funding_source_01" value="GoSL" {{ (($funding_sources["source"]['funding_source_01'] == 'GoSL') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label">GoSL</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_02" value="UN body" {{ (($funding_sources["source"]['funding_source_02'] == 'UN body') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label">UN body</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_03" value="Private institute" {{ (($funding_sources["source"]['funding_source_03'] == 'Private institute') ? 'checked' : 'disabled') }}/>
                            <label class="form-check-label"
                              >Private institute</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_04" value="Other" {{ (($funding_sources["source"]['funding_source_04'] == 'Other') ? 'checked' : 'disabled') }}/>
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
                            value="{{ $form_one_data->development_cost }}"
                            name="development_cost"
                            readonly
                          />
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label
                              >Conflicts of interests</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              value="{{ $form_one_data->conflicts }}"
                              name="conflicts"
                              readonly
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
                            >Contact Number</label
                          >
                          <input
                            type="tel"
                            class="form-control"
                            pattern="[0-9]{10}"
                            name="principal_contact"
                            id="principal_contact"
                            value="{{ old('principal_contact') }}"
                            placeholder="0771234567 (10 Digits Only)"
                            maxlength="10"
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
                            value="{{ old('principal_email') }}"
                            placeholder="Enter Principal Email"
                            id="principal_email"
                            onkeyup="check_email(id)"
                          />
                          @if ($errors->has('principal_email'))
                             <span class="text-danger">{{ $errors->first('principal_email') }}</span>
                          @endif
                          <span id="span_principal_email" class="text-danger"></span>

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
                            value="{{ old('developer_name') }}"
                            placeholder="Enter Developer Name"
                            id="developer_name"
                            onkeyup="check_string(id)"
                          />
                        </div>
                        @if ($errors->has('developer_name'))
                        <span class="text-danger">{{ $errors->first('developer_name') }}</span>
                     @endif
                     <span id="span_developer_name" class="text-danger"></span>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Contact Number</label
                          >
                          <input
                            type="tel"
                            pattern="[0-9]{10}"
                            class="form-control"
                            name="developer_contact"
                            id="developer_contact"
                            value="{{ old('developer_contact') }}"
                            placeholder="0771234567 (10 Digits Only)"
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
                            value="{{ old('developer_email') }}"
                            placeholder="Enter Developer Email"
                            id="developer_email"
                            onkeyup="check_email(id)"
                          />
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
                                    <div class="form-group col-md-5 pr-3 text-center" >
                                        <input
                                          type="text"
                                          class="form-control"
                                          id="developer"
                                          name="developer"
                                          placeholder="Enter Developer Name"
                                        />
                                 <span class="text-danger" id="develper_msg"></span>
                                      </div>

                                      <div class="form-group col-md-5 pr-3 text-center">
                                        <input
                                          type="email"
                                          class="form-control"
                                          id="email"
                                          name="email"
                                          placeholder="Enter Developer Email"
                                        />
                                  <span class="text-danger" id="email_msg"></span>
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
{{--                                            @foreach($form_two_developer as $dev)--}}
{{--                                            <tr>--}}
{{--                                             <td><input type='checkbox' id='devChecked' name='select'></td>--}}
{{--                                                <td>{{ $dev->member_name }}</td>--}}
{{--                                                <td>{{ $dev->member_email }}</td>--}}
{{--                                            </tr>--}}
{{--                                             @endforeach--}}
                                        </tbody>
                                </table>
                                  </div>

                            <div class="form-row pl-2 pr-3 mt-3">
                                <input type="button" id="delete" class="btn btn-danger" value="Remove Developer From Team"/>
                            </div>

                            </div>

                          </div>
                      </div>



{{--                      <div class="form-row pl-3 pr-3">--}}
{{--                        <div class="form-group col-md-12 pr-3">--}}
{{--                          <label >Signatures of the applicant/ applicants</label>--}}
{{--                          <ul class="list-group">--}}
{{--                            <li class="list-group-item">--}}
{{--                              I/we/The company hereby attest that all details--}}
{{--                              provided above are true to my/our/company’s--}}
{{--                              knowledge.<br /><br />--}}
{{--                              I understand that the Ministry of Health reserves--}}
{{--                              the right, in its sole discretion, to decide on--}}
{{--                              applications for enlisting and/ or verification of--}}
{{--                              electronic health information systems and the--}}
{{--                              Ministry of Health shall not be liable for any--}}
{{--                              loss whatsoever to me/us/the company by reason of--}}
{{--                              any such decision made.<br /><br />--}}
{{--                              Similarly, if my/our/company’s conduct violates--}}
{{--                              any policies, regulations or procedures of the--}}
{{--                              Ministry of Health, I/we/the company understand--}}
{{--                              that enlisting status and/ or the verification--}}
{{--                              status of the concerned health information system--}}
{{--                              may be withdrawn, at the sole discretion of the--}}
{{--                              Ministry.--}}
{{--                            </li>--}}
{{--                          </ul>--}}
{{--                        </div>--}}
{{--                      </div>--}}

{{--                      <div class="form-row pl-3 pr-3">--}}
{{--                        <div class="form-group col-md-12 pr-3">--}}
{{--                          <label>Digital Signature of the Applicant(s) *</label>--}}
{{--                          <!-- Need To Add Digital Signature -->--}}
{{--                          <div class="form-group col-md-5 pr-3">--}}
{{--                              <div id="sig"></div>--}}
{{--                              <br>--}}
{{--                        <button id="clear" class="btn btn-danger">Clear Signature</button>--}}

{{--                        <textarea id="signature" name="signed" style="display: none"></textarea>--}}
{{--                          <!--   <img--}}
{{--                            src="{{ $form_one_data->applicant_signature }}" style="border: 3px solid #737575"; class="img-fluid " onContextMenu="return false;"  alt="Responsive image"/> -->--}}
{{--                          </div>--}}
{{--                        </div>--}}
{{--                      </div>--}}
{{--                      <div class="form-row pl-3 pr-3">--}}
{{--                        <div class="form-group col-md-12 pr-3">--}}
{{--                        @if ($errors->has('signed'))--}}
{{--                            <span class="text-danger">{{ $errors->first('signed') }}</span>--}}
{{--                        @endif--}}

{{--                        </div>--}}
{{--                      </div>--}}

                      <div class="card-header header-padding">
                        <h2 class="card-title">
                            &nbsp; Signatures of the Applicant/ Applicants
                        </h2>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Signatures of the applicant/ applicants</label>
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
                            <label>This application is filled by {{ session('fname') }} {{ session('lname') }} ( {{ session('user_category') }} ) of {{ session('institute') }} *</label>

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
                          <input
                            type="text"
                            class="form-control"
                            value="{{ session('fname'). ' '. session('lname') }}"
                            name="applicant_name"
                            id="applicant_name"
                            onkeyup="check_string(id)"
                            placeholder="Enter name of the applicant"
                            readonly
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
                            value="{{ session('mobile') }}"
                            name="applicant_contact"
                            id="applicant_contact"
                              placeholder="0771234567 (10 Digits Only)"
                              maxlength="10"
                           readonly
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
                            value="{{ session('email') }}"
                               name="applicant_email"
                               id="applicant_email"
                               onkeyup="check_email(id)"
                               placeholder="Enter Contact Email"
                            readonly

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
                            value="{{ session('designation') }}"
                           name="applicant_designation"
                           id="applicant_designation"
                           onkeyup="check_string(id)"
                           placeholder="Enter designation"
                            readonly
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
                            value="{{ old('email_of_head') }}"
                            name="email_of_head"
                            id="email_of_head"
                            onkeyup="check_email(id)"
                            placeholder="Enter email of the head of institution"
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
                            value="{{ old('date',date('Y-m-d')) }}"
                              name="date"
                            id="date"
                              placeholder="YYYY-MM-DD"
                          />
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
                        <h3 id="hidesubmitbtn"><span class="badge badge-success">You already submitted this form</span></h3>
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

    $("#add").click(function() {
        var name = $("#developer").val();
        var email = $("#email").val();
        var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
        if(!(name === "" || email === "" )){

           if(email.match(mailformat)){
             $("#cardBody").show();
        var ligne = "<tr><td><input type='checkbox' id='devChecked' name='select'></td><td>" + name + "</td><td>" + email + "</td></tr>";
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
        } else if (!email){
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

    var sig = $('#sig').signature({syncField: '#signature', syncFormat: 'PNG'});
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature").val('');
    });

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

 $(document).ready(function () {
    // $('#hidesubmitbtn').hide();
     var formOneId = $('#form1_id').val();
     var institutionId = $('#institution_id').val();
     var systemName = $('#system_name').val();

    // alert(formOneId);

     $.ajax({
         url: '/check_form_one_id',
         type: 'GET',
         data: {formOneId: formOneId},
         success: function(response) {
             if (response.exists) {

                 $('#submitbtn').hide();
             }else {

                 $('#hidesubmitbtn').hide();
             }
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error checking Institution ID.'+ errorThrown);
         }
     });


     // Send an AJAX request to check if the institutionId exists in the Institution table
     $.ajax({
         url: '/check_institution_form_two',
         type: 'GET',
         data: {institutionId: institutionId, systemName: systemName},
         success: function(response) {
             if (response.exists) {
                 $('#hidesubmitbtn').hide();
             }else {
                 $('#submitbtn').hide();
                 $('#hidesubmitbtn').show();
                 // $('#duplication_alert').show();
                 //
                 // setTimeout(function() {
                 //     window.location.href = "/load_applications_two";
                 // }, 3000);
             }
         },
         error: function(jqXHR, textStatus, errorThrown) {
             // alert('Error checking Institution ID.'+ errorThrown);
         }
     });

 });

$(document).ready(function () {
    var formOneId = $('#form1_id').val();
   //  alert(formOneId);

    $.ajax({
        url: '/get_form_two_data',
        type: 'GET',
        data: {formOneId: formOneId},
        success: function (response) {
            if (response.formTwoData){
              //  alert(response.formTwoData.developer_name);

                $('#piloting_duration').val(response.formTwoData.piloting_duration);
                $('#piloted_institution').val(response.formTwoData.piloted_institution);
                $('#applicant_name').val(response.formTwoData.applicant_name);
                $('#applicant_contact').val(response.formTwoData.applicant_contact);
                $('#applicant_email').val(response.formTwoData.applicant_email);
                $('#applicant_designation').val(response.formTwoData.applicant_designation);
                $('#email_of_head').val(response.formTwoData.email_of_head);
                $('#date').val(response.formTwoData.date);
                $('#developer_name').val(response.formTwoData.developer_name);
                $('#developer_contact').val(response.formTwoData.developer_contact);
                $('#developer_email').val(response.formTwoData.developer_email);
                $('#principal_contact').val(response.formTwoData.principal_contact);
                $('#principal_email').val(response.formTwoData.principal_email);


              //  $('input[name="geographic_scope"][value="' + response.formTwoData.geographic_scope + '"]').prop('checked', true);




            }else {

            }
        },
    });

    //  $('#applicant_name').val('Abc');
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



