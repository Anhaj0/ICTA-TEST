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
                                            <th>Form Three Id</th>
                                            <th>Institution Id</th>
                                            <th>Institution</th>
                                            <th>System Name</th>
                                            <th>Implemented Status</th>
                                            <th>Disconinue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($formThreeImplementedPlaces as $key => $formThreeImplementedPlace)
                                            <tr>
                                                <td>{{ $formThreeImplementedPlace->form_three_id }}</td>
                                                <td>{{ $formThreeImplementedPlace->institution_id }}</td>
                                                <td>{{ $formThreeImplementedPlace->system_name }}</td>
                                                <td>{{ $formThreeImplementedPlace->implemented_places }}</td>
                                                @if ($formThreeImplementedPlace->implemented_places == 1)
                                                <td> implemented </td>
                                                <td><button type="button" id="discontinue_row"
                                                        class="btn btn-submit btn-danger btn-sm">Discontinued</button>
                                                </td>
                                                @else
                                                <td> <b> Discontinued </b></td>
                                                <td><button type="button" id="discontinue_row"
                                                        class="btn btn-submit btn-danger btn-sm" disabled>Discontinue</button>
                                                </td>
                                                @endif
                                                <input type="hidden" name="form_three_id"
                                                    value="{{ $formThreeImplementedPlace->form_three_id }}">
                                                <input type="hidden" name="institution_id"
                                                    value="{{ $formThreeImplementedPlace->institution_id }}">
                                                <input type="hidden" name="system_name"
                                                    value="{{ $formThreeImplementedPlace->system_name }}">
                                                <input type="hidden" name="implemented_places"
                                                    value="{{ $formThreeImplementedPlace->implemented_places }}">
                                            </tr>
                                        @endforeach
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
    $("button#discontinue_row").click(function() {
        var form_three_id = $(this).closest("tr").find("input[name='form_three_id']").val();
        var institution_id = $(this).closest("tr").find("input[name='institution_id']").val();
        var system_name = $(this).closest("tr").find("input[name='system_name']").val();
        var implemented_places = $(this).closest("tr").find("input[name='implemented_places']").val();
        var status = 2;

        console.log(implemented_places);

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
                console.log(" form_three_id = '" + form_three_id +
                    "' AND institution_id = '" + institution_id + "'");
                query.where = " form_three_id = '" + form_three_id +
                    "' AND institution_id = '" + institution_id + "'";
                //query.outSpatialReference = new SpatialReference(4326);
                console.log(query.where);
                return (layer_.queryFeatures(query));
            }

            function displayResults(results) {

                console.log("form_three_Data", results);
                var features = results.features;

                console.log("Features - ", features);

                features.forEach(function(feature) {
                    feature.setAttribute("status", 1);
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
                            url: '/update-implemented-places', // Replace with the URL of the web controller method
                            type: 'POST', // Use POST method to submit data
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                form_three_id: form_three_id, // Replace with the data you want to send to the controller method
                                institution_id: institution_id,
                                status: status,
                            },
                            success: function(response) {
                                // Handle successful response here
                                console.log(response.message);

                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                // Handle error here
                                console.log(jqXHR, textStatus, errorThrown);
                            }
                        });

                        $.ajax({
                            url: "{{ route('dicontinue_form') }}", // replace with your route URL
                            type: "POST",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                form_three_id: form_three_id,
                                institution_id: institution_id,
                                system_name: system_name,
                                implemented_places: implemented_places,
                                status: status
                            },
                            success: function(response) {
                                console.log(response.message); 
                                location.reload();
                                // log success message to console
                                // $('#success-message').text(response.message); // display success message in HTML element
                            },
                            error: function(xhr, status, error) {
                                console.log(error); // log error to console
                                $('#error-message').text('An error occurred: ' + error); // display error message in HTML element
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

    });
</script>
</body>

</html>
