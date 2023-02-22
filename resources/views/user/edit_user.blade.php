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
        <div class="container-fluid">
            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">
                                User Details
                            </h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->


                        <form>
                            <input readonly type="text" class="form-control" id="id" value="{{ $user_details->id }}"
                                hidden />
                            <div class="card-body">
                                <div class="form-row pl-3 pr-3">
                                    <div class="form-group col-md-6 pr-3">
                                        <label for="exampleInputEmail1">First Name</label>
                                        <input readonly type="text" class="form-control" id="exampleInputEmail1"
                                            value="{{ $user_details->first_name }}" placeholder="Enter First Name" />
                                    </div>

                                    <div class="form-group col-md-6 pr-3">
                                        <label for="exampleInputEmail1">Last Name</label>
                                        <input readonly type="text" class="form-control" id="exampleInputEmail1"
                                            value="{{ $user_details->last_name }}" placeholder="Enter Last Name" />
                                    </div>
                                </div>

                                <div class="form-row pl-3 pr-3">
                                    <div class="form-group col-md-6 pr-3">
                                        <label for="exampleInputEmail1">Organization</label>
                                        <input readonly type="text" class="form-control" id="exampleInputEmail1"
                                            value="{{ $user_details->organisation }}"
                                            placeholder="Enter Organization" />
                                    </div>

                                    <div class="form-group col-md-6 pr-3">
                                        <label for="exampleInputEmail1">Designation</label>
                                        <input readonly type="text" class="form-control" id="exampleInputEmail1"
                                            value="{{ $user_details->designation }}" placeholder="Enter Designation" />
                                    </div>
                                </div>

                                <div class="form-row pl-3 pr-3">
                                    <div class="form-group col-md-6 pr-3">
                                        <label for="exampleInputEmail1">User Category</label>
                                        <input readonly type="text" class="form-control" name="user_category"
                                            value="{{ $user_details->user_category }}"/>
                                        {{-- <select class="form-control" name="user_category">
                                            <option value="{{ $user_details->user_category }}" selected disabled>Select
                                                user category</option>
                                            <option value="Medical Administrator"
                                                {{ $user_details->user_category == 'Medical Administrator' ? 'selected' : '' }}>
                                                Medical Administrator</option>
                                            <option value="MOH - Health Information Unit Users"
                                                {{ $user_details->user_category == 'MOH - Health Information Unit Users' ? 'selected' : '' }}>
                                                MOH - Health Information Unit Users</option>
                                            <option value="Digital Health Policy makers"
                                                {{ $user_details->user_category == 'Digital Health Policy makers' ? 'selected' : '' }}>
                                                Digital Health Policy makers</option>
                                            <option value="Strategists"
                                                {{ $user_details->user_category == 'Strategists' ? 'selected' : '' }}>
                                                Strategists</option>
                                            <option value="Implementers"
                                                {{ $user_details->user_category == 'Implementers' ? 'selected' : '' }}>
                                                Implementers</option>
                                        </select> --}}
                                    </div>

                                    <div class="form-group col-md-6 pr-3">
                                        <label for="exampleInputEmail1">Reason for Registration</label>
                                        <input readonly type="text" class="form-control" id="exampleInputEmail1"
                                            value="{{ $user_details->registration_reason }}"
                                            placeholder="Enter Reason for Registration" />
                                    </div>
                                </div>

                                <div class="form-row pl-3 pr-3">
                                    <div class="form-group col-md-6 pr-3">
                                        <label for="exampleInputEmail1">Email</label>
                                        <input readonly type="text" class="form-control" id="exampleInputEmail1"
                                            value="{{ $user_details->email }}" placeholder="Enter Email address" />
                                    </div>

                                    <div class="form-group col-md-6 pr-3">
                                        <label for="exampleInputEmail1">User Status</label>
                                        @if ($user_details->moh_status == 1)
                                            <div class="form-group  bg-success col-md-12 pr-3">
                                                <label class="badge badge-success">Approved</label>
                                            </div>
                                        @elseif ($user_details->moh_status == 0)
                                            <div class="form-group  bg-warning col-md-12 pr-3">
                                                <label class="badge badge-warning">Pending</label>
                                            </div>
                                        @else
                                            <div class="form-group  badge-danger col-md-12 pr-3">
                                                <label class="badge badge-danger">Reject</label>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group col-md-12 pr-6">
                                    <p style="font-size: 20px"><strong>{{$already_approved}}</strong></p>
                                </div>

                                <div class="card-footer">
                                    <div class="form-row pl-3 pr-3">
                                        @if ($user_details->moh_status == 0)
                                            <div class="form-group col-md-2 pr-3">
                                                <button type="button" value="1"
                                                    class="btn btn-block btn-success">Approve</button>
                                            </div>
                                            <div class="form-group col-md-2 pr-3">
                                                <button type="button" value="2"
                                                    class="btn btn-block btn-danger">Reject</button>
                                            </div>
                                        @elseif ($user_details->moh_status == 1)
                                            <div class="form-group col-md-2 pr-3">
                                                <button type="button" value="2"
                                                    class="btn btn-block btn-danger">Reject</button>
                                            </div>
                                        @else
                                            <div class="form-group col-md-2 pr-3">
                                                <button type="button" value="1"
                                                    class="btn btn-block btn-success">Approve</button>
                                            </div>
                                        @endif
                                    </div>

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

<script type="text/javascript">
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        toastr.options = {
            "closeButton": true,
            "newestOnTop": true,
            "positionClass": "toast-top-right"
        };

        $('button').on('click', function() {

            var status = $(this).val();
            var id = $("#id").val();

            $.ajax({
                type: "POST",
                url: "{{ url('update_status') }}",
                data: {
                    id: id,
                    status: status
                },
                dataType: 'json',
                success: function(response) {
                    console.log("Success");
                    toastr.success(response.success);
                    setTimeout(function() {
                        window.location.reload();
                        // window.location.href = "/users";
                    }, 2000);
                },
                error: function(e) {
                    if (e.status >= 400 && e.status <= 500) {

                        toastr.error(e.responseJSON.message);
                        setTimeout(function() {
                            window.location.reload();
                            // window.location.href = "/users";
                        }, 2500);
                    } else {

                        toastr.error(e.responseJSON.message);
                        setTimeout(function() {
                            window.location.reload();
                            // window.location.href = "/users";
                        }, 2500);
                    }
                }

                // }
            });
        });

    });
</script>
