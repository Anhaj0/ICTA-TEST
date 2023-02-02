{{-- 
  @include('web_layout.header')
  <body style="background-color: #9EDDFF;" class="h-center">

   <?php json_encode($allInstitutions); ?>
   <div class="container h-custom">
    <div class="container p-5 center">
      <div class="card shadow-2-strong" style="border-radius: 1rem;">
        <div class="card-header p-4 " style="border-radius: 1rem 1rem 0 0; background-color: white;">
   <h1><span class="badge ">Sri Lanka Digital Health Atlas User Register</span></h1>
  </div>
                @if(Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                    @php
                        Session::forget('success');
                        header("refresh:3;url=/login");
                    @endphp
                </div>
        @endif

        @if(Session::has('fail'))
        <div class="alert alert-danger">
            {{ Session::get('fail') }}
            @php
                Session::forget('fail');
            @endphp
        </div>
        @endif
      <div class="card-body p-5 text-center">

     <form action="{{ route('user.register') }}" method="POST">
        @csrf

  <div class="form-group row p-2 center">
    <div class="col-10">
      <input type="text" name="fname" value="{{ old('fname') }}" class="form-control" placeholder="First Name">
      @if ($errors->has('fname'))
          <span class="text-danger">{{ $errors->first('fname') }}</span>
      @endif
    </div>
  </div>
  <div class="form-group row p-2 center">
    <div class="col-10">
      <input type="text" name="lname" value="{{ old('lname') }}" class="form-control" placeholder="Last Name">
      @if ($errors->has('lname'))
          <span class="text-danger">{{ $errors->first('lname') }}</span>
      @endif
    </div>
  </div>
  <div class="form-group row p-2 center">
    <div class="col-10" style="text-align:left">
      <!-- <input type="text" name="organization" value="{{ old('organization') }}" class="form-control" placeholder="Organization"> -->
         <select class="form-control select2bs4" name="organization_id" id="organization">
      <option value="{{ old('organization') }}" selected disabled>Select Organization</option>
        @for ($i = 0; $i < count($allInstitutions); $i++)

      <option {{ old('organization_id') == $allInstitutions[$i]['attributes']['objectid_1'] ? "selected" : "" }} value="{{ $allInstitutions[$i]['attributes']['objectid_1'] }}">{{ $allInstitutions[$i]['attributes']['hospital_n'] }}</option>

         @endfor
    </select>
       <input type="text" name="organization" id="test" hidden>
       @if ($errors->has('organization_id'))
          <span class="text-danger center">{{ $errors->first('organization_id') }}</span>
      @endif
    </div>
  </div>
  <div class="form-group row p-2 center">
    <div class="col-10">
      <input type="text" name="designation" value="{{ old('designation') }}" class="form-control" placeholder="Designation">
       @if ($errors->has('designation'))
          <span class="text-danger">{{ $errors->first('designation') }}</span>
      @endif
    </div>
  </div>
  <div class="form-group row p-2 center">
    <!-- <label for="inputEmail3" class="col-sm-2 col-form-label">User Category</label> -->
    <div class="col-10">
       <select class="form-control" name="user_category">
      <option value="{{ old('user_category') }}" selected disabled>Select user category</option>
      <option value="Medical Administrator" {{ old('user_category') == 'Medical Administrator' ? 'selected' : '' }}>Medical Administrator </option>
      <option value="MOH - Health Information Unit Users" {{ old('user_category') == 'MOH - Health Information Unit Users' ? 'selected' : '' }}>MOH - Health Information Unit Users</option>
      <option value="Digital Health Policy makers" {{ old('user_category') == 'Digital Health Policy makers' ? 'selected' : '' }}>Digital Health Policy makers</option>
      <option value="Strategists" {{ old('user_category') == 'Strategists' ? 'selected' : '' }}>Strategists</option>
      <option value="Implementers" {{ old('user_category') == 'Implementers' ? 'selected' : '' }}>Implementers</option>
    </select>
    </div>
       @if ($errors->has('user_category'))
          <span class="text-danger">{{ $errors->first('user_category') }}</span>
      @endif
  </div>
  <div class="form-group row p-2 center">
    <div class="col-10">
      <input type="text" name="reason" value="{{ old('reason') }}" class="form-control" placeholder="Reason for registration">
       @if ($errors->has('reason'))
          <span class="text-danger">{{ $errors->first('reason') }}</span>
      @endif
    </div>
  </div>
    <div class="form-group row p-2 center">
    <div class="col-10">
      <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email address">
        @if ($errors->has('email'))
          <span class="text-danger">{{ $errors->first('email') }}</span>
      @endif
    </div>
  </div>
    <div class="form-group row p-2 center">
    <div class="col-10">
      <input type="password" name="password" class="form-control" placeholder="Password must be at least 8 characters">
    </div>
     @if ($errors->has('password'))
          <span class="text-danger">{{ $errors->first('password') }}</span>
      @endif
  </div>
  <div class="form-group row p-2 center">
    <!-- <label for="inputPassword3" class="col-4 col-form-label">Password</label> -->
    <div class="col-10">
      <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password must be at least 8 characters">
       @if ($errors->has('confirm_password'))
          <span class="text-danger">{{ $errors->first('confirm_password') }}</span>
      @endif
    </div>
  </div>


  <div class="form-group row p-2 center">
    <div class="col-10 text-center">
      <button type="submit" id="register_btn" class="btn btn-info btn-block p-2">Register</button>
    </div>
  </div>
    <div class="form-group row p-2 center">
    <div class="col-10 text-center">
       <button type="button" onclick="window.location='{{ URL::to('/') }}'" class="btn btn-secondary btn-block p-2">Back</button>
    </div>
  </div>

  <p>Already have an account ? <a href="{{ URL::to('/login') }}" class="link-info">Login here</a></p>
</form>

</div>
</div>
</div>

  </div>

  </body>
  <script type="text/javascript">
    // $('#organization').on('change', function() {
          $("#register_btn").click(function() {
      var data = $("#organization option:selected").text();
      $("#test").val(data);
    })
  </script>
</html> --}}

@include('web_layout.header')

<body style="background-color: #9EDDFF;" class="h-center">


    <div class="container h-custom">
        <div class="container p-5 center">
            <div class="card shadow-2-strong" style="border-radius: 1rem;">
                <div class="card-header p-4 " style="border-radius: 1rem 1rem 0 0; background-color: white;">
                    <h1><span class="badge ">Sri Lanka Digital Health Atlas User Register</span></h1>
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

                {{-- @if ($errors->has('fname') || $errors->has('lname') || $errors->has('designation') || $errors->has('organization_id') || $errors->has('user_category') || $errors->has('email') || $errors->has('reason') || $errors->has('contact_num') || $errors->has('reason') || $errors->has('password') || $errors->has('confirm_password')){

                }
                @endif --}}

                <div class="card-body p-5 text-center">

                    {{-- Modal for the add new Other Organization --}}
                    <div class="modal fade bd-example-modal-lg" id="myModal" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalCenterTitle">Add New Other Institution</h5>
                                </div>
                                <div class="modal-body">
                                    <form class="addNewOrg" method="POST" action="{{ url('/addNewOrg') }}">
                                        @csrf
                                        <div class="form-row">
                                            <div class="col-md-12 mb-3">
                                                <input type="text" name="institution_name" class="form-control"
                                                    id="institution_name" placeholder="Institution Name" required>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-md-6 mb-3">
                                                <input type="text" name="latitude" class="form-control"
                                                    id="latitude" placeholder="latitude" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <input type="text" name="longitude" class="form-control"
                                                    id="longitude" placeholder="longitude" required>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-md-12 mb-3">
                                                <input type="text" name="location" class="form-control"
                                                    id="location" placeholder="location" required>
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
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary my-1">Submit</button>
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
                                <input type="text" name="fname" value="{{ old('fname') }}" class="form-control"
                                    placeholder="First Name" id="fname">
                                @if ($errors->has('fname'))
                                    <span class="text-danger">{{ $errors->first('fname') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="text" name="lname" value="{{ old('lname') }}" class="form-control"
                                    placeholder="Last Name">
                                @if ($errors->has('lname'))
                                    <span class="text-danger">{{ $errors->first('lname') }}</span>
                                @endif
                            </div>
                        </div>


                        {{-- Select specific organization --}}
                        <div class="form-group row p-2 center">
                            <div class="col-10" style="text-align:left">
                                <select class="form-control select2b4" name="organization_type" id="organization_type">
                                    <option value="{{ 'disabled' }}" selected disabled>Select type of the
                                        oraganization</option>
                                    <option value="{{ 'ministry' }}"
                                        {{ old('organization_type') == 'ministry' ? 'selected' : '' }}>Ministry
                                        Organizations</option>
                                    <option value="{{ 'other' }}"
                                        {{ old('organization_type') == 'other' ? 'selected' : '' }}>Other
                                        Oraganizations</option>
                                </select>
                            </div>
                        </div>


                        {{-- Select Other Organization --}}
                        <div class="form-group row p-2 center" id="select_org_other">
                            <div class="col-8" style="text-align:left">
                                <div>
                                    <select class="form-control select2bs4" name="other_org"
                                        id="select_other_organization">
                                        <option value="{{ old('other_org') }}" selected disabled>
                                            Select Other Organization
                                        </option>

                                        @foreach ($institutions as $institution)
                                            <option value="{{ $institution->institution_name }}"
                                                {{ old('other_org') == $institution->institution_name ? 'selected' : '' }}>
                                                {{ $institution->institution_name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                                <input type="text" name="ksksk" id="test_org" hidden>
                                @if ($errors->has('organization_id'))
                                    <span class="text-danger center">{{ $errors->first('organization_id') }}</span>
                                @endif
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                    data-target="#myModal" value="">
                                    New
                                </button>
                            </div>
                        </div>




                        {{-- Select Ministry Organizations --}}
                        <div class="form-group row p-2 center" id="select_org_ministry">
                            <div class="col-10" style="text-align:left">
                                <select class="form-control select2bs4" name="organization_id"
                                    id="select_organization">
                                    <option value="{{ old('organization_id') }}" selected disabled>Select Ministry
                                        Organization
                                    </option>
                                    @for ($i = 0; $i < count($allInstitutions); $i++)
                                        <option
                                            {{ old('organization_id') == $allInstitutions[$i]['attributes']['objectid_1'] ? 'selected' : '' }}
                                            value="{{ $allInstitutions[$i]['attributes']['objectid_1'] }},{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                            {{ $allInstitutions[$i]['attributes']['hospital_n'] }}</option>
                                    @endfor
                                </select>
                                <input class="save_input" type="text" name="org" id="test"
                                    value="" hidden>
                                @if ($errors->has('organization_id'))
                                    <span class="text-danger center">{{ $errors->first('organization_id') }}</span>
                                @endif
                            </div>
                        </div>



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
                                    <option value="Approver"
                                        {{ old('user_category') == 'Approver' ? 'selected' : '' }}>
                                        Approver</option>
                                    <option value="MoH Admin"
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
                                    class="form-control" placeholder="Telephone">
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
                            </div>
                            @if ($errors->has('password'))
                                <span class="text-danger">{{ $errors->first('password') }}</span>
                            @endif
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

                        <p>Already have an account ? <a href="{{ URL::to('/login') }}" class="link-info">Login
                                here</a></p>
                    </form>

                </div>
            </div>
        </div>

    </div>

</body>
<script type="text/javascript">
    $("#register_btn").click(function() {
        $(".select2bs4").click(function() {
            $('.save_input').val(this.value == 0 ? '' : this.value);
        });


        // if ($('#organization_type').val() == 'ministry' && $("#reg_form").error()) {
        //         console.log($('#organization_type').val());

        //         $('#select_org_ministry').show();
        //         $('#select_org_other').hide();

        //     } else if ($('#organization_type').val() == 'other' && $("#reg_form").error()) {

        //         console.log($('#organization_type').val());

        //         $('#select_org_other').show();
        //         $('#select_org_ministry').hide();

        //     }

    });

    $(document).ready(function() {


        $("#select_organization").change(function() {
            $('#test').val(this.value == 0 ? '' : this.value);
        });


        $('#select_org_ministry').hide();
        $('#select_org_other').hide();
        $('#addNewOther').hide();


        $('#organization_type').click(function() {
            if ($(this).val() == 'ministry') {

                $('#select_org_ministry').show();
                $('#select_org_other').hide();

            } else if ($(this).val() == 'other') {

                $('#select_org_other').show();
                $('#select_org_ministry').hide();

            }
        });
    });


    $('#select_other_organization').change(function() {

        console.log("changed:");
        if ($(this).val() == "") {
            console.log("checked:");
            $('#myModal').modal('show');
        }
    });

    // if (!$("#reg_form").valid()) {

    //     console.log("validation working");
    // }
</script>

</html>

