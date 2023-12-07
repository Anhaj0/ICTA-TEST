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


            <form id="developer" action={{ route('form_two_edit') }} method="POST" enctype="multipart/form-data">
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
                            >Health Institution Name</label>
                            <input type="text" class="form-control" value="{{ $form_one_data->institution_name }}" readonly />
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label
                            >Health Institution Type</label
                            >
                            <input type="text" class="form-control" value="{{ $form_one_data->institution_type }}" readonly/>

                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>Health  Institution Location</u></label>
                        <div class="form-group col-md-3 pr-3">
                            <label> (Longitude)</label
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
                            <label> (Latitude)</label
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
                            > (Address)</label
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
                                value="{{ $form_one_data->no_of_workers }}"
                                name="no_of_workers"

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
                                Health Solution</label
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
                                value="{{ $form_one_data->version }}"
                                name="version"

                            />
                        </div>

                        <div class="form-group col-md-3 pr-3">
                            <label >Release Year</label>
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $form_one_data->release_year }}"
                                name="release_year"
                                id="datepicker"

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
                                    <input type="radio" id="primary_purpose" name="primary_purpose" value="Academic(Research)" {{( $form_one_data->primary_purpose == 'Academic(Research)') ? 'checked' : ''}}>
                                    <label class="form-check-label"
                                    >Academic (Research)</label>
                                </div>
                            </div>

                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" name="primary_purpose" value="Operational" {{($form_one_data->primary_purpose == 'Operational') ? 'checked' : ''}}>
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
                            placeholder="Enter Your Answer"
                          />
                            {{-- <textarea class="form-control" name="system_challenges" rows="5" >{{ $form_one_data->system_challenges }}</textarea> --}}
                        </div>
                      </div>


                    <div class="form-row pl-3 pr-3">
                       <div class="form-group col-md-12 pr-3">
                            <label
                            >What is the Digital Health Intervention?</label
                            >
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $form_one_data->proposal_intervention }}"
                                name="proposal_intervention"

                            />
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
                            <textarea class="form-control" name="proposed_solution" rows="5"  >{{ $form_one_data->proposed_solution }}</textarea>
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
                                <input type="file" class="custom-file-input" name="rationale_of_proposed_solution_file_new" >
                                <label class="custom-file-label" for="customFile">Choose proposed solution (.PDF or .docx files only, 5MB max file size)</label>
                            </div>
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
                                value="{{$form_one_data->other_systems }}"
                                name="other_systems"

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
                                class="form-control dates"
                                value="{{ $form_one_data->project_start_date }}"
                                name="project_start_date"

                            />
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                        >Current stage (Please select)</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" value="Opportunity and Ideation" name="current_stage" {{($form_one_data->current_stage == 'Opportunity and Ideation') ? 'checked' : ''}}>
                                <label class="form-check-label">1. Opportunity and Ideation</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Preparation and Completion" name="current_stage" {{($form_one_data->current_stage == 'Preparation and Completion') ? 'checked' : ''}}>
                                <label class="form-check-label">2. Preparation and Completion</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Analysis and Design" name="current_stage" {{($form_one_data->current_stage == 'Analysis and Design') ? 'checked' : ''}}>
                                <label class="form-check-label">3. Analysis and Design</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Implementation Planning" name="current_stage" {{($form_one_data->current_stage == 'Implementation Planning') ? 'checked' : ''}}>
                                <label class="form-check-label">4. Implementation Planning</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Developing or Adopting Solution" name="current_stage" {{($form_one_data->current_stage == 'Developing or Adopting Solution') ? 'checked' : ''}}>
                                <label class="form-check-label">5. Developing or Adopting Solution</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" value="Piloting and Evidence Generation" name="current_stage" {{($form_one_data->current_stage == 'Piloting and Evidence Generation') ? 'checked' : ''}}>
                                <label class="form-check-label">6. Piloting and Evidence Generation</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" value="Package and Advocacy" name="current_stage" {{($form_one_data->current_stage == 'Package and Advocacy') ? 'checked' : ''}}>
                                <label class="form-check-label">7. Package and Advocacy</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Deploying" name="current_stage" {{($form_one_data->current_stage == 'Deploying') ? 'checked' : ''}}>
                                <label class="form-check-label">8. Deploying</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Scaling Up" name="current_stage" {{($form_one_data->current_stage == 'Scaling Up') ? 'checked' : ''}}>
                                <label class="form-check-label">9. Scaling Up</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage"  value="Handover or Complete" name="current_stage" {{($form_one_data->current_stage == 'Handover or Complete') ? 'checked' : ''}}>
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

                            />
                        </div>
                    </div>

                     <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                            <label>Technical and the interoperability standards</label>
                      <textarea class="form-control" maxlength="500" name="interoperability_standards" rows="5"
                          placeholder="Technical and the interoperability standards ... max length 500 characters" id="interoperability_standards" onkeyup="check_textarea(id)">{{ $form_one_data->interoperability_standards }}</textarea>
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
                                value="{{ $form_one_data->implementation_place }}"
                                name="implementation_place"
                                placeholder="Enter Places (category) of Implementation"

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
                                value="{{$form_one_data->piloted_institution }}"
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
                                value="{{ $form_one_data->piloting_duration }}"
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
                                placeholder="Enter Ownership [Person(s) / Organisation(s)]"
                                onkeyup="check_dataset(id)"
                            />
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
                                <input type="radio" id="licensing_type" name="licensing_type" value="No Licensing" {{($form_one_data->licensing_type == 'No Licensing') ? 'checked' : ''}}>
                                <label class="form-check-label">No Licensing</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Commercial" {{($form_one_data->licensing_type == 'Commercial') ? 'checked' : ''}}>
                                <label class="form-check-label">Commercial</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Freemium" {{($form_one_data->licensing_type == 'Freemium') ? 'checked' : ''}}>
                                <label class="form-check-label">Freemium</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Public Domain" {{($form_one_data->licensing_type == 'Public Domain') ? 'checked' : ''}}>
                                <label class="form-check-label">Public Domain</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Non-protective Free and Open Source Software" {{($form_one_data->licensing_type == 'Non-protective Free and Open Source Software') ? 'checked' : ''}}>
                                <label class="form-check-label">Non-protective Free and Open Source Software</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="protective Free and Open Source Software" {{($form_one_data->licensing_type == 'protective Free and Open Source Software') ? 'checked' : ''}}>
                                <label class="form-check-label">Protective Free and Open Source Software</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Owned by an entity of GoSL" {{($form_one_data->licensing_type == 'Owned by an entity of GoSL') ? 'checked' : ''}}>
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
                                <input type="file" class="custom-file-input" name="licensing_type_file_new" >
                                <label class="custom-file-label" for="customFile">Choose Licensing Type (.PDF or .docx files only, 5MB max file size)</label>
                            </div>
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
                                <input class="form-check-input" type="checkbox" name="user_category_other_check" id="user_category_other_check" {{ (($userCategories["UserCate"]['user_category_05']) ? 'checked' : '') }}/>
                                <label class="form-check-label"
                                >Other</label
                                >
                            </div>
                        </div>
                    </div>

                    @if ($userCategories["UserCate"]['user_category_05'])

                        <div class="form-row pl-3 pr-3" id="userCategoryOther">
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
                                value="{{ $form_one_data->code_link }}"
                                name="code_link"
                                placeholder="Enter Link to Code Documentation"
                                onkeyup="check_url(id)"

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
                                placeholder="Enter link to a demo of the solution"
                                onkeyup="check_url(id)"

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
                                placeholder="Enter link to the solution wiki page"
                                onkeyup="check_url(id)"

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
                        >Nature of the development</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature"  value="Bespoke" name="development_nature" {{($form_one_data->development_nature == 'Bespoke') ? 'checked' : ''}}>
                                <label class="form-check-label">Bespoke</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature"  value="Off_the_shelf" name="development_nature" {{($form_one_data->development_nature == 'Off_the_shelf') ? 'checked' : ''}}>
                                <label class="form-check-label">Off the shelf</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature"  value="Customised" name="development_nature" {{($form_one_data->development_nature == 'Customised') ? 'checked' : ''}}>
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
                                <input type="radio" id="software_nature" value="Stand-alone"name="software_nature" {{($form_one_data->software_nature == 'Stand-alone') ? 'checked' : ''}}>
                                <label class="form-check-label">Stand-alone</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" value="Web-based"name="software_nature" {{($form_one_data->software_nature == 'Web-based') ? 'checked' : ''}}>
                                <label class="form-check-label">Web-based</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" value="Predominantly Mobile-based"name="software_nature" {{($form_one_data->software_nature == 'Predominantly Mobile-based') ? 'checked' : ''}}>
                                <label class="form-check-label">Predominantly Mobile-based</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" value="Mixed" name="software_nature" {{($form_one_data->software_nature == 'Mixed') ? 'checked' : ''}}>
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
                                    <div class="input-group col-md-12 pr-3">
                                        <a href="{{ url('/FileDownload'.'/'.$allFiles2['files']['software_architectureFile']. '/'. $allFiles2['files']['software_architecturePath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Software Architecture Document </a>
                                    </div>
                                </div>
                            @endif

                            <div class="form-row pl-3 pr-3" id="software_architecture_new_file">
                                <div class="form-group col-md-12 pr-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="software_architecture_new_file" >
                                        <label class="custom-file-label" for="customFile">Choose Software Architecture (.PDF or .docx files only, 5MB max file size)</label>
                                    </div>
                                    @if ($errors->has('software_architecture_new_file'))
                                        <span class="text-danger">{{ $errors->first('software_architecture_new_file') }}</span>
                                    @endif
                                </div>
                            </div>

                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label
                            >Database structure:</label
                            >
                            @if (($allFiles2['files']['database_structureFile']))
                                <div class="form-row pl-3 pr-3 mb-3">
                                    <div class="input-group col-md-12 pr-3">
                                        <a href="{{ url('/FileDownload'.'/'.$allFiles2['files']['database_structureFile']. '/'. $allFiles2['files']['database_structurePath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Database structure Document </a>
                                    </div>
                                </div>
                            @endif

                            <div class="form-row pl-3 pr-3" id="database_structure_new_file">
                                <div class="form-group col-md-12 pr-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="database_structure_new_file" >
                                        <label class="custom-file-label" for="customFile">Choose Database Structure (.PDF or .docx files only, 5MB max file size)</label>
                                    </div>
                                    @if ($errors->has('database_structure_new_file'))
                                        <span class="text-danger">{{ $errors->first('database_structure_new_file') }}</span>
                                    @endif
                                </div>
                            </div>

                        </div>


                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label
                            >Technical and the interoperability standards used:</label>
                            @if (($allFiles2['files']['technical_standardsFile']))
                                <div class="form-row pl-3 pr-3 mb-3">
                                    <div class="input-group col-md-12 pr-3">
                                        <a href="{{ url('/FileDownload'.'/'.$allFiles2['files']['technical_standardsFile']. '/'. $allFiles2['files']['technical_standardsPath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download Technical and the interoperability Document </a>
                                    </div>
                                </div>
                            @endif

                            <div class="form-row pl-3 pr-3" id="technical_standards_file_new">
                                <div class="form-group col-md-12 pr-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="technical_standards_file_new" >
                                        <label class="custom-file-label" for="customFile">Choose Technical and interoperability standards (.PDF or .docx files only, 5MB max file size)</label>
                                    </div>
                                    @if ($errors->has('technical_standards_file_new'))
                                        <span class="text-danger">{{ $errors->first('technical_standards_file_new') }}</span>
                                    @endif
                                </div>
                            </div>

                        </div>



                        <div class="form-group col-md-6 pr-3">
                            <label
                            >System Security Certificates:</label
                            >
                            @if (($allFiles2['files']['security_certificatesFile']))
                                <div class="form-row pl-3 pr-3 mb-3">
                                    <div class="input-group col-md-12 pr-3">
                                        <a href="{{ url('/FileDownload'.'/'.$allFiles2['files']['security_certificatesFile']. '/'. $allFiles2['files']['security_certificatesPath'] ) }}" class="btn btn-primary" value="Download"><i class="bi bi-file-earmark-arrow-down-fill" style=""></i> &nbsp;Download System Security Certificates Document </a>
                                    </div>
                                </div>
                            @endif

                            <div class="form-row pl-3 pr-3" id="security_certificates_file_new">
                                <div class="form-group col-md-12 pr-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="security_certificates_file_new" >
                                        <label class="custom-file-label" for="customFile">Choose Security Certificates (.PDF or .docx files only, 5MB max file size)</label>
                                    </div>
                                    @if ($errors->has('security_certificates_file_new'))
                                        <span class="text-danger">{{ $errors->first('security_certificates_file_new') }}</span>
                                    @endif
                                </div>
                            </div>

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
                                <input class="form-check-input" type="checkbox" name="funding_source_01" valu="GoSL" {{ (($funding_sources["source"]['funding_source_01'] == 'GoSL') ? 'checked' : '') }}/>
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
                                value="{{ $form_one_data->development_cost }}"
                                name="development_cost"
                                placeholder="Enter Approximate cost of development"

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
                            >Contact Number</label
                            >
                            <input
                                type="tel"
                                pattern="[0-9]{10}"
                                class="form-control"
                                name="principal_contact"
                                value="{{$form_one_data->principal_contact }}"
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
                                value="{{ $form_one_data->principal_email }}"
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
                                value="{{ $form_one_data->developer_name }}"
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
                                value="{{ $form_one_data->developer_contact }}"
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
                                value="{{$form_one_data->developer_email }}"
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

                            @if ($errors->has('user_agree'))
                                <span class="text-danger">You need to accept the agreement</span>
                            @endif
                            <!-- Need To Add Digital Signature -->

                        </div>
                    </div>
                    <div class="form-row pl-3 pr-3">
                        @if ($errors->has('signed'))
                            <span class="text-danger">{{ $errors->first('signed') }}</span>
                        @endif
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
                                value="{{ $form_one_data->applicant_name }}"
                                name="applicant_name"
                                id="applicant_name"
                                onkeyup="check_string(id)"
                            />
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
                                value="{{ $form_one_data->applicant_contact }}"
                                name="applicant_contact"
                                placeholder="0771234567 (10 Digits Only)"
                                maxlength="10"
                            />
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
                                value="{{$form_one_data->applicant_email }}"
                                name="applicant_email"
                                id="applicant_email"
                                onkeyup="check_email(id)"
                            />
                            <span id="span_applicant_email" class="text-danger"></span>

                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label
                            >Designation *</label
                            >
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $form_one_data->applicant_designation }}"
                                name="applicant_designation"
                                id="applicant_designation"
                                onkeyup="check_string(id)"
                            />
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
                                value="{{ $form_one_data->email_of_head }}"
                                name="email_of_head"
                                id="email_of_head"
                                onkeyup="check_email(id)"
                            />
                            <span id="span_email_of_head" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label
                            >Application Submitted Date *</label
                            >
                            <input
                                type="text"
                                class="form-control dates"
                                style="pointer-events: none"
                                value="{{ $form_one_data->date }}"
                                name="date"
                                readonly

                            />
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
                            <label
                            >Comments</label
                            >
                            <textarea class="form-control"   name="comments_of_head" rows="9" placeholder="Enter Your Comments">{{$form_one_data->comment }}</textarea>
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
                                value="{{ $form_one_data->name_of_head }}"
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
                                value="{{ $form_one_data->designation_of_head }}"
                                placeholder="Enter Designation"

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
                                value="{{$form_one_data->approve_revert_date }}"
                                placeholder="YYYY-MM-DD"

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

                            <?php }else if($form_one_data->status == 3) {
                                ?><h3><span class="badge badge-warning">Reverted</span></h3><?php
                                 } else {
                                 ?><h3><span class="badge badge-warning">Pending</span></h3><?php
                            }  ?>
                        </div>


                    </div>


                    <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"><u>MoH Verification</u></label>
                        @if ($form_one_data->moh_updated)

                            <div class="form-group col-md-6 pr-3">
                                <label
                                >MOH Status Update Date</label
                                >
                                <input
                                    type="text"
                                    class="form-control dates"
                                    name="moh_updated"
                                    value="{{date('Y-m-d',strtotime($form_one_data->moh_updated)) }}"

                                />
                                @if ($errors->has('moh_updated'))
                                    <span class="text-danger">{{ $errors->first('moh_updated') }}</span>
                                @endif
                            </div>
                        @else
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

                        @endif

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
                    </div>


                    <!--  <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-6 pr-3">
                          <label>Recommended and forwarded,<br>Digital Signature of the Head of the institution, Head of decentralised unit/ special
