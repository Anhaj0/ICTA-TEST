@include('admin_layout.header')
<div class="wrapper">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">

        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="alert alert-danger" id="errorMessage" hidden>
                    All Drop down fields are required. Fill out all the fields before press click generate button
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Institution-Wise Report Generation</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body" id="form">
                                {{-- <form id="form"> --}}
                                @csrf
                                <div class="card-body">
                                    <div class="form-row pl-3 pr-3">
                                        <div class="form-group col-md-6 pr-3">

                                            <?php json_encode($allInstitutions); ?>
                                            <label>Health Institution Name (The institution you chose when user
                                                registering) *</label>
                                            <select class="form-control select2bs4" style="width: 100%;" name="HIN"
                                                id="HIN">
                                                <option selected="selected" disabled>Select health institution Name
                                                </option>
                                                <option {{ old('HIN') == 'all' ? 'selected' : '' }} value="all">
                                                    All </option>

                                                @for ($i = 0; $i < count($allInstitutions); $i++)
                                                    <option
                                                        value="{{ $allInstitutions[$i]['attributes']['hospital_n'] }}">
                                                        {{ $allInstitutions[$i]['attributes']['hospital_n'] }}
                                                    </option>
                                                @endfor

                                            </select>
                                            <span class="text-danger_hin text-danger"></span>
                                        </div>

                                        <div class="form-group col-md-6 pr-3">
                                            <label>Health Institution Type *</label>
                                            <select class="form-control select2bs4" id="institution_type"
                                                style="width: 100%;" name="institution_type">
                                                <option selected="selected" disabled="disabled">Select health
                                                    Institution Type</option>
                                                <option {{ old('institution_type') == 'all' ? 'selected' : '' }}
                                                    value="all"> All </option>
                                                @for ($k = 0; $k < count($h_category); $k++)
                                                    <option value="{{ $h_category[$k] }}">
                                                        {{ $h_category[$k] }}
                                                    </option>
                                                @endfor

                                            </select>
                                            <span class="text-danger_institutionType text-danger"></span>
                                        </div>

                                    </div>

                                    <div class="form-row pl-3 pr-3">

                                        <div class="form-group col-md-6 pr-3">
                                            <label>Name of the Health Information System (Digital
                                                Health Solution) *</label>
                                            <div style="display: flex">
                                                <select class="form-control select2bs4" id="system_name"
                                                    style="width: 100%;" name="system_name" required>

                                                    <option selected="selected" disabled="disabled">Select health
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
                                            <span class="text-danger_systemName text-danger"></span>
                                        </div>

                                        <div class="form-group col-md-6 pr-3">
                                            <label>Form Name (form number) *</label>
                                            <select id="form_name" class="form-control select2bs4" style="width: 100%;"
                                                name="form_name" required>
                                                <option selected="selected" disabled>Select Form</option>
                                                <option {{ old('form_name') == 'all' ? 'selected' : '' }}
                                                    value='all'>All</option>
                                                <option {{ old('form_name') == 'form_one' ? 'selected' : '' }}
                                                    value='form_one'>Form One</option>
                                                <option {{ old('form_name') == 'form_two' ? 'selected' : '' }}
                                                    value='form_two'>Form Two</option>
                                                <option {{ old('form_name') == 'form_three' ? 'selected' : '' }}
                                                    value='form_three'>Form Three</option>
                                            </select>
                                            <span class="text-danger_formName text-danger"></span>
                                        </div>

                                    </div>
                                    <div class="form-row pl-3 pr-3">
                                        <div class="form-group col-md-6 pr-3">
                                            <label>Form Status (HOSPITAL) *</label>
                                            <div style="display: flex; margin-top:5px;">
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status_hospital" type="radio"
                                                        name="form_status_hospital" id="flexRadioDefaultHOS1"
                                                        value='all'>
                                                    <label class="form-check-label" for="flexRadioDefaultHOS1">
                                                        All
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status_hospital" type="radio"
                                                        name="form_status_hospital" id="flexRadioDefaultHOS2"
                                                        value='Approved'>
                                                    <label class="form-check-label" for="flexRadioDefaultHOS2">
                                                        Approved
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status_hospital" type="radio"
                                                        name="form_status_hospital" id="flexRadioDefaultHOS3"
                                                        value='Pending'>
                                                    <label class="form-check-label" for="flexRadioDefaultHOS3">
                                                        Pending
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status_hospital" type="radio"
                                                        name="form_status_hospital" id="flexRadioDefaultHOS4"
                                                        value='Rejected'>
                                                    <label class="form-check-label" for="flexRadioDefaultHOS4">
                                                        Rejected
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status_hospital" type="radio"
                                                        name="form_status_hospital" id="flexRadioDefaultHOS5"
                                                        value='Reverted'>
                                                    <label class="form-check-label" for="flexRadioDefaultHOS5">
                                                        Reverted
                                                    </label>
                                                </div>
                                            </div>
                                            <span class="text-danger" id="form_status_Hospital_span"></span>

                                        </div>

                                        <div class="form-group col-md-6 pr-3">
                                            <label>Form Status (MOH) *</label>
                                            <div style="display: flex; margin-top:5px;">
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status" type="radio"
                                                        name="form_status" id="flexRadioDefault1" value='all'>
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        All
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status" type="radio"
                                                        name="form_status" id="flexRadioDefault2" value='Approved'>
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        Approved
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status" type="radio"
                                                        name="form_status" id="flexRadioDefault3" value='Pending'>
                                                    <label class="form-check-label" for="flexRadioDefault3">
                                                        Pending
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status" type="radio"
                                                        name="form_status" id="flexRadioDefault4" value='Rejected'>
                                                    <label class="form-check-label" for="flexRadioDefault4">
                                                        Rejected
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input form_status" type="radio"
                                                        name="form_status" id="flexRadioDefault5" value='Reverted'>
                                                    <label class="form-check-label" for="flexRadioDefault5">
                                                        Reverted
                                                    </label>
                                                </div>
                                            </div>
                                            <span class="text-danger" id="form_status_span"></span>

                                        </div>

                                    </div>

                                    <div class="form-row pl-3 pr-3 mr-3" style="float: right">
                                        <button style="width: 150px; " type="button" class="btn btn-secondary"
                                            id="reset">Clear</button>
                                        <button style="width: 150px;" class="btn btn-success ml-2"
                                            id="set">Generate Report</button>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->
                                {{-- </form> --}}
                                <br>
                                <hr>
                                <br>

                                <div class="card" id="table" hidden>
                                    <div class="card-header" id="card_header">
                                        <h3 class="card-title">Report</h3>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                        <table id="pending_users" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Institution</th>
                                                    <th>Health Institution Type</th>
                                                    {{-- <th>Longitude</th>
                                                    <th>Latitude </th> --}}
                                                    <th>Health Institution Location</th>
                                                    <th>Information System</th>
                                                    <th>Focus Area</th>
                                                    <th>System Category </th>
                                                    <th>System Challenges</th>
                                                    <th>Version</th>
                                                    <th>Release Year</th>
                                                    <th>#of Health Care Workers</th>
                                                    <th>#of Health Care Facilities</th>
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

        $("#reset").click(function() {

            console.log('remove selected');

            // $("#system_name").prop('selectedIndex', 0);
            // $('#system_name').change();

            // $("#HIN").prop('selectedIndex', 0);
            // $('#HIN').change();

            // $("#institution_type").prop('selectedIndex', 0);
            // $('#institution_type').change();

            // $("#form_name").prop('selectedIndex', 0);
            // $('#form_name').change();

            // $('input[type="radio"]').prop('checked', false);

            location.reload();
        });


        $("#set").click(function() {

            // Perform your form field validations here
            var isValid = validateForm();

            // Function to validate the form fields
            function validateForm() {

                $('.text-danger_hin').empty();
                $('.text-danger_formName').empty();
                $('.text-danger_institutionType').empty();
                $('.text-danger_systemName').empty();
                $('#form_status_span').empty();
                $('#form_status_Hospital_span').empty();


                var isValid = true;

                var hin = $('#HIN').val();
                var institutionType = $('#institution_type').val();
                var systemName = $('#system_name').val();
                var formName = $('#form_name').val();
                var form_status = $('.form_status:checked').val();
                var form_status_hospital = $('.form_status_hospital:checked').val();

                console.log(form_status_hospital);

                $('.error-message').empty();

                // Check if fields are empty and display error messages
                if (hin === null) {
                    $('.text-danger_hin').text(
                        'Please select a health institution name.');
                    isValid = false;
                }

                if (institutionType === null) {
                    $('.text-danger_institutionType').text(
                        'Please select a health institution type.');
                    isValid = false;
                }

                if (systemName === null) {
                    $('.text-danger_systemName').text(
                        'Please select a health information system.');
                    isValid = false;
                }

                if (formName === null) {
                    $('.text-danger_formName').text('Please select a form name.');
                    isValid = false;
                }

                if (form_status_hospital === undefined) {
                    $('#form_status_Hospital_span').text('Please select a status (Hospital).');
                    isValid = false;
                }

                if (form_status === undefined) {
                    $('#form_status_span').text('Please select a status (MOH).');
                    isValid = false;
                }

                console.log(isValid);

                return isValid;

            }



            // $("#table-body").empty();
            if (isValid) {
                console.log('done', isValid),
                    $.ajax({
                        type: "POST",
                        url: "report_hospital_submit",
                        data: {
                            HIN: $('#HIN').val(),
                            institution_type: $('#institution_type').val(),
                            system_name: $('#system_name').val(),
                            form_name: $('#form_name').val(),
                            form_status: $('.form_status:checked').val(),
                            form_status_hospital: $('.form_status_hospital:checked').val(),
                            _token: $('meta[name="csrf-token"]').attr(
                                'content') // Include the CSRF token
                        },
                        success: function(response) {

                            console.log(response.data);

                            // Assuming your array of objects is named 'data'
                            var dataArray = response.data.map(function(obj) {
                                return [
                                    obj.institution_name,
                                    obj.institution_type,
                                    // obj.Longitude,
                                    // obj.Latitude,
                                    obj.institution_location,
                                    obj.system_name,
                                    obj.focus_area,
                                    obj.system_category,
                                    obj.system_challenges,
                                    obj.version,
                                    obj.release_year,
                                    obj.no_of_workers,
                                    obj.no_of_facilities
                                    // Add more properties as needed
                                ];
                            });

                            console.log(dataArray);

                            if (response.data) {
                                $("#table").removeAttr('hidden');
                                $("#pending_users").DataTable().clear().draw();
                                $("#pending_users").DataTable().rows.add(dataArray).draw();
                                // $("#table-body").empty().find("tr").remove();

                            }


                            // $.each(response.data, function(index, item) {
                            //     // Append a new row to the table for each item
                            //     $("#table-body").append(
                            //         "<tr><td>" + item.institution_name +
                            //         "</td><td>" + item.institution_type +
                            //         "</td><td>" + item.Longitude +
                            //         "</td><td>" + item.Latitude +
                            //         "</td><td>" + item.institution_location +
                            //         "</td><td>" + item.system_name +
                            //         "</td><td>" + item.focus_area +
                            //         "</td><td>" + item.system_category +
                            //         "</td><td>" + item.system_challenges +
                            //         "</td><td>" + item.version +
                            //         "</td><td>" + item.release_year +
                            //         "</td><td>" + item.no_of_workers +
                            //         "</td><td>" + item.no_of_facilities +
                            //         "</td></tr>"
                            //     );
                            // });

                            $("#pending_users").DataTable().destroy();

                            var table = $("#pending_users").DataTable({

                                "responsive": true,
                                "lengthChange": false,
                                "autoWidth": false,
                                "buttons": [{
                                        extend: 'excel',
                                        text: 'Download Excel',
                                        exportOptions: {
                                            columns: ':visible',
                                            modifier: {
                                                search: 'none'
                                            }
                                        }
                                    },
                                    {
                                        extend: 'pdf',
                                        text: 'Download PDF',
                                        title: '',
                                        filename: 'institution_wise_report_generation',
                                        customize: function(doc) {
                                            var hin = $('#HIN').val();
                                            var institutionType = $('#institution_type').val();
                                            var systemName = $('#system_name').val();
                                            var formName = $('#form_name').val();
                                            var form_status = $('.form_status:checked').val();
                                            var form_status_hospital =  $('.form_status_hospital:checked').val();
                                            var formStatusText;
                                            var formStatusHospitalText;

                                            if (form_status) {
                                                formStatusText =
                                                    'Form Status (MOH): ' + (form_status === 'all' ? 'N/A' : form_status);
                                            } else {
                                                formStatusText =
                                                    'Form Status (MOH): N/A';
                                            }

                                            if (form_status_hospital) {
                                                formStatusHospitalText =
                                                    'Form Status (Hospital): ' + (form_status_hospital === 'all' ? 'N/A' : form_status_hospital);
                                            } else {
                                                formStatusHospitalText =
                                                    'Form Status (Hospital): N/A';
                                            }

                                            // form_status === 'all' ? form_status.toUpperCase() : form_status
                                            console.log(form_status);

                                            var institutionText =
                                                'Institution: ' + (hin ==='all' ? hin.toUpperCase() : hin);
                                            var institutionTypeText =
                                                'Institution Type: ' + (institutionType === 'all' ? institutionType.toUpperCase() : institutionType);
                                            var systemNameText =
                                                'System Name: ' + (systemName === 'all' ? systemName.toUpperCase() : systemName);
                                            var formText = 'Form: ' + (
                                                formName === 'all' ? formName.toUpperCase() : formName);

                                            doc.content.unshift({
                                                text: 'Institution-Wise Report Generation',
                                                fontSize: 18,
                                                bold: true,
                                                margin: [0, 0, 0, 10],
                                                alignment: 'center'
                                            }, {
                                                columns: [{
                                                        width: '60%',
                                                        text: [{
                                                                text: institutionText +
                                                                    '\n',
                                                                bold: true,
                                                                fontSize: 12
                                                            },
                                                            {
                                                                text: institutionTypeText +'\n',
                                                                bold: true,
                                                                fontSize: 12
                                                            },
                                                            {
                                                                text: formStatusHospitalText,
                                                                bold: true,
                                                                fontSize: 12
                                                            }
                                                            
                                                        ]
                                                    },
                                                    {
                                                        width: '40%',
                                                        text: [{
                                                                text: formText +
                                                                    '\n',
                                                                bold: true,
                                                                fontSize: 12
                                                            },
                                                            {
                                                                text: systemNameText + '\n',
                                                                bold: true,
                                                                fontSize: 12
                                                            },
                                                            {
                                                                text: formStatusText,
                                                                bold: true,
                                                                fontSize: 12
                                                            }
                                                        ]
                                                    }
                                                ],
                                                columnGap: 10,
                                                margin: [0, 10]
                                            });
                                        },
                                        exportOptions: {
                                            columns: ':lt(9)',
                                            // columns: ':visible',
                                            modifier: {
                                                search: 'none'
                                            }
                                        }
                                    },
                                    'colvis'
                                ],
                                columnDefs: [{
                                    targets: [9, 10],
                                    visible: false
                                }]
                            }).buttons().container().appendTo(
                                '#pending_users_wrapper .col-md-6:eq(0)');
                            $(
                                '#example2').DataTable({
                                "paging": true,
                                "lengthChange": false,
                                "searching": false,
                                "ordering": true,
                                "info": true,
                                "autoWidth": false,
                                "responsive": true,
                            });

                            // Handle ColVis events
                            table.on('column-visibility.dt', function(e, settings,
                                column,
                                state) {
                                // Update Excel download button with visible columns when column visibility changes
                                var visibleColumns = table.columns().visible()
                                    .toArray();
                                table.button('.buttons-excel').options({
                                    columns: visibleColumns
                                });
                                generatePDF();
                            });

                            // Convert data to Excel file and download it
                            function downloadExcel(data, filename) {
                                var workbook = XLSX.utils.book_new();
                                var worksheet = XLSX.utils.aoa_to_sheet(data);
                                XLSX.utils.book_append_sheet(workbook, worksheet,
                                    'Sheet1');
                                XLSX.writeFile(workbook, filename + '.xlsx');
                            }

                            $(document).on('click', '.buttons-excel', function() {
                                var data = table.buttons.exportData({
                                    columns: ':visible'
                                });
                                var visibleColumns = table.columns().visible()
                                    .toArray();
                                var visibleData = data.map(function(row) {
                                    return visibleColumns.map(function(
                                        colIdx) {
                                        return row[colIdx];
                                    });
                                });
                                downloadExcel(visibleData, 'table');
                            });

                            // Convert data to PDF file and download it
                            $(document).on('click', '.buttons-pdf', function() {

                                function generatePDF() {
                                    // console.log('pdf generating');
                                    var visibleColumns = table.columns().visible()
                                        .toArray();
                                    var doc = new jsPDF();

                                    doc.setFontSize(18);
                                    doc.text('Report Generation Criteria', 10, 10);

                                    // Custom Content
                                    doc.setFontSize(12);
                                    doc.text('Institution Name: ' + HIN, 10, 20);
                                    doc.text('Institution Type: ' + institution_type,
                                        10, 30);
                                    doc.text('System Name: ' + system_name, 10, 40);
                                    doc.text('Form Name: ' + form_name, 10, 50);
                                    doc.text('Form Status: ' + form_status, 10, 60);
                                    doc.autoTable({
                                        html: '#example',
                                        columns: visibleColumns.map(
                                            function(
                                                colIdx) {
                                                return table.column(
                                                        colIdx)
                                                    // .header()
                                                    .textContent.trim();
                                            })
                                    });
                                    doc.save('table.pdf');
                                }
                            })

                            // return false;

                        },
                        error: function(xhr, status, error) {

                            $('#errorMessage').removeAttr('hidden');
                            setTimeout(function() {
                                location.reload();
                            }, 2500);
                        }
                    });
            }
        });



    });
</script>

<!-- Bootstrap 4 -->
{{-- <script src="{{ asset('admin/plugins/datatables/jquery.dataTables.min.js') }}"></script> --}}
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
{{-- <script src="{{ asset('admin/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script> --}}

</html>
