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
                        <div class="alert alert-danger" id="errorMessage" hidden>
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                User Details
                            </h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->


                        <form>
                            <input readonly type="text" class="form-control" id="id"
                                value={{ $user_details->id }} hidden />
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

                                        <?php json_encode($allInstitutions); ?>
                                        <label>Health Institution Name * (The institution you chose when user
                                            registering)</label>
                                        <select id="organization" class="form-control select2bs4" style="width: 100%;">
                                            {{-- <option selected="selected" disabled>Select health institution Name</option> --}}
                                            @if ($specificInstitution == "Institution can't be found")
                                                <option value="{{ $specificInstitution }}" selected disabled>
                                                    {{ $specificInstitution }}
                                                </option>
                                                @for ($i = 0; $i < count($allInstitutions); $i++)
                                                    <option
                                                        value="{{ $allInstitutions[$i]['attributes']['objectid_1'] }}"
                                                        data-name="{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                                        {{ $allInstitutions[$i]['attributes']['hospital_n'] }}</option>
                                                @endfor
                                            @else
                                                @for ($i = 0; $i < count($allInstitutions); $i++)
                                                    <option
                                                        {{ $specificInstitution == $allInstitutions[$i]['attributes']['hospital_n'] ? 'selected' : '' }}
                                                        value="{{ $allInstitutions[$i]['attributes']['objectid_1'] }}"
                                                        data-name="{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                                        {{ $allInstitutions[$i]['attributes']['hospital_n'] }}</option>
                                                @endfor
                                            @endif
                                        </select>
                                        @if ($errors->has('HIN'))
                                            <span class="text-danger ">{{ $errors->first('HIN') }}</span>
                                        @endif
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
                                        <input id="user_cat" readonly type="text" class="form-control"
                                            name="user_category" value="{{ $user_details->user_category }}" />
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
                                    <p id="status_to_btn_approve" style="display: none;">{{ $num }}</p>
                                    <p style="font-size: 20px" id="message" hidden>
                                        <strong>{{ $already_approved }}</strong>
                                    </p>
                                </div>

                                <div class="card-footer">
                                    <div class="form-row pl-3 pr-3">
                                        @if ($user_details->moh_status == 0)
                                            <div class="form-group col-md-2 pr-3">
                                                <button id="statusButton0" type="button" value="2"
                                                    class="btn btn-block btn-danger">Reject</button>
                                            </div>
                                            <div class="form-group col-md-2 pr-3">
                                                <button id="statusButton1" type="button" value="1"
                                                    class="btn btn-block btn-success">Approve</button>
                                            </div>
                                        @elseif ($user_details->moh_status == 1)
                                            <div class="form-group col-md-2 pr-3">
                                                <button type="button" value="2"
                                                    class="btn btn-block btn-danger"
                                                    id="statusButton0">Reject</button>
                                            </div>
                                        @else
                                            <div class="form-group col-md-2 pr-3">
                                                <button type="button" value="1"
                                                    class="btn btn-block btn-success"
                                                    id="statusButton1">Approve</button>
                                            </div>
                                        @endif

                                        <div class="form-group col-md-2 pr-3">
                                            <button type="button" value="update_user"
                                                class="btn btn-block btn-primary" id="update_user"
                                                hidden>Update</button>
                                        </div>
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

        $('#organization').on('change', function() {

            $('#update_user').removeAttr('hidden');

        });

        $('#update_user').on('click', function() {

            var organization_id = $('#organization').val();
            var organization = $('option:selected', '#organization').data('name');
            var user_id = $('#id').val();
            var user_cat = $('#user_cat').val();

            console.log(organization_id, organization, user_id, user_cat);



            console.log(organization, user_id, organization_id);
            $.ajax({
                url: "{{ route('update_user') }}",
                type: 'POST',
                data: {
                    organization_id: organization_id,
                    organization: organization,
                    user_id: user_id,
                    user_cat: user_cat
                },
                success: function(response) {
                    if (response.success == false) {
                        console.log(response.success);
                        $('#errorMessage').text(response.message).removeAttr('hidden');
                        setTimeout(function() {
                            window.location.reload();
                        }, 3500);
                    } else {
                        toastr.success(response.message);
                        setTimeout(function() {
                            window.location.reload();
                        }, 3000);
                    }
                },
                error: function(error) {
                    $('#errorMessage').text(xhr.response).removeAttr('hidden');
                    console.error('Form Updation failed!');
                    console.error('Error details:', xhr, status, error);
                }
            });
        });


        var myParagraph = $("#status_to_btn_approve");
        var value = myParagraph.text();
        console.log(value);


        //if already having data approver or data entry officer for 
        // same institution hide approve button and show the message
        if (value == "0") {
            $('#statusButton1').attr('hidden', '');
            $('#message').removeAttr('hidden');
            console.log("hide");
        }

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

        $('#statusButton0 , #statusButton1').on('click', function() {

            var status = $(this).val();
            var id = $("#id").val();

            console.log(status, id);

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