campaign :</label
                          >
                          <?php if($form_one_data->status == Null) { ?>
                        <div id="sig"></div>
                        <textarea id="signature" name="signed" style="display: none"></textarea>
                      <br>
                        <button id="clear" class="btn btn-danger">Clear Signature</button>
<?php }  else { ?>
                        <img class="img-fluid pad" onContextMenu="return false;" src="{{ $form_one_data->signature_of_head }}">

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
                      <textarea class="form-control"  name="comments_of_head" rows="9" placeholder="Enter Your Comments">{{ $form_one_data->comment }}</textarea>
                          @if ($errors->has('comments_of_head'))
                        <span class="text-danger">{{ $errors->first('comments_of_head') }}</span>
                          @endif
                    </div>


                  </div> -->

                    <!--   <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Name</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="name_of_head"
                            value="{{ $form_one_data->name_of_head }}"
                            placeholder="Enter Name"
                          />
                          @if ($errors->has('name_of_head'))
                        <span class="text-danger">{{ $errors->first('name_of_head') }}</span>
                          @endif
                    </div>

                    <div class="form-group col-md-6 pr-3">
                      <label
                        >Designation</label
                      >
                      <input
                        type="text"
                        class="form-control"
                        name="designation_of_head"
                        value="{{ $form_one_data->designation_of_head }}"
                            placeholder="Enter Designation"
                          />
                          @if ($errors->has('designation_of_head'))
                        <span class="text-danger">{{ $errors->first('designation_of_head') }}</span>
                         @endif
                    </div>
                  </div> -->

                    <div class="form-row pl-3 pr-3">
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
                            readonly
                          />
                          @if ($errors->has('email_of_head'))
                            <span class="text-danger">{{ $errors->first('email_of_head') }}</span>
                          @endif
                        </div> -->

                        <!--         <div class="form-group col-md-6 pr-3">
                          <label
                            >Date</label
                          >
                          <input
                            type="text"
                            class="form-control dates"
                            name="approve_revert_date"
                            value="{{$form_one_data->approve_revert_date }}"

                          />
                          @if ($errors->has('approve_revert_date'))
                            <span class="text-danger">{{ $errors->first('approve_revert_date') }}</span>
                          @endif
                        </div>
<?php if($form_one_data->status == Null) { ?>
                            <div class=" form-group col-md-6 pr-3 pl-3 pb-3 bg-secondary">

                    <label for="exampleSelectBorder" class="h5" >Approve or Reject</label>
                    <select class="custom-select h4 form-control" name="status" id="exampleSelectBorder">
                       <option class="text-muted" selected disabled>Approve or Reject</option>
                      <option class="text-success h4" value="1">Approve</option>
                      <option class="text-danger h4" value="0">Reject</option>
                    </select>
                    </div>
<?php }  else { ?>
                            <div class=" form-group col-md-6 pr-3 pl-3 pb-3">
                              <label for="exampleSelectBorder" >Status</label>
<?php if($form_one_data->status == 1) { ?>
                            <h3><span class="badge badge-success">Approved</span></h3>
<?php      } else { ?>
                            <h3><span class="badge badge-danger">Rejected</span></h3>
                                                    </div>
<?php } } ?>    -->

                    </div>

                </div>

            </form>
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

    });


    $(document).ready(function() {

        $("#add").click(function() {
            var name = $("#name").val();
            var email = $("#email").val();
            if(!(name == "" || email=="" )){
                $("#cardBody").show();

                var ligne = "<tr><td><input type='checkbox' id='devChecked' name='select'></td><td>" + name + "</td><td>" + email + "</td></tr>";
                $("table.test").append(ligne);
                $("#name").val('');
                $("#email").val('');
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




