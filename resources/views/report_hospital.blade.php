@include('admin_layout.header')
<div class="wrapper">
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">

        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="alert alert-danger" id="errorMessage" hidden>
                    The data is currently unavailable.
                </div>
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
                                                <select class="form-control select2bs4" style="width: 100%;"
                                                    name="HIN">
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
                                                    <option {{ old('institution_type') == 'all' ? 'selected' : '' }}
                                                        value="all"> All </option>
                                                    @for ($k = 0; $k < count($h_category); $k++)
                                                        <option value="{{ $h_category[$k] }}">
                                                            {{ $h_category[$k] }}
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
                                                @if ($errors->has('system_name'))
                                                    <span
                                                        class="text-danger ">{{ $errors->first('system_name') }}</span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-6 pr-3">
                                                <label>Form Name (form number) *</label>
                                                <select id="form_name" class="form-control select2bs4"
                                                    style="width: 100%;" name="form_name" required>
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
                                                @if ($errors->has('form_name'))
                                                    <span class="text-danger ">{{ $errors->first('form_name') }}</span>
                                                @endif
                                            </div>

                                        </div>

                                        <div class="form-group col-md-6 pr-3">
                                            <label>Health Institution Type</label>
                                            <div style="display: flex; margin-top:5px;">
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input" type="radio" name="form_status"
                                                        id="flexRadioDefault1" value='all'>
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        All
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input" type="radio" name="form_status"
                                                        id="flexRadioDefault2" value='Approved'>
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        Approved
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input" type="radio" name="form_status"
                                                        id="flexRadioDefault3" value='Pending'>
                                                    <label class="form-check-label" for="flexRadioDefault3">
                                                        Pending
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input" type="radio" name="form_status"
                                                        id="flexRadioDefault4" value='Rejected'>
                                                    <label class="form-check-label" for="flexRadioDefault4">
                                                        Rejected
                                                    </label>
                                                </div>
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input" type="radio" name="form_status"
                                                        id="flexRadioDefault5" value='Reverted'>
                                                    <label class="form-check-label" for="flexRadioDefault5">
                                                        Reverted
                                                    </label>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="form-row pl-3 pr-3 mr-3" style="float: right">
                                            <button style="width: 150px; " type="button" class="btn btn-secondary"
                                                id="reset" hidden>Reset</button>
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

                                <div class="card" id="table" hidden>
                                    <div class="card-header">
                                        <h3 class="card-title">Report</h3>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                        <table id="pending_users" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Institution</th>
                                                    <th>Health Institution Type</th>
                                                    <th>Longitude</th>
                                                    <th>Latitude </th>
                                                    <th>Health Institution Location</th>
                                                    <th>Information System</th>
                                                    <th>Focus Area</th>
                                                    <th>system category </th>
                                                    <th>system challenges</th>
                                                    <th>version</th>
                                                    <th>Release year</th>
                                                    <th>#of health care workers</th>
                                                    <th>#of health care facilties</th>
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

        $("#set").click(function() {
            $("#set").attr('hidden', true);
            $("#reset").removeAttr('hidden');
        });

        $("#form").submit(function(e) {
            e.preventDefault();
            console.log('done', $("#form").serialize()),
                $.ajax({
                    type: "POST",
                    url: "report_hospital_submit",
                    data: $("#form").serialize(),
                    success: function(response) {
                        // Handle the returned data


                        if (response.data) {
                            $("#table").removeAttr('hidden');
                        }

                        console.log(response.data);

                        $.each(response.data, function(index, item) {
                            // Append a new row to the table for each item
                            $("#table-body").append(
                                "<tr><td>" + item.institution_name +
                                "</td><td>" + item.institution_type +
                                "</td><td>" + item.Longitude +
                                "</td><td>" + item.Latitude +
                                "</td><td>" + item.institution_location +
                                "</td><td>" + item.system_name +
                                "</td><td>" + item.focus_area +
                                "</td><td>" + item.system_category +
                                "</td><td>" + item.system_challenges +
                                "</td><td>" + item.version +
                                "</td><td>" + item.release_year +
                                "</td><td>" + item.no_of_workers +
                                "</td><td>" + item.no_of_facilities +
                                "</td></tr>"
                            );
                        });

                        $("#pending_users").DataTable({
                            "responsive": true,
                            "lengthChange": false,
                            "autoWidth": false,
                            "buttons": [{
                                    extend: 'excel',
                                    text: 'Download Excel',
                                    exportOptions: {
                                        columns: ':visible'
                                    }
                                },
                                {
                                    extend: 'pdf',
                                    text: 'Download PDF',
                                    exportOptions: {
                                        columns: ':visible'
                                    }
                                },
                                'colvis'
                            ],
                            columnDefs: [{
                                targets: [8, 9, 10, 11, 12],
                                visible: false
                            }]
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

                        // Handle ColVis events
                        table.on('column-visibility.dt', function(e, settings, column, state) {
                            // Update Excel download button with visible columns when column visibility changes
                            var visibleColumns = table.columns().visible().toArray();
                            table.button('.buttons-excel').options({
                                columns: visibleColumns
                            });
                            generatePDF();
                        });

                        // Convert data to Excel file and download it
                        function downloadExcel(data, filename) {
                            var workbook = XLSX.utils.book_new();
                            var worksheet = XLSX.utils.aoa_to_sheet(data);
                            XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');
                            XLSX.writeFile(workbook, filename + '.xlsx');
                        }

                        $(document).on('click', '.buttons-excel', function() {
                            var data = table.buttons.exportData({
                                columns: ':visible'
                            });
                            var visibleColumns = table.columns().visible().toArray();
                            var visibleData = data.map(function(row) {
                                return visibleColumns.map(function(colIdx) {
                                    return row[colIdx];
                                });
                            });
                            downloadExcel(visibleData, 'table');
                        });

                        $(document).on('click', '.buttons-pdf', function() {
                            function generatePDF() {
                                var visibleColumns = table.columns().visible()
                                    .toArray();
                                var doc = new jsPDF();
                                doc.autoTable({
                                    html: '#example',
                                    columns: visibleColumns.map(function(
                                        colIdx) {
                                        return table.column(colIdx)
                                            .header()
                                            .textContent.trim();
                                    })
                                });
                                doc.save('table.pdf');
                            }
                        })

                    },
                    error: function(xhr, status, error) {

                        if (response.errors) {
                            $.each(response.errors, function(field, errors) {
                                // display the error messages for each field
                                alert(response.errors);
                            });
                        }else{
                            $('#errorMessage').removeAttr('hidden');
                        }
                        var err = eval("(" + xhr.responseText + ")");
                        //  alert(err);
                        console.log(err.message);
                        
                        // setTimeout(function() {
                        //     location.reload();
                        // }, 2000);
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
