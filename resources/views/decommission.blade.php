@include('admin_layout.header')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="wrapper">
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @if (session('message') && session('form_three_id') && session('institution_id'))
                    <div class="alert alert-success" id="session" value="{{ session('institution_id') }}"
                        data-type="session('form_three_id')">
                        {{ session('message') }}
                    </div>
                @endif
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Implemented Places List</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="user_details" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Enlistment Form</th>
                                            <th>Institution</th>
                                            <th>System Name</th>
                                            <th>Implemented Status</th>
                                            <th>Discontinue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @for ($i = 0; $i < count($implemented_places); $i++)
                                            <tr>
                                                <td>
                                                    {{ $implemented_places[$i]['attributes']['form_type'] == '1'
                                                        ? 'Enlistment form one'
                                                        : ($implemented_places[$i]['attributes']['form_type'] == '2'
                                                            ? 'Enlistment form two'
                                                            : ($implemented_places[$i]['attributes']['form_type'] == '3'
                                                                ? 'Enlistment form three'
                                                                : null)) }}
                                                </td>

                                                <td>{{ $implemented_places[$i]['attributes']['implemented_places'] }}
                                                </td>
                                                <td>{{ $implemented_places[$i]['attributes']['form_system_name'] }}</td>
                                                @if ($implemented_places[$i]['attributes']['status'] == 1)
                                                    <td> implemented </td>
                                                    <td><button type="button" id="discontinue_row"
                                                            class="btn btn-submit btn-danger btn-sm">Discontinue</button>
                                                    </td>
                                                @elseif($implemented_places[$i]['attributes']['status'] == 2)
                                                    <td> <b> Discontinued </b></td>
                                                    <td><button type="button" id="discontinue_row"
                                                            class="btn btn-submit btn-danger btn-sm"
                                                            disabled>Discontinued</button>
                                                    </td>
                                                @else
                                                    <td> <b> hi </b></td>
                                                    <td><button type="button" id="discontinue_row"
                                                            class="btn btn-submit btn-danger btn-sm"
                                                            disabled>hi</button>
                                                    </td>
                                                @endif


                                                <input type="hidden" name="form_type"
                                                    value={{ $implemented_places[$i]['attributes']['form_type'] }}>
                                                <input type="hidden" name="form_id"
                                                    value={{ $implemented_places[$i]['attributes']['form_id'] }}>
                                                <input type="hidden" name="institution_id"
                                                    value={{ $implemented_places[$i]['attributes']['hospital_i'] }}>
                                                <input type="hidden" name="system_name"
                                                    value={{ $implemented_places[$i]['attributes']['form_system_name'] }}>
                                                <input type="hidden" name="implemented_places"
                                                    value={{ $implemented_places[$i]['attributes']['implemented_places'] }}>
                                            </tr>
                                        @endfor
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@include('admin_layout.footer')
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
<!-- <script src="{{ asset('admin/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script> -->

<!-- Page specific script -->
<script>
    $(function() {
        $("#user_details").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#user_details_wrapper .col-md-6:eq(0)');
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });
    });
</script>

<script src="https://js.arcgis.com/4.15/"></script>

<script type="text/javascript">
    $(document).on('click', '#discontinue_row', function() {

        toastr.success("Loading");

        var form_type = $(this).closest("tr").find("input[name='form_type']").val();
        var form_id = $(this).closest("tr").find("input[name='form_id']").val();
        var institution_id = $(this).closest("tr").find("input[name='institution_id']").val();
        var system_name = $(this).closest("tr").find("input[name='system_name']").val();
        var implemented_places = $(this).closest("tr").find("input[name='implemented_places']").val();
        var status = 2;

        console.log(form_type, form_id, institution_id, system_name, implemented_places);

        require([
            "esri/Map",
            "esri/views/MapView",
            "esri/layers/FeatureLayer",
            "esri/Graphic",
            "esri/widgets/Expand",
            "esri/geometry/SpatialReference",
            "esri/geometry/Point",
            "dojo/dom", "esri/config", "esri/core/urlUtils",
            "esri/layers/GraphicsLayer",
            "dojo/on"
        ], function(
            Map,
            MapView,
            FeatureLayer,
            Graphic,
            Expand,
            SpatialReference,
            Point, dom, esriConfig, urlUtils,
            GraphicsLayer, on
        ) {


            urlUtils.addProxyRule({
                urlPrefix: "gisapps.nsdi.gov.lk/server",
                proxyUrl: "https://gisapps.nsdi.gov.lk/Dotnet/proxy.ashx"
            });


            console.log('nsdi');
            // var features = [{
            //     implementedJSON
            // }];

            var layer_ = new FeatureLayer({
                url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_Edit/FeatureServer/1"
            });


            queryFormThree().then(displayResults);

            function queryFormThree() {
                var query = layer_.createQuery();
                console.log(" form_id = '" + form_id +
                    "' AND institution_id = '" + institution_id + "' AND form_type = '" +
                    form_type + "'");
                query.where = " form_id = '" + form_id +
                    "' AND institution_id = '" + institution_id + "' AND form_type = '" + form_type +
                    "'";

                //query.outSpatialReference = new SpatialReference(4326);
                console.log(query.where);
                return (layer_.queryFeatures(query));
            }

            function displayResults(results) {

                console.log("form_three_Data", results);
                var features = results.features;

                console.log("Features - ", features);

                features.forEach(function(feature) {
                    feature.setAttribute("status", 2);
                });

                const updates = {
                    updateFeatures: features
                };

                applyEditsToIncidents(updates);

            }

            function applyEditsToIncidents(params) {

                layer_.applyEdits(params).then(function(editsResult) {
                        console.log("Added", editsResult);

                        $.ajax({
                            url: "{{ route('dicontinue_form') }}",
                            type: "POST",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                form_type: form_type,
                                form_id: form_id,
                                institution_id: institution_id,
                                system_name: system_name,
                                implemented_places: implemented_places,
                                status: status
                            },
                            success: function(response) {
                                console.log(response.message);
                                toastr.remove();
                                toastr.success(response.message);
                                setTimeout(function() {
                                    // window.location.href = "/users";
                                    location.reload();
                                }, 2500);
                                
                                // log success message to console
                                // $('#success-message').text(response.message); // display success message in HTML element
                            },
                            error: function(xhr, status, error) {
                                console.log(error); // log error to console
                                $('#error-message').text('An error occurred: ' +
                                    error); // display error message in HTML element
                            }
                        });
                    })

                    .catch(function(error) {
                        console.log(
                            "==============================================="
                        );
                        console.error(
                            "[ applyEdits ] FAILURE: ",
                            error.code,
                            error.name,
                            error.message
                        );
                        console.log("error = ", error);
                    });
            }
        });
        pieChartCanvas.style.display = "flex";
        pieChartCanvas.style.justifyContent = "center";
    });
</script>
</body>

</html>
