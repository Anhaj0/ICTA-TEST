 @include('web_layout.header')
  <body style="background-color: #9EDDFF;" class="center">

   <div class="container h-custom">    

    <div class="container p-5 center">
      <div class="card shadow-2-strong" style="border-radius: 1rem;">
        <div class="card-header p-4 " style="border-radius: 1rem 1rem 0 0; background-color: white;">
   <h1><span class="badge ">Sri Lanka Digital Health Atlas Password Reset</span></h1>
  </div>
  @if(Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                    @php
                        Session::forget('success');
                        header("refresh:5;url=/login");
                    @endphp
                </div>
        @endif
   @if(Session::has('fail'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        {{ Session::get('fail') }}
        @php
            Session::forget('fail');
        @endphp
    </div>
    @endif
      <div class="card-body p-5 text-center">

  <form action="{{ route('user.password_reset') }}" method="POST">
   @csrf
      
         <input type="hidden" name="token" value="{{ request()->segment(2) }}">
  <div class="form-group row p-2 center">
    <div class="col-10">
      <input type="email" name="email" class="form-control form-control" placeholder="Email address">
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
      <button type="submit" class="btn btn-info btn-block p-2">Reset Password</button>     
    </div>
  </div>
  </form>
   



</div>
</div>
</div>

    <!-- <div id="viewDiv">
    </div> -->


  </div>
   
  </body>


  
</html>