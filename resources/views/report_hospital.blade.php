@include('admin_layout.header')
<div class="wrapper">
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">

        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Report Generating Hospital</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form enctype="multipart/form-data" id="form">
                                    @csrf
                                    <div class="card-body">
                                        <div class="form-row pl-3 pr-3">
                                            <div class="form-group col-md-6 pr-3">

                                                <?php json_encode($allInstitutions); ?>
                                                <label>Health Institution Name * (The institution you chose when user
                                                    registering)</label>
                                                <select id="Institute_id" class="form-control select2bs4"
                                                    style="width: 100%;" name="HIN">
                                                    <option selected="selected" disabled>Select health institution Name
                                                    </option>

                                                    @for ($i = 0; $i < count($allInstitutions); $i++)
                                                        <option
                                                            value="{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                                            {{ $allInstitutions[$i]['attributes']['hospital_n'] }}
                                                        </option>
                                                    @endfor

                                                </select>
                                                @if ($errors->has('HIN'))
                                                    <span class="text-danger ">{{ $errors->first('HIN') }}</span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-6 pr-3">
                                                <label>Health Institution Type *</label>
                                                <select class="form-control select2bs4" id="institution_type"
                                                    style="width: 100%;" name="institution_type">
                                                    <option selected="selected" disabled="disabled">Select health
                                                        Institution Type</option>

                                                    @for ($k = 0; $k < count($allInstitutions); $k++)
                                                        <option
                                                            value="{{ $allInstitutions[$k]['attributes']['hospital_c'] }}"
                                                            data-type="{{ $allInstitutions[$k]['attributes']['objectid_1'] }}">
                                                            {{ $allInstitutions[$k]['attributes']['hospital_c'] }}
                                                        </option>
                                                    @endfor

                                                </select>
                                                @if ($errors->has('institution_type'))
                                                    <span
                                                        class="text-danger">{{ $errors->first('institution_type') }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-row pl-3 pr-3">

                                            <div class="form-group col-md-6 pr-3">
                                                <label>Health Institution Location (Address) *</label>

                                                <select class="form-control select2bs4" id="institution_location"
                                                    style="width: 100%;" name="institution_location">

                                                    <option selected="selected" disabled="disabled">Select health
                                                        Institution Location
                                                    </option>
                                                    @for ($y = 0; $y < count($allInstitutions); $y++)
                                                        <option
                                                            value="{{ $allInstitutions[$y]['attributes']['address'] }}"
                                                            data-address="{{ $allInstitutions[$y]['attributes']['objectid_1'] }}">
                                                            {{ $allInstitutions[$y]['attributes']['address'] }}
                                                        </option>
                                                    @endfor
                                                </select>
                                                @if ($errors->has('institution_location'))
                                                    <span
                                                        class="text-danger">{{ $errors->first('institution_location') }}</span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-6 pr-3">
                                                <label>Name of the Health Information System/Digital
                                                    Health Solution</label>
                                                <div style="display: flex">
                                                    <select class="form-control select2bs4" id="system_name"
                                                        style="width: 100%;" name="system_name">

                                                        <option selected="selected" disabled="disabled">Select health
                                                            Information System
                                                        </option>
                                                        @foreach ($systems as $system)
                                                            <option value="{{ $system->short_code }}">
                                                                {{ $system->system_name }} / {{ $system->short_code }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($errors->has('system_name'))
                                                    <span
                                                        class="text-danger">{{ $errors->first('system_name') }}</span>
                                                @endif
                                                <span id="span_system_name" class="text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="form-row pl-3 pr-3">

                                            <div class="form-group col-md-6 pr-3">
                                                <label>Form Name *</label>
                                                <select id="Institute_id" class="form-control select2bs4"
                                                    style="width: 100%;" name="form_name" required>
                                                    <option selected="selected" disabled>Select Form</option>
                                                    <option value="form_one">Form One</option>
                                                    <option value="form_two">Form Two</option>
                                                    <option value="form_three">Form Three</option>
                                                </select>
                                            </div>

                                        </div>

                                        <div class="form-row pl-3 pr-3 mr-3" style="float: right">
                                            <button style="width: 150px; " type="submit" class="btn btn-secondary"
                                                id="reset">Reset</button>
                                            <button style="width: 150px;" type="submit" class="btn btn-success ml-2"
                                                id="set">Generate Report</button>
                                        </div>
                                        <!-- /.card-body -->
                                    </div>
                                    <!-- /.card -->
                                </form>
                                <br>
                                <hr>
                                <br>

                                <div class="card" id="table">
                                    <div class="card-header">
                                        <h3 class="card-title">Application 01 List</h3>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                        <table id="pending_users" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Institution name</th>
                                                    <th>Institution name</th>
                                                    <th>Institution name</th>
                                                    <th>System </th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        </section>
    </div>
</div>
@include('admin_layout.footer')
<!-- Bootstrap 4 -->

</body>

<script>
    $(document).ready(function() {
        $("#table").hide();
        $("#reset").hide();

        $("#set").click(function() {
            $("#set").hide();
            $("#reset").show();
        });

        $("#form").submit(function(e) {
            e.preventDefault();

            $.ajax({
                type: "POST",
                url: "report_hospital_submit",
                data: $("#form").serialize(),
                success: function(response) {
                    // Handle the returned data


                    if (response.data) {
                        $("#table").show();
                    }

                    console.log(response);
                    console.log(response.data);

                    $.each(response.data, function(index, item) {
                        // Append a new row to the table for each item
                        $("#table-body").append(
                            "<tr><td>" + item.institution_name +
                            "</td><td>" + item.institution_type +
                            "</td><td>" + item.institution_id +
                            "</td><td>" + item.system_name +
                            "</td></tr>"
                        );
                    });

                    $("#pending_users").DataTable({
                        "responsive": true,
                        "lengthChange": false,
                        "autoWidth": false,
                        "buttons": ["copy", "csv", "excel", "pdf", "print",
                            "colvis"
                        ]
                    }).buttons().container().appendTo(
                        '#pending_users_wrapper .col-md-6:eq(0)');
                    $('#example2').DataTable({
                        "paging": true,
                        "lengthChange": false,
                        "searching": false,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                    });
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                }
            });
        });

        $("#reset").click(function() {
            location.reload();
        });

    });
</script>

<!-- Bootstrap 4 -->
<script src="{{ asset('admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<!-- DataTables  & Plugins -->
<script src="{{ asset('admin/plugins/datatables/jquery.dataTables.min.js') }}"
    src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{ asset('admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('admin/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('admin/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('admin/plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ asset('admin/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('admin/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('admin/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

</html>
