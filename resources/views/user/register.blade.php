@include('web_layout.header')

<style>
    /* Default styles */

    #card {
        min-width: 80%;
    }

    .badge {
        display: inline-block;
        padding: 0.25em 0.4em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: normal;
        vertical-align: baseline;
        border-radius: 0.25rem;
        transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }

    @media (max-width: 575.98px) {
        #card {
            min-width: 80%;
        }

        .p-2 {
            padding: 0rem !important;
        }

        .p-5 {
            padding: 1rem !important;
        }

        .badge {
            display: inline-block;
            padding: 0.25em 0.4em;
            font-size: 50%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: normal;
            vertical-align: baseline;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }
    }
</style>

<body style="background-color: #9EDDFF;" class="h-center">

    <div class="container h-custom">
        <div class="container p-5 center">
            <div class="card shadow-2-strong" style="border-radius: 1rem;" id="card">
                <div class="card-header p-4 " style="border-radius: 1rem 1rem 0 0; background-color: white; display: grid; justify-content: center;">
                    <h1 class="text-center"><span class="badge ">Sri Lanka Digital Health Atlas</span></h1>
                    <h1 class="text-center"><span class="badge">User Registration</span></h1>
                    <br>
                    <div class="card" style="max-width:650px;" id="card2" hidden>
                        <div class="card-body">
                            <h6 style="text-align: center;" id="narrative">
                                If your institution intendeds to add data to the Atlas you need to create two users. One
                                Data Entry Officer and One Approver. The Approver should have an adequate level of
                                authority based on the stated Designation, ideally the head of the institution.
                            </h6>
                            <button class="btn btn-light" style="float: right" id="narrative_btn">OK</button>
                        </div>
                    </div>
                    <div id="map"></div>

                </div>
                @if (Session::has('success'))
                    <div class="alert alert-success" style="border-radius: 20px">
                        {{ Session::get('success') }}
                        @php
                            Session::forget('success');
                            header('refresh:3;url=/login');
                        @endphp
                    </div>
                @endif

                @if (Session::has('message'))
                    <div class="alert alert-success">
                        {{ Session::get('message') }}
                        @php
                            Session::forget('message');
                            header('refresh');
                        @endphp
                    </div>
                @endif

                @if (Session::has('fail'))
                    <div class="alert alert-danger">
                        {{ Session::get('fail') }}
                        @php
                            Session::forget('fail');
                        @endphp
                    </div>
                @endif

                <div id="newOrgNotifi"></div>

                {{-- @if ($errors->has('fname') || $errors->has('lname') || $errors->has('designation') || $errors->has('organization_id') || $errors->has('user_category') || $errors->has('email') || $errors->has('reason') || $errors->has('contact_num') || $errors->has('reason') || $errors->has('password') || $errors->has('confirm_password')){

                }
                @endif --}}

                <div class="card-body p-3 text-center">

                    {{-- Modal for the add new Other Organization --}}
                    <div class="modal fade bd-example-modal-lg" id="myModal" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel">
                        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 70%;">
                            <div class="modal-content">
                                <div class="row">
                                    <div class="col-md-12">
                                        <button id="hide-add-new-institution" type="button" class="close"
                                            aria-label="Close" style="font-size: 1.5em;">
                                            <span
                                                class="text-danger rounded d-flex justify-content-center align-items-center"
                                                aria-hidden="true"
                                                style="width: 1.0em; height: 1.0em; border: 2px solid red;">&times;</span>
                                        </button>


                                    </div>
                                </div>

                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalCenterTitle">Add New Other Institution</h5>
                                </div>
                                <div class="modal-body">
                                    <form id="addNewOrg" class="addNewOrg" method="POST">
                                        @csrf
                                        <div class="form-row">
                                            <div class="col-md-12 mb-3">
                                                <input type="text" name="institution_name" class="form-control"
                                                    id="institution_name" placeholder="Institution Name"
                                                    value="{{ old('institution_name') }}">
                                                <span class="text-danger" id="inst_name"></span>
                                                <span id="institution-error" class="text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-md-6 mb-3">
                                                <input name="latitude" class="form-control" id="latitude"
                                                    placeholder="latitude (Range: 5-10)" type="text"
                                                    value="{{ old('latitude') }}">
                                                <span class="text-danger" id="inst_lat"></span>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <input name="longitude" class="form-control" id="longitude"
                                                    placeholder="longitude (Range: 79-82)" type="text"
                                                    value="{{ old('longitude') }}">
                                                <span class="text-danger" id="inst_long"></span>
                                            </div>
                                        </div>
                                        <br>
                                        {{-- load map --}}
                                        <div id="viewDiv" style="max-height: 300px"></div>
                                        <br>


                                        <div class="form-row">
                                            <div class="col-md-12 mb-3">
                                                <input type="text" name="location" class="form-control"
                                                    id="other_location" placeholder="location"
                                                    value="{{ old('location') }}">
                                                <span class="text-danger" id="inst_location"></span>
                                            </div>
                                        </div>


                                        <div class="form-row">
                                            <div class="col-md-12 mb-3">
                                                <select class="form-control select2bs4" name="institution_type"
                                                    id="institution_type">
                                                    <option selected disabled>Institution Type</option>
                                                    @foreach ($institution_types as $institution_type)
                                                        <option value="{{ $institution_type->type_name }}"
                                                            {{ old('institution_type') == $institution_type->type_name ? 'selected' : '' }}>
                                                            {{ $institution_type->type_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger" id="inst_type"></span>
                                            </div>
                                        </div>
                                        <button id="submit_btn_other" type="submit"
                                            class="btn btn-info my-1">Submit</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>

                    <?php json_encode($allInstitutions); ?>

                    <form action="{{ route('user.register') }}" method="POST" id="reg_form">
                        @csrf

                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="text" name="fname" value="{{ old('fname') }}"
                                    class="form-control" placeholder="First Name" id="fname">
                                @if ($errors->has('fname'))
                                    <span class="text-danger">{{ $errors->first('fname') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="text" name="lname" value="{{ old('lname') }}"
                                    class="form-control" placeholder="Last Name">
                                @if ($errors->has('lname'))
                                    <span class="text-danger">{{ $errors->first('lname') }}</span>
                                @endif
                            </div>
                        </div>


                        {{-- Select specific organization --}}
                        <div class="form-group row p-2 center">
                            <div class="col-10" style="text-align:left">
                                <select class="form-control select2b4" name="organization_type"
                                    id="organization_type">
                                    <option value="{{ 'disabled' }}" selected disabled>Select type of the
                                        organization</option>
                                    <option value="{{ 'ministry' }}"
                                        {{ old('organization_type') == 'ministry' ? 'selected' : '' }}>MOH Institutions
                                    </option>
                                    <option value="{{ 'other' }}"
                                        {{ old('organization_type') == 'other' ? 'selected' : '' }}>Other
                                        Organizations</option>
                                </select>
                                @if ($errors->has('organization_type'))
                                    <div class="text-danger center">{{ $errors->first('organization_type') }}</div>
                                @endif
                            </div>
                        </div>


                        {{-- Select Other Organization --}}
                        <div class="form-group row p-2 center" id="select_org_other" hidden>
                            <div class="col-8" style="text-align:left">
                                <div>
                                    <select class="form-control select2bs4" name="other_organization"
                                        id="select_other_organization">
                                        <option selected disabled>
                                            Select Other Organization
                                        </option>
                                        @for ($i = 0; $i < count($allInstitutions); $i++)
                                            @if ($allInstitutions[$i]['attributes']['hospital_type'] == 'Other')
                                                <option
                                                    {{ old('other_organization') == $allInstitutions[$i]['attributes']['hospital_i'] . ',' . $allInstitutions[$i]['attributes']['hospital_n'] ? 'selected' : '' }}
                                                    value="{{ $allInstitutions[$i]['attributes']['hospital_i'] }},{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                                    {{ $allInstitutions[$i]['attributes']['hospital_n'] }}
                                                </option>
                                            @endif
                                        @endfor

                                    </select>

                                </div>
                                <input type="text" value="{{ old('other_organization_copy') }}"
                                    name="other_organization_copy" id="other_organization_copy" hidden>
                                @if ($errors->has('other_organization'))
                                    <span class="text-danger center">{{ $errors->first('other_organization') }}</span>
                                @endif
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal"
                                    data-target="#myModal" value="">
                                    Add New
                                </button>
                            </div>
                            @if ($errors->has('organization_type'))
                                <div class="text-danger center">Organization Name field is Required</div>
                            @elseif(old('organization_type') === 'ministry' && $errors->has('ministry_organization_copy'))
                                <div class="text-danger center">{{ $errors->first('ministry_organization_copy') }}
                                </div>
                            @elseif(old('organization_type') === 'other' && $errors->has('other_organization_copy'))
                                <div class="text-danger center">{{ $errors->first('other_organization_copy') }}</div>
                            @endif
                        </div>




                        {{-- Select Ministry Organizations --}}
                        <div class="form-group row p-2 center" id="select_org_ministry" hidden>
                            <div class="col-10" style="text-align:left">
                                <select class="form-control select2bs4" name="ministry_organization"
                                    id="select_organization">
                                    <option selected disabled>Select MOH
                                        Institutions</option>
                                    @for ($i = 0; $i < count($allInstitutions); $i++)
                                        @if ($allInstitutions[$i]['attributes']['hospital_type'] == 'MOH')
                                            <option
                                                {{ old('ministry_organization') == $allInstitutions[$i]['attributes']['hospital_i'] . ',' . $allInstitutions[$i]['attributes']['hospital_n'] ? 'selected' : '' }}
                                                value="{{ $allInstitutions[$i]['attributes']['hospital_i'] }},{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                                {{ $allInstitutions[$i]['attributes']['hospital_n'] }}
                                            </option>
                                        @endif
                                    @endfor
                                </select>
                                @if ($errors->has('organization_type'))
                                    <div class="text-danger center">Organization Name field is Required</div>
                                @elseif(old('organization_type') === 'ministry' && $errors->has('ministry_organization_copy'))
                                    <div class="text-danger center">{{ $errors->first('ministry_organization_copy') }}
                                    </div>
                                @elseif(old('organization_type') === 'other' && $errors->has('other_organization_copy'))
                                    <div class="text-danger center">{{ $errors->first('other_organization_copy') }}
                                    </div>
                                @endif

                                <input class="save_input" type="text" name="ministry_organization_copy"
                                    id="ministry_organization_copy" value="{{ old('ministry_organization_copy') }}"
                                    hidden>
                                @if ($errors->has('ministry_organization'))
                                    <span
                                        class="text-danger center">{{ $errors->first('ministry_organization') }}</span>
                                @endif
                            </div>
                        </div>
                        {{--                        <input value="{{ old('select_org_ministry_copy') }}" type="hidden" name="select_org_ministry_copy" id="select_org_ministry_copy"> --}}
                        {{--                        <input type="hidden" name="select_org_other_copy" id="select_org_other_copy"> --}}



                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="text" name="designation" value="{{ old('designation') }}"
                                    class="form-control" placeholder="Designation">
                                @if ($errors->has('designation'))
                                    <span class="text-danger">{{ $errors->first('designation') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <!-- <label for="inputEmail3" class="col-sm-2 col-form-label">User Category</label> -->
                            <div class="col-10">
                                <select class="form-control" name="user_category">
                                    <option value="{{ old('user_category') }}" selected disabled>Select user category
                                    </option>
                                    <option value="Observer"
                                        {{ old('user_category') == 'Observer' ? 'selected' : '' }}>
                                        Observer
                                    </option>
                                    <option value="Data Entry Officer"
                                        {{ old('user_category') == 'Data Entry Officer' ? 'selected' : '' }}>
                                        Data Entry Officer</option>
                                    <option value="Data Approver"
                                        {{ old('user_category') == 'Data Approver' ? 'selected' : '' }}>
                                        Data Approver</option>
                                    <option value="MOH - Health Information Unit Users"
                                        {{ old('user_category') == 'MoH Admin' ? 'selected' : '' }}>MoH Admin
                                    </option>
                                </select>
                            </div>
                            @if ($errors->has('user_category'))
                                <span class="text-danger">{{ $errors->first('user_category') }}</span>
                            @endif
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="text" name="reason" value="{{ old('reason') }}"
                                    class="form-control" placeholder="Reason for registration">
                                @if ($errors->has('reason'))
                                    <span class="text-danger">{{ $errors->first('reason') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="text" name="contact_num" value="{{ old('contact_num') }}"
                                    class="form-control" placeholder="Telephone" maxlength="10">
                                @if ($errors->has('contact_num'))
                                    <span class="text-danger">{{ $errors->first('contact_num') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="form-control" placeholder="Email address" id="email">
                                @if ($errors->has('email'))
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="password" name="password" class="form-control"
                                    placeholder="Password must be at least 8 characters">
                                @if ($errors->has('password'))
                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <!-- <label for="inputPassword3" class="col-4 col-form-label">Password</label> -->
                            <div class="col-10">
                                <input type="password" name="confirm_password" class="form-control"
                                    placeholder="Confirm password must be at least 8 characters">
                                @if ($errors->has('confirm_password'))
                                    <span class="text-danger">{{ $errors->first('confirm_password') }}</span>
                                @endif
                            </div>
                        </div>


                        <div class="form-group row p-2 center">
                            <div class="col-10 text-center">
                                <button type="submit" id="register_btn"
                                    class="btn btn-info btn-block p-2">Register</button>
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-10 text-center">
                                <button type="button" onclick="window.location='{{ URL::to('/') }}'"
                                    class="btn btn-secondary btn-block p-2">Back</button>
                            </div>
                        </div>

                        <p>Already have an account ?
                            {{-- @if ($cardWidth <= 575.98)
                                <br/>
                            @endif --}}
                            <a href="{{ URL::to('/login') }}" class="link-info">
                                Login here
                            </a>
                        </p>
                    </form>

                </div>
            </div>
        </div>

    </div>

</body>

<script type="text/javascript">
    $(document).ready(function() {

        if ($('#organization_type').val() == 'ministry') {

            $('#select_org_ministry').removeAttr('hidden');
            $('#select_org_other').attr('hidden', true);
            // $('#select_org_other').hide();
            // $('#select_org_ministry').show();


        } else if ($('#organization_type').val() == 'other') {

            $('#select_org_other').removeAttr('hidden');
            $('#select_org_ministry').attr('hidden', true);
            // $('#select_org_other').show();
            // $('#select_org_ministry').hide();

        } else {
            $('#select_org_ministry').attr('hidden', true);
            $('#select_org_other').attr('hidden', true);
            // $('#select_org_other').hide();
            // $('#select_org_ministry').hide();

        }

        $('#hide-add-new-institution').click(function() {
            $('#myModal').modal('hide');
        });

        $("#select_organization").change(function() {
            $('#ministry_organization_copy').val(this.value == 0 ? '' : this.value);
            // var selectedMohInstitution = $('#select_organization').val();
            // $('#select_org_ministry_copy').val(selectedMohInstitution);
        });

        $("#select_other_organization").change(function() {
            $('#other_organization_copy').val(this.value == 0 ? '' : this.value);

        });

        $('#addNewOther').hide();

        //narrative hide when page show
        // $('#card2').hide();
        //after 3 seconds narrative will show
        setTimeout(function() {
            $('#card2').removeAttr('hidden');
        });
        $("#narrative_btn").click(function() {
            $('#card2').attr('hidden', true);
        });

        $('#organization_type').change(function() {
            if ($(this).val() == 'ministry') {

                $('#select_org_ministry').removeAttr('hidden');
                $('#select_org_other').attr('hidden', true);
                // $('#select_org_other').hide();
                // $('#select_org_ministry').show();

            } else if ($(this).val() == 'other') {

                $('#select_org_other').removeAttr('hidden');
                $('#select_org_ministry').attr('hidden', true);
                // $('#select_org_other').show();
                // $('#select_org_ministry').hide();

            }
        });
    });


    $('#select_other_organization').change(function() {

        console.log("changed:");
        if ($(this).val() == "") {
            console.log("checked:");
            $('#myModal').modal('show');
        }
        // var selectedOtherOrg = $('#select_other_organization').val();
        // $('#select_org_other_copy').val(selectedOtherOrg);
        // alert(selectedOtherOrg);
    });

    // Example: add an event listener to the submit button
    $('#submit_btn_other').click(function(event) {


        // Prevent the form from submitting normally
        event.preventDefault();

        // Get the form data
        var formData = $('#addNewOrg').serialize();
        var dataArray = formData.split('&');
        var dataObj = {};

        for (var i = 0; i < dataArray.length; i++) {
            var pair = dataArray[i].split('=');
            dataObj[pair[0]] = decodeURIComponent(pair[1]);
        }

        console.log(dataObj.latitude);

        var lat = dataObj.latitude;
        var lon = dataObj.longitude;
        var name = dataObj.institution_name;
        var address = dataObj.location;
        var hospital_type = dataObj.institution_type;

        // Send the form data to the laravel backend
        $.ajax({
            url: 'addNewOrg',
            type: 'POST',
            data: $("#addNewOrg").serialize(),
            success: function(response) {
                // Handle the API response
                console.log(response.hospital_i);

                //calling the function which save the data in NSDI
                require([
                    "esri/Map",
                    "esri/views/MapView",
                    "esri/layers/FeatureLayer",
                    "esri/Graphic",
                    "esri/widgets/Expand",
                    "esri/widgets/FeatureForm", "esri/geometry/SpatialReference",
                    "esri/widgets/FeatureTemplates", "esri/geometry/Point",
                    "dojo/dom", "esri/config", "esri/core/urlUtils",
                    "esri/layers/GraphicsLayer",
                    "dojo/on"
                ], function(
                    Map,
                    MapView,
                    FeatureLayer,
                    Graphic,
                    Expand,
                    FeatureForm, SpatialReference,
                    FeatureTemplates, Point, dom, esriConfig, urlUtils,
                    GraphicsLayer, on
                ) {
                    var features = [{
                        "geometry": {
                            "longitude": lon,
                            "latitude": lat,
                            "type": "point",
                            "spatialReference": {
                                "wkid": 4326
                            }
                        },
                        "attributes": {
                            "hospital_n": name,
                            "address": address,
                            "hospital_type": "Other",
                            "hospital_c": hospital_type,
                            "x_coordina": lat,
                            "y_coordina": lon,
                            "hospital_i": response.hospital_i
                        }
                    }];

                    var layer_ = new FeatureLayer({
                        url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_Edit/FeatureServer/0"
                    });

                    const edits = {
                        addFeatures: features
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

                if (response.data) {
                    console.log('Data Available');
                }
                $('#myModal').modal('hide');

                $("#newOrgNotifi").append(
                    "<div class='alert alert-success m-2' id='newOrg_success'>New Other organization added successfully</div>"
                );

                setTimeout(function() {
                    location.reload();
                }, 2000);
            },
            error: function(xhr, status, error, response) {
                // Handle the API error
                // $("#newOrgNotifi").append(
                //     "<div class='alert alert-danger m-2' id='newOrg_success'>Error occured while adding new organization</div>"
                // ), (2000);
                console.log('Form submission to API failed');

                var responseObj = JSON.parse(xhr.responseText);

                if (responseObj.hasOwnProperty('errors')) {
                    var errors = responseObj.errors;

                    // Extract the error messages from the 'errors' object
                    var latitudeErrors = errors.latitude;
                    var longitudeErrors = errors.longitude;
                    var locationErrors = errors.location;
                    var nameErrors = errors.institution_name;
                    var typeErrors = errors.institution_type;

                    // Do something with the error messages
                    console.log(latitudeErrors);
                    console.log(longitudeErrors);
                    console.log(nameErrors);
                    console.log(typeErrors);
                    console.log(locationErrors);

                    document.getElementById('inst_lat').innerText = "";
                    if (latitudeErrors && latitudeErrors.length > 0) {
                        var errorLat = document.getElementById('inst_lat');
                        if (errorLat) {
                            errorLat.innerText = latitudeErrors[0];
                        }
                    }

                    document.getElementById('inst_long').innerText = "";
                    if (longitudeErrors && longitudeErrors.length > 0) {
                        var errorLong = document.getElementById('inst_long');
                        if (errorLong) {
                            errorLong.innerText = longitudeErrors[0];
                        }
                    }

                    document.getElementById('inst_name').innerText = "";
                    if (nameErrors && nameErrors.length > 0) {
                        var errorName = document.getElementById('inst_name');
                        if (errorName) {
                            errorName.innerText = nameErrors[0];
                        }
                    }

                    document.getElementById('inst_type').innerText = "";
                    if (typeErrors && typeErrors.length > 0) {
                        var errorType = document.getElementById('inst_type');
                        if (errorType) {
                            errorType.innerText = typeErrors[0];
                        }
                    }

                    document.getElementById('inst_location').innerText = "";
                    if (locationErrors && locationErrors.length > 0) {
                        var errorLocation = document.getElementById('inst_location');
                        if (errorLocation) {
                            errorLocation.innerText = locationErrors[0];
                        }
                    }

                }
            }
        });


    });

    require([
        "esri/Map",
        "esri/views/MapView",
        "esri/layers/FeatureLayer",
        "esri/Graphic",
        "esri/widgets/Expand",
        "esri/widgets/FeatureForm", "esri/geometry/SpatialReference",
        "esri/widgets/FeatureTemplates", "esri/geometry/Point",
        "dojo/dom", "esri/config", "esri/core/urlUtils",
        "esri/layers/GraphicsLayer",
        "dojo/on"
    ], function(
        Map,
        MapView,
        FeatureLayer,
        Graphic,
        Expand,
        FeatureForm, SpatialReference,
        FeatureTemplates, Point, dom, esriConfig, urlUtils, GraphicsLayer, on
    ) {
        let editFeature, highlight;

        const map = new Map({
            basemap: "osm"
        });
        const view = new MapView({
            container: "viewDiv",
            map: map,
            center: [79.929392, 7.5],
            zoom: 8
        });

        const graphicsLayer = new GraphicsLayer({
            title: "Current Location Buffer",

        });
        map.add(graphicsLayer);

        urlUtils.addProxyRule({
            urlPrefix: "gisapps.nsdi.gov.lk/server",
            proxyUrl: "https://gisapps.nsdi.gov.lk/Dotnet/proxy.ashx"
        });

        view.when(() => {
            view.surface.style.cursor = "crosshair";
        });

        view.on("click", function(event) {

            graphicsLayer.removeAll();
            console.log(event.mapPoint);

            document.getElementById("longitude").value = event.mapPoint.longitude;
            document.getElementById("latitude").value = event.mapPoint.latitude;

            var pt4 = new Point({ //Create a point
                type: "point",
                longitude: event.mapPoint.longitude,
                latitude: event.mapPoint.latitude
            });

            const simpleMarkerSymbol = {
                type: "simple-marker",
                style: "x"
            };


            const point4Graphic = new Graphic({
                geometry: pt4,
                symbol: simpleMarkerSymbol
            });

            graphicsLayer.add(point4Graphic);
        });
        var txt_lat = dom.byId("latitude");
        var txt_lon = dom.byId("longitude");
        on(txt_lat, "change", function() {
            updateMap();
        });
        on(txt_lon, "change", function() {
            updateMap();
        });

        function updateMap() {

            var lon = document.getElementById("longitude").value;
            var lat = document.getElementById("latitude").value;

            if (lon != '' && lat != '') {

                graphicsLayer.removeAll();

                const newPoint = new Point({
                    longitude: lon,
                    latitude: lat
                });


                const simpleMarkerSymbol = {
                    type: "simple-marker",
                    style: "x"
                };


                const point4Graphic = new Graphic({
                    geometry: newPoint,
                    symbol: simpleMarkerSymbol
                });

                graphicsLayer.add(point4Graphic);
                console.log(newPoint)

                view.goTo(newPoint)

            }
        }

    });
</script>
<script>
    $("#institution_name").on("input", function() {
        var institution_name_val = $(this).val();
        var pattern = /^[A-Za-z0-9 _-]+$/;

        if (!pattern.test(institution_name_val)) {
            $(this).get(0).setCustomValidity("Invalid characters.");
            $("#institution-error").text("Invalid characters.");
        } else {
            $(this).get(0).setCustomValidity("");
            $("#institution-error").text("");
        }
    });
</script>

</html>
