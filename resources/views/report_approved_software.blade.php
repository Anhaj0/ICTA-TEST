@include('admin_layout.header')
<div class="wrapper">
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">

        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @if (session()->has('message'))
                    <div class="alert alert-danger" id="error-message">
                        {{ session()->get('message') }}
                    </div>
                @endif
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">System-Wise Report Generation</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form action={{ url('report_approved_software_submit') }} method="GET"
                                    enctype="multipart/form-data" id="form">
                                    @csrf
                                    <div class="card-body">
                                        <div class="form-row pl-3 pr-3">
                                            <div class="form-group col-md-6 pr-3">
                                                <label>Form Name (form number) *</label>
                                                <select id="form_name" class="form-control select2bs4"
                                                    style="width: 100%;" name="form_name" required>
                                                    <option selected disabled>Select Form</option>
                                                    <option {{ old('form_name') == 'form_one' ? 'selected' : '' }}
                                                        value='form_one'>Form One</option>
                                                    <option {{ old('form_name') == 'form_two' ? 'selected' : '' }}
                                                        value='form_two'>Form Two</option>
                                                    <option {{ old('form_name') == 'form_three' ? 'selected' : '' }}
                                                        value='form_three'>Form Three</option>
                                                </select>
                                                @if ($errors->has('form_name'))
                                                    <span class="text-danger"
                                                        id="error_form">{{ $errors->first('form_name') }}</span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-6 pr-3">
                                                <label>Name of the Health Information System (Digital
                                                    Health Solution) *</label>
                                                <div style="display: flex">
                                                    <select class="form-control select2bs4" id="system_name"
                                                        style="width: 100%;" name="system_name" required>

                                                        <option selected disabled="disabled">Select health
                                                            Information System
                                                        </option>
                                                        <option {{ old('system_name') == 'all' ? 'selected' : '' }}
                                                            value="all"> All </option>
                                                        @foreach ($systems as $system)
                                                            <option
                                                                {{ old('system_name') == $system->short_code ? 'selected' : '' }}
                                                                value="{{ $system->short_code }}">
                                                                {{ $system->system_name }} / {{ $system->short_code }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($errors->has('system_name'))
                                                    <span class="text-danger"
                                                        id="error_system">{{ $errors->first('system_name') }}</span>
                                                @endif
                                            </div>

                                        </div>

                                        <div class="form-row pl-3 pr-3">
                                            <div class="form-group col-md-6 pr-3">
                                                <label>Form Status (HOSPITAL) *</label>
                                                <div style="display: flex; margin-top:5px;">
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input form_status_hospital"
                                                            type="radio" name="form_status_hospital"
                                                            id="flexRadioDefaultHOS1" value='all'
                                                            {{ old('form_status_hospital') === 'all' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefaultHOS1">
                                                            All
                                                        </label>
                                                    </div>
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input form_status_hospital"
                                                            type="radio" name="form_status_hospital"
                                                            id="flexRadioDefaultHOS2" value='Approved'
                                                            {{ old('form_status_hospital') === 'Approved' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefaultHOS2">
                                                            Approved
                                                        </label>
                                                    </div>
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input form_status_hospital"
                                                            type="radio" name="form_status_hospital"
                                                            id="flexRadioDefaultHOS3" value='Pending'
                                                            {{ old('form_status_hospital') === 'Pending' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefaultHOS3">
                                                            Pending
                                                        </label>
                                                    </div>
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input form_status_hospital"
                                                            type="radio" name="form_status_hospital"
                                                            id="flexRadioDefaultHOS4" value='Rejected'
                                                            {{ old('form_status_hospital') === 'Rejected' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefaultHOS4">
                                                            Rejected
                                                        </label>
                                                    </div>
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input form_status_hospital"
                                                            type="radio" name="form_status_hospital"
                                                            id="flexRadioDefaultHOS5" value='Reverted'
                                                            {{ old('form_status_hospital') === 'Reverted' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefaultHOS5">
                                                            Reverted
                                                        </label>
                                                    </div>
                                                </div>
                                                @if ($errors->has('form_status_hospital'))
                                                    <span class="text-danger"
                                                        id="error_system_status">{{ $errors->first('form_status_hospital') }}</span>
                                                @endif
                                            </div>
                                            <div class="form-group col-md-6 pr-3">
                                                <label>Form Status (MOH) *</label>
                                                <div style="display: flex; margin-top:5px;">
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input" type="radio"
                                                            name="form_status" id="flexRadioDefault1" value='all'
                                                            {{ old('form_status_hospital') === 'all' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefault1">
                                                            All
                                                        </label>
                                                    </div>
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input" type="radio"
                                                            name="form_status" id="flexRadioDefault2" value='Approved'
                                                            {{ old('form_status') === 'Approved' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefault2">
                                                            Approved
                                                        </label>
                                                    </div>
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input" type="radio"
                                                            name="form_status" id="flexRadioDefault3" value='Pending'
                                                            {{ old('form_status') === 'Pending' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefault3">
                                                            Pending
                                                        </label>
                                                    </div>
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input" type="radio"
                                                            name="form_status" id="flexRadioDefault4"
                                                            value='Rejected'
                                                            {{ old('form_status') === 'Rejected' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefault4">
                                                            Rejected
                                                        </label>
                                                    </div>
                                                    <div class="form-check ml-2">
                                                        <input class="form-check-input" type="radio"
                                                            name="form_status" id="flexRadioDefault5"
                                                            value='Reverted'
                                                            {{ old('form_status') === 'Reverted' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexRadioDefault5">
                                                            Reverted
                                                        </label>
                                                    </div>

                                                </div>
                                                @if ($errors->has('form_status'))
                                                    <span class="text-danger"
                                                        id="error_system_hospital_status">{{ $errors->first('form_status') }}</span>
                                                @endif

                                            </div>

                                        </div>

                                        <div class="form-row pl-3 pr-3 mr-3" style="float: right">
                                            <button style="width: 150px;" type="submit" class="btn btn-success ml-2"
                                                id="set">Generate
                                                Report</button>
                                        </div>
                                        <!-- /.card-body -->
                                    </div>
                                    <!-- /.card -->
                                </form>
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

        $('#set').click(function() {
            $('#error_system_status').text('');
            $('#error_system_hospital_status').text('');
        });

        $('#system_name').on('change', function() {
            $('#error_system').text('');
        });

        $('#form_name').on('change', function() {
            $('#error_form').text('');
        });

        // var form_status = $('.form_status:checked').val();
        // var form_status_hospital = $('.form_status_hospital:checked').val();

        // if (form_status != undefined) {
        //     $('#error_system_status').text('');
        // }

        // if (form_status_hospital != undefined) {
        //     $('#error_system_hospital_status').text('');
        // }


        setTimeout(function() {
            $("#error-message").hide();
        }, 3000); // Hide after 3 seconds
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
