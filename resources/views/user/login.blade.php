@include('web_layout.header')

<style>
    /* Default styles */
    .card {
        min-width: 60%;
    }

    .p-5 {
        min-width: 100%;
        padding: 1rem !important;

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
        .card {
            min-width: 60%;
        }

        .p-5 {
            min-width: 100%;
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

<body style="background-color: #9EDDFF;" class="center">

    <div class="container h-custom">
        <div class="container p-5 center">
            <div class="card shadow-2-strong" style="border-radius: 1rem;">
                <div class="card-header p-4 "
                    style="border-radius: 1rem 1rem 0 0; background-color: white; display: grid;
                justify-content: center; ">
                    <h1><span class="badge ">Sri Lanka Digital Health Atlas</span></h1>
                    <h1 class="text-center"><span class="badge">User Login</span></h1>
                </div>
                <div class="card-body p-5 text-center">

                    <form action="{{ route('user.login') }}" method="POST">
                        @csrf

                        @if (Session::has('fail'))
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                {{ Session::get('fail') }}
                                @php
                                    Session::forget('fail');
                                @endphp
                            </div>
                        @endif

                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                    placeholder="Email address">
                                @if ($errors->has('email'))
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-10">
                                <input type="password" name="password" class="form-control" placeholder="Password">
                                @if ($errors->has('password'))
                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-7 col-sm-5 col-md-5 text-left">
{{--                                <input type="checkbox" name="remember" class="form-control-input" id="remember"--}}
{{--                                    {{ old('remember') ? 'checked' : '' }}>--}}
{{--                                <label class="form-control-label" for="remember">Remember me</label>--}}
                            </div>
                            <div class="col-7 col-sm-5 col-md-5 text-right">
                                <!-- <input type="checkbox" class="form-control-input" id="exampleCheck1"> -->
                                <a href="{{ URL::to('/forgot') }}">Forgot Password ?</a>
                            </div>
                        </div>

                        <div class="form-group row p-2 center">
                            <div class="col-10 text-center">
                                <button type="submit" class="btn btn-info btn-block p-2">Log in</button>
                            </div>
                        </div>
                        <div class="form-group row p-2 center">
                            <div class="col-10 text-center">
                                <button type="button" onclick="window.location='{{ URL::to('/') }}'"
                                    class="btn btn-secondary btn-block p-2">Back</button>
                            </div>
                        </div>

                        <p>Don't have an account ? <a href="{{ URL::to('/register') }}" class="link-info">Register
                                here</a></p>
                    </form>

                </div>
            </div>
        </div>

    </div>

</body>

</html>

@push('css')
    <link href="{{ asset('css/login.css') }}" rel="stylesheet" />
@endpush
