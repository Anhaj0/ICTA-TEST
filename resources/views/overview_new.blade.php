@include('web_layout.header')

<style type="text/css">
    body {
        font-family: Arial, sans-serif !important;
        font-style: italic;
    }
</style>

<body style="background-color: #9EDDFF;" class="h-center">

    <div class="container-fluid h-custom pl-0 pr-0" id="main_body">
        <!-- Image and text -->
        <nav class="navbar " style="background-color: white; font-family: Arial,sans-serif!important;font-style: normal;">
            @if ($formTwoData == null && $formThreeData == null && $formOneData)
                <h4 class="font-weight-bold p-1">{{ $formOneData == null ? '' : $formOneData->institution_name }}</h4>
                <h4 class="font-weight-bold p-1">Last Updated :
                    {{ $formOneData == null ? '' : date('Y-m-d', strtotime($formOneData->lastupdate)) }}</h4>
            @endif

            @if (!$formThreeData && $formTwoData)
                <h4 class="font-weight-bold p-1">
                    {{ $formTwoData->institution_name == null ? '' : $formTwoData->institution_name }}</h4>
                <h4 class="font-weight-bold p-1">Last Updated :
                    {{ $formTwoData == null ? '' : date('Y-m-d', strtotime($formTwoData->lastupdate)) }}</h4>
            @endif

            @if ($formThreeData)

                @foreach ($implemented_name as $implemented_place_name)
                    <h4 class="font-weight-bold p-1">
                        {{ $implemented_place_name == null ? '' : $implemented_place_name->implemented_places }}</h4>
                @endforeach
                <h4 class="font-weight-bold p-1">Last Updated :
                    {{ $formThreeData == null ? '' : date('Y-m-d', strtotime($formThreeData->lastupdate)) }}</h4>
            @endif
        </nav>

        <div class="container-fluid p-5 center">
            <div class="row justify-content-center" style="min-width:75%;">
                <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="card shadow-2-strong" style="border-radius: 1rem;">
                        @if ($formTwoData == null && $formThreeData == null && $formOneData)
                            <div class="card-header p-2 "
                                style="border-radius: 1rem 1rem 0 0; background-color: white;">
                                <div class="d-flex justify-content-between">
                                    <h4 class="font-weight-bold p-2">General Overview</h4>
                                    <div class="mt-2 pr-2">
                                        <a href="/"><button type="button"
                                                class="btn btn-primary">Home</button></a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-5" id="general_overview">

                                {{-- <form> --}}

                                    <div class="row">
                                        <h4 class="font-weight-bold">1.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Health Institution Type</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->institution_type }}</span>
                                            </h5>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <h4 class="font-weight-bold">2.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Health Institution Location</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->institution_location }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">3.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Name of the Health Information
                                                System/Digital
                                                Health
                                                Solution</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->system_name }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">4.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Health Focus Area</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->focus_area }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">4.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Health system category:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->system_category }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">4.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Health system challenges:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->system_challenges }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">5.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Version</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->version }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">6.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Release Year</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->release_year }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">7.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">No of health care workers</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->no_of_workers }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">8.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">No of facilities</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->no_of_facilities }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">9.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Main Scope (e.g.: NCD, MCH, Medical
                                                Supplies)/Overview of digital health Implementation</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->main_scope }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">10.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">The primary purpose of the
                                                solution</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->primary_purpose }}</span>
                                            </h5>
                                            {{-- @if ($allFilesOne['files']['proposedSolutionFile'])
                                                <div class="form-row pl-3 pr-3 mb-3">
                                                    <div class="input-group col-md-5 pr-3">
                                                        <a href="{{ url('/FileDownload' . '/' . $allFilesOne['files']['proposedSolutionFile'] . '/' . $allFilesOne['files']['proposedSolutionFilePath']) }}"
                                                            class="btn btn-primary" value="Download"><i
                                                                class="bi bi-file-earmark-arrow-down-fill"
                                                                style=""></i> &nbsp;Download Document </a>
                                                    </div>
                                                </div>
                                            @endif --}}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">11.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Timeline of the project</label>
                                            <!-- <h5 class="pt-3 pb-3"><span>{{ $formOneData->system_challenges ?? '' }}</span></h5>     -->
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">11.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Start date:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->project_start_date }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">11.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Current stage:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->current_stage }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">12.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Summary of the proposal</label>
                                            <!-- <h5 class="pt-3 pb-3"><span>{{ $formOneData == null ? '' : $formOneData->proposal_intervention }}</span></h5> -->
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">12.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">What are the Health System Challenges
                                                addressed
                                                by
                                                the Digital Health Intervention?</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->proposal_intervention }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">12.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Proposed Solution:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->proposed_solution }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">13.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">If existing solutions are available for
                                                the same
                                                scope, rationale of the proposed solution:
                                                <br>(Attach separate sheets if needed)</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->rationale_of_proposed_solution }}</span>
                                            </h5>
                                            @if ($allFilesOne['files']['proposedSolutionFile'])
                                                <div class="form-row pl-3 pr-3 mb-3">
                                                    <div class="input-group col-md-5 pr-3">
                                                        <a href="{{ url('/FileDownload' . '/' . $allFilesOne['files']['proposedSolutionFile'] . '/' . $allFilesOne['files']['proposedSolutionFilePath']) }}"
                                                            class="btn btn-primary" value="Download"><i
                                                                class="bi bi-file-earmark-arrow-down-fill"
                                                                style=""></i> &nbsp;Download Document </a>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">14.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">What other system do you interoperate
                                                with?</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->other_systems }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">15.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">What data standards does your digital
                                                health
                                                project
                                                use?</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->data_standards }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">16.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">What information security standards does
                                                your
                                                digital health project use?</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->security_standards }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">17.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Places (category) of
                                                Implementation</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->implementation_place }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">18.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Copyright details:</label>
                                            <!-- <h5 class="pt-3 pb-3"><span>{{ $formOneData->copyright_details ?? '' }}</span></h5>     -->
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">18.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Licensing Type:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->licensing_type }}</span>
                                            </h5>

                                            @if ($allFilesOne['files']['licenFile'])
                                                <div class="form-row pl-3 pr-3 mb-3">
                                                    <div class="input-group col-md-5 pr-3">
                                                        <a href="{{ url('/FileDownload' . '/' . $allFilesOne['files']['licenFile'] . '/' . $allFilesOne['files']['licenFilePath']) }}"
                                                            class="btn btn-primary" value="Download"><i
                                                                class="bi bi-file-earmark-arrow-down-fill"
                                                                style=""></i> &nbsp;Download Document </a>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">18.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Ownership [Person(s) /
                                                Organisation(s)]:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->ownership }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">18.3&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Owners category:</label>

                                            @if ($owner_category != null)
                                                @foreach ($owner_category as $owner_cat)
                                                    <h5 class="pt-3 pb-3">
                                                        <span>{{ $owner_cat == null ? '' : $owner_cat->field_value }}</span>
                                                    </h5>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>

                                    <div class="row">
                                        <h4 class="font-weight-bold">19.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Front end user category of the proposing
                                                system:</label>
                                            <!-- <h5 class="pt-3 pb-3"><span>{{ $formOneData == null ? '' : $formOneData->user_category }}</span></h5> -->
                                            @if ($user_category != null)
                                                @foreach ($user_category as $user_cat)
                                                    <h5 class="pt-3 pb-3">
                                                        <span>{{ $user_cat == null ? '' : $user_cat->field_value }}</span>
                                                    </h5>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">20.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Deliverables:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->deliverables }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">20.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Link to code documentation
                                                (optional):</label>
                                            <h5 class="pt-3 pb-3"><span><a
                                                        href="{{ $formOneData == null ? '' : $formOneData->code_link }}"
                                                        target="blank">{{ $formOneData == null ? '' : $formOneData->code_link }}</a></span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">20.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Link to a demo of the solution
                                                (Optional):</label>
                                                <h5 class="pt-3 pb-3"><span><a
                                                            href="{{ $formOneData == null ? '' : $formOneData->demo_link }}"
                                                            target="blank">{{ $formOneData == null ? '' : $formOneData->demo_link }}</a></span>
                                                </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">20.3&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Link to the solution wiki page
                                                (Optional):</label>
                                            <h5 class="pt-3 pb-3"><span><a
                                                        href="{{ $formOneData == null ? '' : $formOneData->wiki_link }}"
                                                        target="blank">{{ $formOneData == null ? '' : $formOneData->wiki_link }}</a></span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">21.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Technical Details:</label>
                                            <!-- <h5 class="pt-3 pb-3"><span>{{ $formOneData == null ? '' : $formOneData->project_start_date }}</span></h5>     -->
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">21.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Nature of the development:</label>
                                            <h5 class="pt-3 pb-3">

                                                <span>{{ str_replace('_', ' ', $formOneData->development_nature) }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">21.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Nature of the software:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->software_nature }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">22.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Funding details:</label>
                                            <!-- <h5 class="pt-3 pb-3"><span>{{ $formOneData == null ? '' : $formOneData->funding_source }}</span></h5>     -->
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">22.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Funding source:</label>
                                            @if ($funding_source != null)
                                                @foreach ($funding_source as $source)
                                                    <h5 class="pt-3 pb-3">
                                                        <span>{{ $source == null ? '' : $source->field_value }}</span>
                                                    </h5>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">22.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Approximate cost of development:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->development_cost }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">23.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Conflicts of interests:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->conflicts }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">24.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Reusability Support:</label>
                                            <!-- <h5 class="pt-3 pb-3"><span>{{ $formOneData == null ? '' : $formOneData->project_start_date }}</span></h5>     -->
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">24.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Implementation
                                                mechanism/support:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->implementation_mechanism }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">24.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Training support:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->training_support }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">25.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Investment Partner:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->investment_partner }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">25.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Investment Partner contact
                                                number:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->investor_contact }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">25.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Investment Partner email:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->investor_email }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="font-weight-bold">26.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                        <div class="form-group">
                                            <label class="h4 font-weight-bold">Implementing Partner:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->implementing_partner }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">26.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Implementing Partner contact
                                                number:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->implementor_contact }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="row pl-5">
                                        <h5 class="font-weight-bold">26.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                        <div class="form-group">
                                            <label class="h5 font-weight-bold">Implementing Partner contact
                                                email:</label>
                                            <h5 class="pt-3 pb-3">
                                                <span>{{ $formOneData == null ? '' : $formOneData->implementor_email }}</span>
                                            </h5>
                                        </div>
                                    </div>





                                {{-- </form> --}}

                            </div>
                        @endif



                        @if (!$formThreeData && $formTwoData)
                            <div class="card shadow-2-strong" style="border-radius: 1rem;">
                                <div class="card-header p-2 "
                                    style="border-radius: 1rem 1rem 0 0; background-color: white;">
                                    <h4 class="font-weight-bold p-2">Details of Development</h4>
                                </div>
                            </div>

                            <div class="card-body p-5" id="details_development">

                                <div class="row">
                                    <h4 class="font-weight-bold">1.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                    <div class="form-group">
                                        <label class="h4 font-weight-bold">Details of the developer:</label>
                                        {{-- <h5 class="pt-3 pb-3"><span>{{ $formTwoData == null ? '' : $formTwoData->project_start_date }}</span></h5> --}}
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">1.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Name:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->developer_name }}</span>
                                        </h5>
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">1.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Contact Number:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->developer_contact }}</span>
                                        </h5>
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">1.3&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Contact Email:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->developer_email }}</span>
                                        </h5>
                                    </div>
                                </div>

                                <div class="row">
                                    <h4 class="font-weight-bold">2.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                    <div class="form-group">
                                        <label class="h4 font-weight-bold">Names / emails of the Team Members:</label>
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">2.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Principal contact :</label>
                                        <h5 class="pt-3 pb-3"><span></span></h5>
                                        <label class="h5 font-weight-bold">Name:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->principal_contact }}</span>
                                        </h5>
                                        <label class="h5 font-weight-bold">Email:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->principal_email }}</span>
                                        </h5>
                                    </div>
                                </div>

                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">2.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Other Team Members:</label>
                                        <div class="row pl-5">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">Developer Name</th>
                                                            <th scope="col">Developer Email</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($form_two_developer as $developer)
                                                            <tr>
                                                                <td>
                                                                    <h5>{{ $developer->member_name }}</h5>
                                                                </td>
                                                                <td>
                                                                    <h5>{{ $developer->member_email }}</h5>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <h4 class="font-weight-bold">3&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                    <div class="form-group">
                                        <label class="h4 font-weight-bold">Technical details:</label>
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">3.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Software architecture document:</label>
                                        <h5 class="pt-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->software_architecture }}</span>
                                        </h5>
                                        @if ($allFiles2['files']['software_architectureFile'])
                                            <div class="form-row pl-3 pr-3 pb-3">
                                                <div class="input-group col-md-12 pr-3">
                                                    <a href="{{ url('/FileDownload' . '/' . $allFiles2['files']['software_architectureFile'] . '/' . $allFiles2['files']['software_architecturePath']) }}"
                                                        class="btn btn-primary" value="Download"><i
                                                            class="bi bi-file-earmark-arrow-down-fill"
                                                            style=""></i>
                                                        &nbsp;Download Document </a>
                                                </div>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">3.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Database structure document:</label>
                                        <h5 class="pt-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->database_structure }}</span>
                                        </h5>
                                        @if ($allFiles2['files']['database_structureFile'])
                                            <div class="form-row pl-3 pr-3 mb-3">
                                                <div class="input-group col-md-12 pr-3">
                                                    <a href="{{ url('/FileDownload' . '/' . $allFiles2['files']['database_structureFile'] . '/' . $allFiles2['files']['database_structurePath']) }}"
                                                        class="btn btn-primary" value="Download"><i
                                                            class="bi bi-file-earmark-arrow-down-fill"
                                                            style=""></i>
                                                        &nbsp;Download Document </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">3.3&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Technical and the interoperability standards
                                            used:</label>
                                        <h5 class="pt-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->technical_standards }}</span>
                                        </h5>
                                        @if ($allFiles2['files']['technical_standardsFile'])
                                            <div class="form-row pl-3 pr-3 mb-3">
                                                <div class="input-group col-md-12 pr-3">
                                                    <a href="{{ url('/FileDownload' . '/' . $allFiles2['files']['technical_standardsFile'] . '/' . $allFiles2['files']['technical_standardsPath']) }}"
                                                        class="btn btn-primary" value="Download"><i
                                                            class="bi bi-file-earmark-arrow-down-fill"
                                                            style=""></i>
                                                        &nbsp;Download Document </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">3.4&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">System security certificates:</label>
                                        <h5 class="pt-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->security_certificates }}</span>
                                        </h5>
                                        @if ($allFiles2['files']['security_certificatesFile'])
                                            <div class="form-row pl-3 pr-3 mb-3">
                                                <div class="input-group col-md-12 pr-3">
                                                    <a href="{{ url('/FileDownload' . '/' . $allFiles2['files']['security_certificatesFile'] . '/' . $allFiles2['files']['security_certificatesPath']) }}"
                                                        class="btn btn-primary" value="Download"><i
                                                            class="bi bi-file-earmark-arrow-down-fill"
                                                            style=""></i>
                                                        &nbsp;Download Document </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>


                                <div class="row">
                                    <h4 class="font-weight-bold">4.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                    <div class="form-group">
                                        <label class="h4 font-weight-bold">Details of piloting:</label>
                                        <!-- <h5 class="pt-3 pb-3"><span>{{ $formTwoData == null ? '' : $formTwoData->project_start_date ?? '' }}</span></h5>     -->
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">4.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Duration:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->piloting_duration }}</span>
                                        </h5>
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">4.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Institutions where the system is
                                            piloted:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formTwoData == null ? '' : $formTwoData->piloted_institution }}</span>
                                        </h5>
                                    </div>
                                </div>

                            </div>
                        @endif

                        @if ($formThreeData)
                            <div class="card shadow-2-strong" style="border-radius: 1rem;">
                                <div class="card-header p-2 "
                                    style="border-radius: 1rem 1rem 0 0; background-color: white;">
                                    <h4 class="font-weight-bold p-2">Details of Implementation</h4>
                                </div>
                            </div>

                            <div class="card-body p-5" id="details_of_implementation">

                                <div class="row">
                                    <h4 class="font-weight-bold">1.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                    <div class="form-group">
                                        <label class="h4 font-weight-bold">Duration:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formThreeData == null ? '' : $formThreeData->implementation_duration }}</span>
                                        </h5>
                                    </div>
                                </div>

                                <div class="row">
                                    <h4 class="font-weight-bold">2.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                    <div class="form-group">
                                        <label class="h4 font-weight-bold">Place/s implemented:</label>
                                        <h5 class="pt-3 pb-3">
                                            @foreach ($places_implemented as $places_implement)
                                                <br>
                                                <span>{{ $places_implement == null ? '' : $places_implement->implemented_places }}</span>
                                            @endforeach
                                        </h5>
                                    </div>
                                </div>

                                <div class="row">
                                    <h4 class="font-weight-bold">3.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                    <div class="form-group">
                                        <label class="h4 font-weight-bold">Detailed Report on Outcome:</label>

                                        <!-- <h5 class="pt-3 pb-3"><span>{{ $formThreeData == null ? '' : $formThreeData->outcome }}</span></h5> -->
                                        @if ($allFiles['files']['outcomeFile'])
                                            <div class="form-row pl-3 pr-3 pb-3">
                                                <div class="input-group col-md-12 pr-3">
                                                    <a href="{{ url('/FileDownload' . '/' . $allFiles['files']['outcomeFile'] . '/' . $allFiles['files']['outcomeFilePath']) }}"
                                                        class="btn btn-primary" value="Download"><i
                                                            class="bi bi-file-earmark-arrow-down-fill"
                                                            style=""></i>
                                                        &nbsp;Download Document </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <h4 class="font-weight-bold">4.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                    <div class="form-group">
                                        <label class="h4 font-weight-bold">Geographic Scope of the Project:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formThreeData == null ? '' : $formThreeData->geographic_scope }}</span>
                                        </h5>
                                    </div>
                                </div>

                                <div class="row">
                                    <h4 class="font-weight-bold">5.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                    <div class="form-group">
                                        <label class="h4 font-weight-bold">For Sub-national implementation,<br> list of
                                            Provinces/RDHS/MOH/Institutions where the solution is to be
                                            implemented.</label>
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">5.1&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">How many health workers will use the
                                            system?</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formThreeData == null ? '' : $formThreeData->no_of_health_workers }}</span>
                                        </h5>
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">5.2&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">How many clients will use the
                                            system?</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formThreeData == null ? '' : $formThreeData->clients }}</span>
                                        </h5>
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">5.3&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Current users (at the date of submission of
                                            the
                                            form):</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formThreeData == null ? '' : $formThreeData->current_users }}</span>
                                        </h5>
                                    </div>
                                </div>
                                <div class="row pl-5">
                                    <h5 class="font-weight-bold">5.4&nbsp;&nbsp;&nbsp;&nbsp;</h5>
                                    <div class="form-group">
                                        <label class="h5 font-weight-bold">Users after full implementation:</label>
                                        <h5 class="pt-3 pb-3">
                                            <span>{{ $formThreeData == null ? '' : $formThreeData->full_users }}</span>
                                        </h5>
                                    </div>
                                </div>

                            </div>
                        @endif

                        @if (!$formThreeData && !$formTwoData && !$formOneData)
                        <div style="background-color: #9EDDFF;">
                            <h1 style="font: bold; padding: 50px; text-align:center;">No Systems Implemented yet to this Institution</h1>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>




    </div>

</body>

</html>
