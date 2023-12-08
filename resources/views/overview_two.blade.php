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