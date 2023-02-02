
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
</html>
