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
                                <h3 class="card-title">MoH Approved Forms</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row justify-content-center">
    <iframe src="https://drive.google.com/file/d/1E0YMDPlu5cjhi3xzW6riQdgJsD_LQ_2K/view?usp=sharing" width="100%" height="600">
            This browser does not support PDFs. Please download the PDF to view it: <a href="{{ asset('folder/file_name.pdf') }}">Download PDF</a>
    </iframe>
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
