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
                      Systems
                    </h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->

                  <form action={{ route('form.form_one') }} method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">

                      <?php json_encode($allInstitutions); ?>
                          <label
                            >Health Institution Name</label>
                          <select id="Institute_id" class="form-control select2bs4" style="width: 100%;" name="HIN">
                            <option selected="selected" disabled>Select health institution Name</option>

                            @for ($i = 0; $i < count($allInstitutions); $i++)

                <option value="{{ $allInstitutions[$i]['attributes']['objectid_1'] }}" data-type="{{ $allInstitutions[$i]['attributes']['hospital_c'] }}" data-x="{{ $allInstitutions[$i]['attributes']['x_coordina'] }}"  data-y="{{ $allInstitutions[$i]['attributes']['y_coordina'] }}" data-address="{{ $allInstitutions[$i]['attributes']['address'] }}">{{ $allInstitutions[$i]['attributes']['hospital_n'] }}</option>
                                    @endfor

                          </select>
                          @if ($errors->has('HIN'))
                             <span class="text-danger ">{{ $errors->first('HIN') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Health Institution Type</label
                          >
                          <select class="form-control select2bs4" id="institution_type" style="width: 100%;" name="institution_type">
                            <option selected="selected" disabled>Select health Institution Type</option>

                               @for ($k = 0; $k < count($allInstitutions); $k++)

                <option value="{{ $allInstitutions[$k]['attributes']['hospital_c'] }}" data-type="{{ $allInstitutions[$k]['attributes']['objectid_1'] }}">{{ $allInstitutions[$k]['attributes']['hospital_c'] }}</option>
                                    @endfor

                          </select>
                          @if ($errors->has('institution_type'))
                              <span class="text-danger">{{ $errors->first('institution_type') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">

                        <div class="form-group col-md-3 pr-3">
                          <label>Health Institution Location (Longitude)</label
                        >
                          <input
                            type="text"
                            class="form-control"
                            id="long"
                            value="{{ old('long') }}"
                            placeholder="Enter Longitude"
                            name="long"
                          />
                        </div>

                        <div class="form-group col-md-3 pr-3">
                          <label>Health Institution Location (Latitude)</label
                        >
                          <input
                            type="text"
                            class="form-control"
                            name="lat"
                            id="lat"
                            value="{{ old('lat') }}"
                            placeholder="Enter Latitude"
                          />
                        </div>

                         <div class="form-group col-md-6 pr-3">
                          <label
                            >Health Institution Location (Address)</label
                          >

                          <select class="form-control select2bs4" id="institution_location" style="width: 100%;" name="institution_location">
                            <option selected="selected" disabled>Select health Institution Location</option>
                             @for ($y = 0; $y < count($allInstitutions); $y++)

            <option value="{{ $allInstitutions[$y]['attributes']['address'] }}" data-address="{{ $allInstitutions[$y]['attributes']['objectid_1'] }}">{{ $allInstitutions[$y]['attributes']['address'] }}</option>
                                    @endfor
                          </select>
                          @if ($errors->has('institution_location'))
                              <span class="text-danger">{{ $errors->first('institution_location') }}</span>
                          @endif
                        </div>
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
                            value="{{ old('system_name') }}"
                            placeholder="Enter Name of the Health Information System/Digital Health Solution"
                          />
                          @if ($errors->has('system_name'))
                          <span class="text-danger">{{ $errors->first('system_name') }}</span>
                      @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Health Focus Area</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="focus_area"
                            value="{{ old('focus_area') }}"
                            placeholder="Enter Health Focus Area"
                          />
                          @if ($errors->has('focus_area'))
                          <span class="text-danger">{{ $errors->first('focus_area') }}</span>
                      @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Health System Category</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="system_category"
                            value="{{ old('system_category') }}"
                            placeholder="Enter Health system category"
                          />
                          @if ($errors->has('system_category'))
                          <span class="text-danger">{{ $errors->first('system_category') }}</span>
                      @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Health System Challenges</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="system_challenges"
                            value="{{ old('system_challenges') }}"
                            placeholder="Enter Health system challenges"
                          />
                          @if ($errors->has('system_challenges'))
                          <span class="text-danger">{{ $errors->first('system_challenges') }}</span>
                      @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-3 pr-3">
                          <label >Version</label>
                          <input
                            type="text"
                            class="form-control"
                            name="version"
                            value="{{ old('version') }}"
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
                            id="datepicker"
                            value="{{ old('release_year') }}"
                            placeholder="Enter Release Year"
                          />
                          @if ($errors->has('release_year'))
                          <span class="text-danger">{{ $errors->first('release_year') }}</span>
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
                            value="{{ old('no_of_workers') }}"
                            placeholder="Enter No of health care workers"
                          />
                          @if ($errors->has('no_of_workers'))
                          <span class="text-danger">{{ $errors->first('no_of_workers') }}</span>
                      @endif
                        </div>

                        <div class="form-group col-md-3 pr-3">
                          <label
                            >No Of Facilities</label
                          >
                          <input
                            type="number"
                            class="form-control"
                            name="no_of_facilities"
                            value="{{ old('no_of_facilities') }}"
                            placeholder="Enter No of facilities"
                          />
                          @if ($errors->has('no_of_facilities'))
                          <span class="text-danger">{{ $errors->first('no_of_facilities') }}</span>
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
                            value="{{ old('main_scope') }}"
                            placeholder="Enter Main Scope/Overview of digital health Implementation"
                          />
                          @if ($errors->has('main_scope'))
                          <span class="text-danger">{{ $errors->first('main_scope') }}</span>
                      @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >The Primary Purpose Of the Solution</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="primary_purpose" value="Academic(Research)" name="primary_purpose" {{(old('primary_purpose') == 'Academic(Research)') ? 'checked' : ''}}>
                                <label class="form-check-label"
                                >Academic (Research)</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="primary_purpose" value="Operational" name="primary_purpose" {{(old('primary_purpose') == 'Operational') ? 'checked' : ''}}>
                                <label class="form-check-label">Operational</label>
                          </div>
                        </div>
                        @if ($errors->has('primary_purpose'))
                           <span class="text-danger">{{ $errors->first('primary_purpose') }}</span>
                        @endif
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
                            name="project_start_date"
                            value="{{ old('project_start_date') }}"
                            placeholder="YYYY-MM-DD"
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
               <input type="radio" id="current_stage" value="Opportunity and Ideation" name="current_stage" {{(old('current_stage') == 'Opportunity and Ideation') ? 'checked' : ''}}>
                                <label class="form-check-label">1. Opportunity and Ideation</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Preparation and Completion" {{(old('current_stage') == 'Preparation and Completion') ? 'checked' : ''}}>
                                <label class="form-check-label">2. Preparation and Completion</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Analysis and Design" {{(old('current_stage') == 'Analysis and Design') ? 'checked' : ''}}>
                                <label class="form-check-label">3. Analysis and Design</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Implementation Planning" {{(old('current_stage') == 'Implementation Planning') ? 'checked' : ''}}>
                                <label class="form-check-label">4. Implementation Planning</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Developing or Adopting Solution" {{(old('current_stage') == 'Developing or Adopting Solution') ? 'checked' : ''}}>
                                <label class="form-check-label">5. Developing or Adopting Solution</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Piloting and Evidence Generation" {{(old('current_stage') == 'Piloting and Evidence Generation') ? 'checked' : ''}}>
                                <label class="form-check-label">6. Piloting and Evidence Generation</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Package and Advocacy" {{(old('current_stage') == 'Package and Advocacy') ? 'checked' : ''}}>
                                <label class="form-check-label">7. Package and Advocacy</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Deploying" {{(old('current_stage') == 'Deploying') ? 'checked' : ''}}>
                                <label class="form-check-label">8. Deploying</label>
                          </div>
                      </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Scaling Up" {{(old('current_stage') == 'Scaling Up') ? 'checked' : ''}}>
                                <label class="form-check-label">9. Scaling Up</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="current_stage" name="current_stage" value="Handover or Complete" {{(old('current_stage') == 'Handover or Complete') ? 'checked' : ''}}>
                                <label class="form-check-label">10. Handover or Complete</label>
                          </div>
                        </div>
                        @if ($errors->has('current_stage'))
                           <span class="text-danger">{{ $errors->first('current_stage') }}</span>
                        @endif
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          ><u>Summary of the proposal</u></label
                        >
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >What are the Health System Challenges addressed by
                            the Digital Health Intervention?</label
                          >
                         <!--  <input
                            type="text-"
                            class="form-control"
                            name="proposal_intervention"
                            value="{{ old('proposal_intervention') }}"
                            placeholder="Enter Your Answer"
                          /> -->
                            <textarea class="form-control"  name="proposal_intervention" rows="5" placeholder="Enter ...">{{ old('proposal_intervention') }}</textarea>
                          @if ($errors->has('proposal_intervention'))
                             <span class="text-danger">{{ $errors->first('proposal_intervention') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Proposed Solution</label
                          >
                        <!--   <input
                            type="text"
                            class="form-control"
                            name="proposed_solution"
                            value="{{ old('proposed_solution') }}"
                            placeholder="Enter Your Solution"
                          /> -->
                             <textarea class="form-control"  name="proposed_solution" rows="5" placeholder="Enter ...">{{ old('proposed_solution') }}</textarea>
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
                            name="rationale_of_proposed_solution"
                            value="{{ old('rationale_of_proposed_solution') }}"
                            placeholder="Enter Your Solution"
                          />
                          @if ($errors->has('rationale_of_proposed_solution'))
                          <span class="text-danger">{{ $errors->first('rationale_of_proposed_solution') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3 mb-3">
                        <div class="input-group col-md-5 pr-3">
                          <input type="file" name="rationale_of_proposed_solution_file" class="form-control"/>
                        </div>
                        @if ($errors->has('rationale_of_proposed_solution_file'))
                             <span class="text-danger">{{ $errors->first('rationale_of_proposed_solution_file') }}</span>
                          @endif
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >What other system do you interoperate with?</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="other_systems"
                            placeholder="Enter Your Answer"
                            value="{{ old('other_systems') }}"
                          />
                          @if ($errors->has('other_systems'))
                             <span class="text-danger">{{ $errors->first('other_systems') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >What information security standards does your
                            digital health project use?</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="security_standards"
                            value="{{ old('security_standards') }}"
                            placeholder="Enter Your Answer"
                          />
                          @if ($errors->has('security_standards'))
                              <span class="text-danger">{{ $errors->first('security_standards') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Places (category) of Implementation</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ old('implementation_place') }}"
                            name="implementation_place"
                            placeholder="Enter Places (category) of Implementation"
                          />
                          @if ($errors->has('implementation_place'))
                             <span class="text-danger">{{ $errors->first('implementation_place') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3 mb-3">
                        <label class="form-lable col-md-12"
                          ><u>Copyright Details</u></label
                        >
                        <label class="form-lable col-md-12"
                          >Licensing Type* (Please attach the licensing
                          document)</label
                        >
                        <div class="input-group col-md-5 pr-3">
                          <input type="file" id="licensing_type_file" name="licensing_type_file" class="form-control" style="display:"/>
                        </div>
                        @if ($errors->has('licensing_type_file'))
                        <span class="text-danger">{{ $errors->first('licensing_type_file') }}</span>
                     @endif
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="No Licensing" {{(old('licensing_type') == 'No Licensing') ? 'checked' : ''}}>
                                <label class="form-check-label">No Licensing</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Commercial" {{(old('licensing_type') == 'Commercial') ? 'checked' : ''}}>
                                <label class="form-check-label">Commercial</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Freemium" {{(old('licensing_type') == 'Freemium') ? 'checked' : ''}}>
                                <label class="form-check-label">Freemium</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Public Domain" {{(old('licensing_type') == 'Public Domain') ? 'checked' : ''}}>
                                <label class="form-check-label">Public Domain</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Non-protective Free and Open Source Software" {{(old('licensing_type') == 'Non-protective Free and Open Source Software') ? 'checked' : ''}}>
                                <label class="form-check-label">Non-protective Free and Open Source Software</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="protective Free and Open Source Software" {{(old('licensing_type') == 'protective Free and Open Source Software') ? 'checked' : ''}}>
                                <label class="form-check-label">Protective Free and Open Source Software</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="licensing_type" name="licensing_type" value="Owned by an entity of GoSL" {{(old('licensing_type') == 'Owned by an entity of GoSL') ? 'checked' : ''}}>
                                <label class="form-check-label">Owned by an entity of GoSL</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        @if ($errors->has('licensing_type'))
                            <span class="text-danger">{{ $errors->first('licensing_type') }}</span>
                        @endif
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
                            value="{{ old('ownership') }}"
                            placeholder="Enter Ownership [Person(s) / Organisation(s)]"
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
                            <input class="form-check-input" type="checkbox" value="Local government" name="owners_category_01"  {{ (! empty(old('owners_category_01')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Local government</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="NGO" name="owners_category_02"  {{ (! empty(old('owners_category_02')) ? 'checked' : '') }}/>
                            <label class="form-check-label">NGO</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="Provincial Department of Health Services" name="owners_category_03"  {{ (! empty(old('owners_category_03')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Provincial Department of Health Services</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="Private Organisation" name="owners_category_04"  {{ (! empty(old('owners_category_04')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Private Organisation</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-5 pr-3">
                          <label
                            >Other (Please Specify)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="owners_category_05"
                            value="{{ old('owners_category_05') }}"
                            placeholder="Enter Other Owner Category"
                          />
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Front user category of the proposing system</label
                        >
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_01" value="Medical Administrators" {{ (! empty(old('user_category_01')) ? 'checked' : '') }} />
                            <label class="form-check-label"
                              >Medical Administrators</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_02" value="Clinicians" {{ (! empty(old('user_category_02')) ? 'checked' : '') }}/>
                            <label class="form-check-label">Clinicians</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_03" value="Nurses" {{ (! empty(old('user_category_03')) ? 'checked' : '') }}/>
                            <label class="form-check-label">Nurses</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="user_category_04" value="Paramedical professions supplementary to medicine" {{ (! empty(old('user_category_04')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Paramedical professions supplementary to
                              medicine</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-5 pr-3">
                          <label
                            >Other (Please Specify)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="user_category_05"
                            value="{{ old('user_category_05') }}"
                            placeholder="Enter Other Front User Category"
                          />
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Deliverables (Can select more than one)</label
                        >
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_01" value="Executable software" {{ (! empty(old('deliverables_01')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Executable software</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_02" value="Licences" {{ (! empty(old('deliverables_02')) ? 'checked' : '') }}/>
                            <label class="form-check-label">Licences</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_03" value="User Manual (for front end uses)" {{ (! empty(old('deliverables_03')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >User Manual (for front end uses)</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_04" value="Development Guide" {{ (! empty(old('deliverables_04')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Development Guide</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_05" value="Technical Manual" {{ (! empty(old('deliverables_05')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Technical Manual</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_06" value="Sustainability Plan" {{ (! empty(old('de6liverables_06')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Sustainability Plan</label
                            >
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="deliverables_07" value="Source Code" {{ (! empty(old('deliverables_07')) ? 'checked' : '') }}/>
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
                            value="{{ old('code_link') }}"
                            placeholder="Enter Link to Code Documentation"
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
                            name="demo_link"
                            value="{{ old('demo_link') }}"
                            placeholder="Enter link to a demo of the solution"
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
                            name="wiki_link"
                            value="{{ old('wiki_link') }}"
                            placeholder="Enter link to the solution wiki page"
                          />
                          @if ($errors->has('wiki_link'))
                              <span class="text-danger">{{ $errors->first('wiki_link') }}</span>
                          @endif
                        </div>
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
                                <input type="radio" id="development_nature" name="development_nature" value="Bespoke" {{(old('development_nature') == 'Bespoke') ? 'checked' : ''}}>
                                <label class="form-check-label">Bespoke</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Off the shelf" {{(old('development_nature') == 'Off the shelf') ? 'checked' : ''}}>
                                <label class="form-check-label">Off the shelf</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="development_nature" name="development_nature" value="Customised" {{(old('development_nature') == 'Customised') ? 'checked' : ''}}>
                                <label class="form-check-label">Customised</label>
                          </div>
                        </div>
                        @if ($errors->has('development_nature'))
                            <span class="text-danger">{{ $errors->first('development_nature') }}</span>
                        @endif
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          >Nature of the software</label
                        >
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Stand-alon" {{(old('software_nature') == 'Stand-alon') ? 'checked' : ''}}>
                                <label class="form-check-label">Stand-alon</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Web-based" {{(old('software_nature') == 'Web-based') ? 'checked' : ''}}>
                                <label class="form-check-label">Web-based</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Predominantly Mobile-based" {{(old('software_nature') == 'Predominantly Mobile-based') ? 'checked' : ''}}>
                                <label class="form-check-label">Predominantly Mobile-based</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="icheck-primary d-inline">
                                <input type="radio" id="software_nature" name="software_nature" value="Mixed" {{(old('software_nature') == 'Mixed') ? 'checked' : ''}}>
                                <label class="form-check-label">Mixed</label>
                          </div>
                        </div>
                        @if ($errors->has('software_nature'))
                            <span class="text-danger">{{ $errors->first('software_nature') }}</span>
                        @endif
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          ><u>Funding details</u></label
                        >
                        <label class="form-lable col-md-12"
                          >Funding source (Can select more than one)</label
                        >
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_01" valu="GoSL" {{ (! empty(old('funding_source_01')) ? 'checked' : '') }}/>
                            <label class="form-check-label">GoSL</label>
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_02" value="UN body" {{ (! empty(old('funding_source_02')) ? 'checked' : '') }}/>
                            <label class="form-check-label">UN body</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_03" value="Private institute" {{ (! empty(old('funding_source_03')) ? 'checked' : '') }}/>
                            <label class="form-check-label"
                              >Private institute</label
                            >
                          </div>
                        </div>

                        <div class="form-group col-md-4">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="funding_source_04" value="Other" {{ (! empty(old('funding_source_04')) ? 'checked' : '') }}/>
                            <label class="form-check-label">Other</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6">
                          <label
                            >Approximate cost of development</label
                          >
                          <input
                            type="number"
                            class="form-control"
                            value="{{ old('development_cost') }}"
                            name="development_cost"
                            placeholder="Enter Approximate cost of development"
                          />
                          @if ($errors->has('development_cost'))
                             <span class="text-danger">{{ $errors->first('development_cost') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <label class="form-lable col-md-12"
                          ><u>Reusability Support</u></label
                        >
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Implementation mechanism/support: 🛈 (Please provide
                            details on the Implementation mechanism)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            value="{{ old('implementation_mechanism') }}"
                            name="implementation_mechanism"
                            placeholder="Enter Implementation mechanism/support"
                          />
                          @if ($errors->has('implementation_mechanism'))
                              <span class="text-danger">{{ $errors->first('implementation_mechanism') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                          <label
                            >Training support: 🛈 (Please provide details on the
                            training)</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="training_support"
                            value="{{ old('training_support') }}"
                            placeholder="Enter Training support"
                          />
                          @if ($errors->has('training_support'))
                             <span class="text-danger">{{ $errors->first('training_support') }}</span>
                          @endif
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
                            value="{{ old('investment_partner') }}"
                            placeholder="Enter Investment Partner"
                          />
                          @if ($errors->has('investment_partner'))
                              <span class="text-danger">{{ $errors->first('investment_partner') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Investment Partner contact number</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="investor_contact"
                            value="{{ old('investor_contact') }}"
                            placeholder="Enter Investment Partner contact number"
                          />
                          @if ($errors->has('investor_contact'))
                             <span class="text-danger">{{ $errors->first('investor_contact') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Investment Partner email</label
                          >
                          <input
                            type="email"
                            class="form-control"
                            name="investor_email"
                            value="{{ old('investor_email') }}"
                            placeholder="Enter Investment Partner email"
                          />
                          @if ($errors->has('investor_email'))
                             <span class="text-danger">{{ $errors->first('investor_email') }}</span>
                          @endif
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
                            value="{{ old('implementing_partner') }}"
                            placeholder="Enter Implementing Partner"
                          />
                          @if ($errors->has('implementing_partner'))
                             <span class="text-danger">{{ $errors->first('implementing_partner') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Implementing Partner contact number</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="implementor_contact"
                            value="{{ old('implementor_contact') }}"
                            placeholder="Enter Implementing Partner contact number"
                          />
                          @if ($errors->has('implementor_contact'))
                             <span class="text-danger">{{ $errors->first('implementor_contact') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Implementing Partner contact email</label
                          >
                          <input
                            type="email"
                            class="form-control"
                            name="implementor_email"
                            value="{{ old('implementor_email') }}"
                            placeholder="Enter Implementing Partner contact email"
                          />
                          @if ($errors->has('implementor_email'))
                             <span class="text-danger">{{ $errors->first('implementor_email') }}</span>
                          @endif
                        </div>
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
                          <label
                            >Digital Signature of the Applicant(s)</label
                          >
                          <div id="sig"></div>
                        <br>
                        <button id="clear" class="btn btn-danger">Clear Signature</button>

                        <textarea id="signature" name="signed" style="display: none"></textarea>
                        </div>
                      </div>
                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-12 pr-3">
                        @if ($errors->has('signed'))
                            <span class="text-danger">{{ $errors->first('signed') }}</span>
                        @endif

                        </div>
                      </div>
                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Name of the Applicant</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="applicant_name"
                            value="{{ old('applicant_name') }}"
                            placeholder="Enter Applicant Name"
                          />
                          @if ($errors->has('applicant_name'))
                             <span class="text-danger">{{ $errors->first('applicant_name') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Contact Number</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="applicant_contact"
                            value="{{ old('applicant_contact') }}"
                            placeholder="Enter Contact Number"
                          />
                          @if ($errors->has('applicant_contact'))
                             <span class="text-danger">{{ $errors->first('applicant_contact') }}</span>
                          @endif
                        </div>
                      </div>

                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Contact email</label
                          >
                          <input
                            type="email"
                            class="form-control"
                            name="applicant_email"
                            value="{{ old('applicant_email') }}"
                            placeholder="Enter Contact email"
                          />
                          @if ($errors->has('applicant_email'))
                             <span class="text-danger">{{ $errors->first('applicant_email') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Designation</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            name="applicant_designation"
                            value="{{ old('applicant_designation') }}"
                            placeholder="Enter Designation"
                          />
                          @if ($errors->has('applicant_designation'))
                            <span class="text-danger">{{ $errors->first('applicant_designation') }}</span>
                         @endif
                        </div>
                      </div>


                      <div class="form-row pl-3 pr-3">
                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Email of the Head of Institution:</label
                          >
                          <input
                            type="email"
                            class="form-control"
                            value="{{ old('email_of_head') }}"
                            name="email_of_head"
                            placeholder="Enter Email of the Head of Institution:"
                          />
                          @if ($errors->has('email_of_head'))
                              <span class="text-danger">{{ $errors->first('email_of_head') }}</span>
                          @endif
                        </div>

                        <div class="form-group col-md-6 pr-3">
                          <label
                            >Date</label
                          >
                          <input
                            type="text"
                            class="form-control dates"
                            name="date"
                            value="{{ old('date') }}"
                            placeholder="YYYY-MM-DD"
                          />
                          @if ($errors->has('date'))
                              <span class="text-danger">{{ $errors->first('date') }}</span>
                          @endif
                        </div>
                      </div>

                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">
                        Submit
                      </button>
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
    $.ajaxSetup({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

        $('#Institute_id').on('change', function() {
 var allInstitutions = <?php echo json_encode($allInstitutions); ?>;

//            for (let index = 0; index < allInstitutions.length; ++index) {
//     const element = allInstitutions[index]['attributes']['objectid_1'];
//     console.log(element);
// }
    var id = $(this).val();
    var type = $('option:selected',this).data("type");
     var x = $('option:selected',this).data("x");
      var y = $('option:selected',this).data("y");
      var address = $('option:selected',this).data("address");

    console.log(address);

  //   $.ajax({
  //     type: "GET",
  //     url: "{{ url('get_institution') }}",
  //     data: { id: id},
  //     dataType: 'json',
  //     success: function(response) {
  //  if(response=>feature) {
  // alert(response)
  //       console.log(JSON.stringify(response.feature));
  //   $('#long').val(response.longitude)
    $('#lat').val(y);
    $('#long').val(x);

      $("#institution_location option[data-address='" + id +"']").attr("selected","selected");
     $("#institution_location option[value='" + address +"']").attr("selected","selected");
   $("#institution_location").trigger('change');

      $("#institution_type option[data-type='" + id +"']").attr("selected","selected");
    $("#institution_type option[value='" + type +"']").attr("selected","selected");
   $("#institution_type").trigger('change');

$("#institution_type").attr('readonly', true);
$("#institution_location").attr('readonly', true);


// $("#institution_location").select2({disabled:'readonly'});
// $('#institution_type').prop('readonly', true);
// $('#institution_location').prop('readonly', true);
$('#lat').prop('readonly', true);
$('#long').prop('readonly', true);

// alert($('#institution_type').val());

  //   }

  //     }
  //   });
  });

});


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

    var sig = $('#sig').signature({syncField: '#signature', syncFormat: 'PNG'});
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature").val('');
    });




</script>




