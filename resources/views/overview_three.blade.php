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