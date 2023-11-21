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
                            <label>Health Institution Name</label>
                            <select id="Institute_id" class="form-control select2bs4" style="width: 100%;" name="HIN" disabled>
                                <option value="">{{ $form_one_data->institution_name }}</option>

                            </select>
                            @if ($errors->has('HIN'))
                                <span class="text-danger ">{{ $errors->first('HIN') }}</span>
                            @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                            <label
                            >Health Institution Type</label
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
                            <label> (Longitude)</label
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
                            <label> (Latitude)</label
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
                            <label> (Address)</label>
                             <select class="form-control select2bs4" id="institution_location" style="width: 100%;" name="institution_location" disabled>
                                <option value="">{{ $form_one_data->institution_location }}</option>
                            </select>
                            @if ($errors->has('institution_location'))
                                <span class="text-danger">{{ $errors->first('institution_location') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">


                        <div class="form-group col-md-3 pr-3">
                            <label
                            >No Of Health Care Workers</label
                            >
                            <input
                                type="number"
                                class="form-control"
                                name="no_of_workers"
                                value="{{ $form_one_data->no_of_workers }}"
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
                                value="{{ $form_one_data->no_of_facilities }}"
                                placeholder="Enter Facilities of the Institution"
                                id="no_of_facilities"
                                
                            />
                            @if ($errors->has('no_of_facilities'))
                                <span class="text-danger">{{ $errors->first('no_of_facilities') }}</span>
                            @endif
                            <span id="span_no_of_facilities" class="text-danger"></span>
                        </div>

                        {{-- <div class="form-group col-md-6 pr-3">
                            <label
                            >Health Focus Area</label
                            >
                            <input
                                type="text"
                                class="form-control"
                                name="focus_area"
                                value="{{ $form_one_data->focus_area }}"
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
                                name="system_name"
                                value="{{ $form_one_data->system_name }}"
                                placeholder="Enter Name of the Health Information System/Digital Health Solution"
                                id="system_name"
                                onkeyup="check_dataset(id)"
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
                                value="{{ $form_one_data->version }}"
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
                                value="{{ $form_one_data->release_year }}"
                                placeholder="Enter Release Year"
                                onkeyup="check_number(id)"

                            />
                            @if ($errors->has('release_year'))
                                <span class="text-danger">{{ $errors->first('release_year') }}</span>
                            @endif
                            <span id="span_release_year" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                            <label class="form-lable col-md-12"
                            >The Primary Purpose Of the Solution</label
                            >
                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" value="Academic(Research)" name="primary_purpose" {{ $form_one_data->primary_purpose == 'Academic(Research)' ? 'checked' : ''}} >
                                    <label class="form-check-label"
                                    >Academic (Research)</label>
                                </div>
                            </div>

                            <div class="form-group col-md-6">
                                <div class="icheck-primary d-inline">
                                    <input type="radio" id="primary_purpose" value="Operational" name="primary_purpose" {{ $form_one_data->primary_purpose == 'Operational' ? 'checked' : ''}} >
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
                            <label
                            >Main Scope (e.g.: NCD, MCH, Medical
                                Supplies)/Overview of digital health
                                Implementation</label
                            >
                            <input
                                type="text"
                                class="form-control"
                                name="main_scope"
                                value="{{ $form_one_data->main_scope }}"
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
                            <label
                            >What is the Key Health System Challenge addressed by
                                the Digital Health Intervention?</label
                            >
                              <input
                            type="text-"
                            class="form-control"
                            name="proposal_intervention"
                            value="{{ $form_one_data->proposal_intervention }}"
                            placeholder="Enter Your Answer"
                          />
                            {{-- <textarea class="form-control"  name="proposal_intervention" rows="5" placeholder="Enter ..." maxlength="500" id="proposal_intervention" onkeyup="check_textarea(id)">{{ $form_one_data->proposal_intervention }}</textarea> --}}
                            @if ($errors->has('proposal_intervention'))
                                <span class="text-danger">{{ $errors->first('proposal_intervention') }}</span>
                            @endif
                            <span id="span_proposal_intervention" class="text-danger"></span>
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
                                name="system_challenges"
                                value="{{ $form_one_data->system_challenges }}"
                                placeholder="Enter Health system challenges.. Max length 255 characters"
                                maxlength="255"
                                id="system_challenges"
                                onkeyup="check_dataset(id)"
                            />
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
                            <input
                                type="text"
                                class="form-control"
                                name="system_category"
                                value="{{ $form_one_data->system_category }}"
                                placeholder="ICT system that delivers one or more of the Digital Health Interventions"
                                maxlength="255"
                                id="system_category"
                                onkeyup="check_dataset(id)"
                            />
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
                            <textarea class="form-control"  name="proposed_solution" rows="5" placeholder="Enter ..." maxlength="500" id="proposed_solution" onkeyup="check_textarea(id)">{{ $form_one_data->proposed_solution }}</textarea>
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
                                value="{{ $form_one_data->rationale_of_proposed_solution }}"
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
                                <input type="file" class="custom-file-input" name="rationale_of_proposed_solution_file_new" >
                                <label class="custom-file-label" for="customFile">Choose proposed solution (.PDF or .docx files only, 5MB max file size)</label>
                            </div>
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
                                value="{{ $form_one_data->other_systems }}"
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
                                value="{{ $form_one_data->project_start_date }}"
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
                                <input type="radio" id="current_stage" value="Opportunity and Ideation" name="current_stage" {{ $form_one_data->current_stage == 'Opportunity and Ideation' ? 'checked' : ''}} >
                                <label class="form-check-label">1. Opportunity and Ideation</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Preparation and Completion" {{ $form_one_data->current_stage == 'Preparation and Completion' ? 'checked' : ''}} >
                                <label class="form-check-label">2. Preparation and Completion</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Analysis and Design" {{ $form_one_data->current_stage == 'Analysis and Design' ? 'checked' : ''}} >
                                <label class="form-check-label">3. Analysis and Design</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Implementation Planning" {{ $form_one_data->current_stage == 'Implementation Planning' ? 'checked' : ''}} >
                                <label class="form-check-label">4. Implementation Planning</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Developing or Adopting Solution" {{$form_one_data->current_stage == 'Developing or Adopting Solution' ? 'checked' : ''}} >
                                <label class="form-check-label">5. Developing or Adopting Solution</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Piloting and Evidence Generation" {{ $form_one_data->current_stage == 'Piloting and Evidence Generation' ? 'checked' : ''}} >
                                <label class="form-check-label">6. Piloting and Evidence Generation</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Package and Advocacy" {{$form_one_data->current_stage == 'Package and Advocacy' ? 'checked' : ''}} >
                                <label class="form-check-label">7. Package and Advocacy</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Deploying" {{$form_one_data->current_stage == 'Deploying' ? 'checked' : ''}} >
                                <label class="form-check-label">8. Deploying</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Scaling Up" {{$form_one_data->current_stage == 'Scaling Up' ? 'checked' : ''}} >
                                <label class="form-check-label">9. Scaling Up</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Handover or Complete" {{ $form_one_data->current_stage == 'Handover or Complete' ? 'checked' : ''}} >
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
                                value="{{ $form_one_data->data_standards }}"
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
                                value="{{ $form_one_data->security_standards }}"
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
                            >Places (Category) of Proposed Implementation</label
                            >
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $form_one_data->implementation_place }}"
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
                                value="{{ $form_one_data->ownership }}"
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
                                <input type="radio" id="licensing_type" name="licensing_type" value="No Licensing" {{ $form_one_data->licensing_type == 'No Licensing' ? 'checked' : ''}} >
                                <label class="form-check-label">No Licensing</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Commercial" {{$form_one_data->licensing_type == 'Commercial' ? 'checked' : ''}} >
                                <label class="form-check-label">Commercial</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Freemium" {{$form_one_data->licensing_type == 'Freemium' ? 'checked' : ''}} >
                                <label class="form-check-label">Freemium</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Public Domain" {{$form_one_data->licensing_type == 'Public Domain' ? 'checked' : ''}} >
                                <label class="form-check-label">Public Domain</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Non-protective Free and Open Source Software" {{ $form_one_data->licensing_type == 'Non-protective Free and Open Source Software' ? 'checked' : ''}} >
                                <label class="form-check-label">Non-protective Free and Open Source Software</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="protective Free and Open Source Software" {{$form_one_data->licensing_type == 'protective Free and Open Source Software' ? 'checked' : ''}} >
                                <label class="form-check-label">Protective Free and Open Source Software</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Owned by an entity of GoSL" {{$form_one_data->licensing_type == 'Owned by an entity of GoSL' ? 'checked' : ''}} >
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
                                value="{{ $form_one_data->code_link }}"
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
                                value="{{ $form_one_data->demo_link }}"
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
                                value="{{ $form_one_data->wiki_link }}"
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
                                <input type="radio" id="development_nature" name="development_nature" value="Bespoke" {{$form_one_data->development_nature == 'Bespoke' ? 'checked' : ''}} >
                                <label class="form-check-label">Bespoke</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Off_the_shelf" {{$form_one_data->development_nature == 'Off_the_shelf' ? 'checked' : ''}} >
                                <label class="form-check-label">Off the shelf</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Customised" {{$form_one_data->development_nature == 'Customised' ? 'checked' : ''}} >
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
                                <input type="radio" id="software_nature" name="software_nature" value="Stand-alone" {{$form_one_data->software_nature == 'Stand-alone' ? 'checked' : ''}} >
                                <label class="form-check-label">Stand-alone</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Web-based" {{$form_one_data->software_nature == 'Web-based' ? 'checked' : ''}} >
                                <label class="form-check-label">Web-based</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Predominantly Mobile-based" {{$form_one_data->software_nature == 'Predominantly Mobile-based' ? 'checked' : ''}} >
                                <label class="form-check-label">Predominantly Mobile-based</label>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Mixed" {{$form_one_data->software_nature == 'Mixed' ? 'checked' : ''}} >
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
                            >Approximate cost of Development in LKR</label
                            >
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $form_one_data->development_cost}}"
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
                                value="{{ $form_one_data->conflicts }}"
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
                                value="{{ $form_one_data->implementation_mechanism}}"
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
                                value="{{ $form_one_data->training_support }}"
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
                                value="{{$form_one_data->investment_partner }}"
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
                                value="{{ $form_one_data->investor_contact }}"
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
                                value="{{ $form_one_data->investor_email }}"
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
                                value="{{ $form_one_data->implementing_partner }}"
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
                                value="{{ $form_one_data->implementor_contact }}"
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
                                value="{{ $form_one_data->implementor_email }}"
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
                        <div class="form-group col-md-9 pr-3">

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
                                value="{{ $form_one_data->applicant_name }}"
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
                                value="{{ $form_one_data->applicant_contact }}"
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
                                value="{{ $form_one_data->applicant_email }}"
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
                                value="{{ $form_one_data->applicant_designation }}"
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
                                value="{{ $form_one_data->email_of_head }}"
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
                                style="pointer-events: none"
                                name="date"
                                placeholder="YYYY-MM-DD"
                                value="{{$form_one_data->date }}"
                                readonly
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
                            >Name of the Approver *</label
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
                        <?php if($form_one_data->status == Null) { ?>
                        <div class=" form-group col-md-6 pr-3 pl-3 pb-3">

                            <label for="exampleSelectBorder" >Head of Institution Status Update</label>
                            <h3><span class="badge badge-warning">Pending</span></h3>
                        </div>
                        <?php }  else { ?>
                        <div class=" form-group col-md-6 pr-3 pl-3 pb-3">
                            <label for="exampleSelectBorder" >Head of Institution Status Update</label>
                                <?php if($form_one_data->status == 1) { ?>
                            <h3><span class="badge badge-success">Approved</span></h3>

                        <?php      } else if($form_one_data->status == 2){ ?>
                        <h3><span class="badge badge-danger">Rejected</span></h3>

                        <?php }else {
                            ?><h3><span class="badge badge-warning">Reverted</span></h3><?php
                                                                                        }
                        ?></div><?php
                } ?>
                    </div>





                <div class="form-row pl-3 pr-3">
                    <label class="form-lable col-md-12"><u>MoH Verification</u></label>
                    <div class="form-group col-md-6 pr-3">
                        <label>MOH Status Update Date</label>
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
                        <?php      } else if($form_one_data->moh_status == 2) { ?>
                        <h3><span class="badge badge-danger">Rejected</span></h3>
                        <?php }else {
                            ?><h3><span class="badge badge-warning">Reverted</span></h3><?php
                                                                                        } } ?>
                    </div>

                </div>

                {{--                    </div>--}}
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





</script>




