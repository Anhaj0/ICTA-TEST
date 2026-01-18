@include('admin_layout.header')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="wrapper">
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <!--   <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Pending Users</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Pending Users</li>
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Application 03 List</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="pending_users" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Institution</th>
                                            <th>System</th>
                                            {{--                    <th>Focus Area</th> --}}
                                            {{--                    <th>System Category</th> --}}
                                            {{--                    <th>System Challenges</th> --}}
                                            <th>Submitted Date</th>
                                            <th>Hospital Status</th>
                                            <th>MOH Status</th>
                                            <th>Publish Status</th>
                                            <th>Action</th>
                                            <th>View</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($form_one_data as $key => $form_one_data)
                                            <tr>
                                                <td>{{ $form_one_data->institution_name }}</td>
                                                <td>{{ $form_one_data->system_name }}</td>
                                                {{--                    <td>{{ $form_one_data->focus_area }}</td> --}}
                                                {{--                    <td>{{ $form_one_data->system_category }}</td> --}}
                                                {{--                    <td>{{ $form_one_data->system_challenges }}</td> --}}
                                                <td>{{ date('Y-m-d', strtotime($form_one_data->created_date)) }}</td>
                                                <td>
                                                    @if ($form_one_data->status == 1)
                                                        <label
                                                            class="unclickable btn btn-block btn-success btn-sm">Approved</label>
                                                    @elseif($form_one_data->status == 0)
                                                        <label
                                                            class="unclickable btn btn-block btn-warning btn-sm">Pending</label>
                                                    @elseif($form_one_data->status == 3)
                                                        <label
                                                            class="unclickable btn btn-block btn-primary btn-sm">Reverted</label>
                                                    @else
                                                        <label
                                                            class="unclickable btn btn-block btn-danger btn-sm">Rejected</label>
                                                    @endif
                                                </td>
                                                <td>
                                                    <?php  if(session('user_category') == 'MOH - Health Information Unit Users' && $form_one_data->status == 1)   { ?>
                                                    <a>
                                                        @if ($form_one_data->moh_status == 1)
                                                            <label
                                                                class="btn btn-block btn-success btn-sm">Approved</label>
                                                        @elseif($form_one_data->moh_status == 0)
                                                            <label
                                                                class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                                        @elseif($form_one_data->moh_status == 3)
                                                            <label
                                                                class="btn btn-block btn-primary btn-sm">Reverted</label>
                                                        @else
                                                            <label
                                                                class="btn btn-block btn-danger btn-sm">Rejected</label>
                                                        @endif
                                                    </a>
                                                    <?php        }  else { ?>
                                                    @if ($form_one_data->moh_status == 1)
                                                        <label
                                                            class="btn btn-block btn-success btn-sm unclickable">Approved</label>
                                                    @elseif($form_one_data->moh_status == 0)
                                                        <label
                                                            class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                                    @elseif($form_one_data->moh_status == 3)
                                                        <label
                                                            class="btn btn-block btn-primary btn-sm unclickable">Reverted</label>
                                                    @else
                                                        <label
                                                            class="btn btn-block btn-danger btn-sm unclickable">Rejected</label>
                                                    @endif
                                                    <?php   } ?>
                                                </td>
                                                <td>
                                                    <?php if(session('user_category') != 'MOH - Health Information Unit Users')   {
                              ?>
                                                    @if ($form_one_data->publish_status == 0)
                                                        <label
                                                            class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                                    @else
                                                        <label
                                                            class="btn btn-block btn-success btn-sm unclickable">Published</label>
                                                    @endif
                                                    <?php
                          }else {
                              ?>
                                                    @if ($form_one_data->publish_status == 0)
                                                        <label
                                                            class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                                    @else
                                                        <label
                                                            class="btn btn-block btn-success btn-sm unclickable">Published</label>
                                                    @endif
                                                    <?php
                          } ?>
                                                </td>
                                                <td>
                                                    <?php  if(session('user_category') != 'MOH - Health Information Unit Users')   {
                              if (session('user_category') == 'Data Approver'){
                                  ?>
                                                    <a
                                                        href="{{ URL::to('/approval_request_three_login/' . $form_one_data->id) }}">
                                                        <label class="btn btn-block btn-warning btn-sm">Pending</label>
                                                    </a>
                                                    </a>
                                                    <?php
                              }else {
                             ?>
                                                    @switch(true)
                                                        {{--                             @case($formThreeCheck) --}}
                                                        {{--                                 <label class="btn btn-block btn-success btn-sm unclickable">Completed</label> --}}
                                                        {{--                                 @break --}}
                                                        {{--                                 @break --}}
                                                        @case($form_one_data->moh_status == 1 && $form_one_data->status == 1)
{{--                                                            <a href="#">--}}
                                                        @if(session('user_category') == 'Observer')
                                                                <label class="btn btn-block btn-success btn-sm unclickable">Approved</label>
                                                            @else
                                                                <label class="btn btn-block btn-success btn-sm">Approved</label>
                                                        @endif

{{--                                                            </a>--}}
                                                        @break

                                                        @case($form_one_data->moh_status == 2 || $form_one_data->status == 2)
                                                            {{--                          <a href="{{ URL::to('/form_two_edit_page/'.$form_one_data->id) }}"> --}}
                                                            {{--                         <label class="btn btn-block btn-danger btn-sm">Edit</label> </a> --}}
                                                            <label
                                                                class="btn btn-block btn-danger btn-sm unclickable">Rejected</label>
                                                        @break

                                                        @case($form_one_data->moh_status == 3 || $form_one_data->status == 3)
                                                            @if(session('user_category') == 'Observer')
                                                                <label class="btn btn-block btn-primary btn-sm unclickable">Edit</label>
                                                            @else
                                                                <a
                                                                    href="{{ URL::to('/form_three_edit_page/' . $form_one_data->id) }}">
                                                                    <label class="btn btn-block btn-primary btn-sm">Edit</label>
                                                                </a>
                                                            @endif

                                                        @break

                                                        @default
                                                            <label
                                                                class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                                    @endswitch


                                                    <?php
                              }
                         }  else { ?>
                                                    @if ($form_one_data->moh_status == 1 && $form_one_data->status == 1 && $form_one_data->publish_status == 1)
                                                        <label data-status="0" data-value="{{ $form_one_data->id }}"
                                                            data-system="{{ $form_one_data->system_name }}"
                                                            data-instid="{{ $form_one_data->institution_id }}"
                                                            data-instname="{{ $form_one_data->institution_name }}"
                                                               data-applicantemail="{{ $form_one_data->applicant_email }}"
                                                               data-headofemail="{{ $form_one_data->email_of_head }}"
                                                            class="btn btn-block btn-primary btn-sm publish">Unpublish</label>
                                                    @elseif($form_one_data->moh_status == 1 && $form_one_data->status == 1 && $form_one_data->publish_status == 0)
                                                        <label data-status="1" data-value="{{ $form_one_data->id }}"
                                                            data-system="{{ $form_one_data->system_name }}"
                                                            data-instid="{{ $form_one_data->institution_id }}"
                                                            data-instname="{{ $form_one_data->institution_name }}"
                                                               data-applicantemail="{{ $form_one_data->applicant_email }}"
                                                               data-headofemail="{{ $form_one_data->email_of_head }}"
                                                            class="btn btn-block btn-success btn-sm publish">Publish</label>
                                                    @elseif($form_one_data->moh_status == 0 && $form_one_data->status == 1)
                                                        <a
                                                            href="{{ URL::to('/approval_request_moh_three/' . $form_one_data->id) }}"><label
                                                                class="btn btn-block btn-warning btn-sm">Pending</label></a>
                                                    @elseif($form_one_data->moh_status == 2 || $form_one_data->status == 2)
                                                        <label
                                                            class="btn btn-block btn-danger btn-sm unclickable">Rejected</label>
                                                    @elseif($form_one_data->moh_status == 0 || $form_one_data->status == 0)
                                                        <label
                                                            class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                                    @elseif($form_one_data->moh_status == 3 || $form_one_data->status == 3)
                                                        <label
                                                            class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                                    @else
                                                        <label
                                                            class="btn btn-block btn-danger btn-sm unclickable">Rejected</label>
                                                    @endif
                                                    <?php   } ?>

                                                    {{--                       <?php  if(session('user_category') != 'MOH - Health Information Unit Users') { ?> --}}
                                                    {{--                         @switch(true) --}}
                                                    {{--                         @case($form_one_data->moh_status == 1 && $form_one_data->status == 1 ) --}}
                                                    {{--                         <label class="btn btn-block btn-success btn-sm unclickable">Completed</label> --}}
                                                    {{--                          @break --}}
                                                    {{--                        @case($form_one_data->moh_status == 2 || $form_one_data->status == 2) --}}
                                                    {{--                         <a href="{{ URL::to('/form_three_edit_page/'.$form_one_data->id) }}"> --}}
                                                    {{--                         <label class="btn btn-block btn-danger btn-sm">Edit</label> </a> --}}
                                                    {{--                          @break --}}
                                                    {{--                          @default --}}
                                                    {{--                         <label class="btn btn-block btn-warning btn-sm unclickable">Pending</label> --}}
                                                    {{--                          @endswitch --}}
                                                    {{--                          <?php  }  else  {  ?> --}}
                                                    {{--                            @if ($form_one_data->moh_status == 1) <label class="btn btn-block btn-success btn-sm unclickable">Approved</label> @elseif($form_one_data->moh_status == 0 || $form_one_data->status == 0) <label class="btn btn-block btn-warning btn-sm unclickable">Pending</label> @else <label class="btn btn-block btn-danger btn-sm unclickable">Rejected</label> @endif --}}
                                                    {{--                       <?php  }  ?> --}}
                                                </td>

                                                <td>
                                                    <a
                                                        href="{{ URL::to('/preview_form_three/' . $form_one_data->id) }}">
                                                        <label class="btn btn-secondary btn-sm">Preview</label> </a>

                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <!--     <tfoot>
                  <tr>
                   <th>Name</th>
                    <th>Organization</th>
                    <th>Designation</th>
                    <th>User Category</th>
                    <th>Email</th>
                    <th>Reason</th>
                    <th>Action</th>
                  </tr>
                  </tfoot> -->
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
        $("#pending_users").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#pending_users_wrapper .col-md-6:eq(0)');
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
    $(document).ready(function() {

        // Update the Publish status
        $(document).on("click", ".publish", function() {
            var $form_three_id = $(this).data('value');
            var $publish_status = $(this).data('status');
            var $system_name = $(this).data('system');
            var $institution_id = $(this).data('instid');
            var $institution_name = $(this).data('instname');
            var $applicantemail = $(this).data('applicantemail');
            var $headofemail = $(this).data('headofemail');
            //  alert($form_three_id);

            $.ajax({
                url: '/update_publish_status_three', // Replace with the URL of the web controller method
                type: 'POST', // Use POST method to submit data
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    form_three_id: $form_three_id,
                    publish_status: $publish_status,
                    applicant_email: $applicantemail,
                    head_of_email: $headofemail,
                },
                success: function(response) {

                    if (response.publish) {
                        console.log('publish status updated successfully');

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


                            console.log($publish_status);

                            var layer_ = new FeatureLayer({
                                url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_Edit/FeatureServer/1"
                            });

                            queryFormThree().then(displayResults);

                            function queryFormThree() {
                                var query = layer_.createQuery();

                                console.log("form_id = '" + $form_three_id +
                                    "' AND system_name = '" + $system_name +
                                    "' AND form_type = '3'");

                                query.where = "(form_id = '" + $form_three_id +
                                    "' AND system_name = '" + $system_name +
                                    "' AND form_type = '3') OR (form_three_id = '" +
                                    $form_three_id + "' AND system_name = '" +
                                    $system_name + "')";

                                console.log(query.where);
                                return (layer_.queryFeatures(query));
                            }

                            function displayResults(results) {

                                console.log("form_three_Data", results);
                                var features = results.features;

                                console.log("Features - ", features);

                                // Update the publish_status value of each feature
                                for (var i = 0; i < features.length; i++) {
                                    features[i].attributes.status = $publish_status;
                                }

                                if (!features.length && $publish_status == 1) {
                                    var implementedArray = [];
                                    var implementedObject = {
                                        "status": $publish_status,
                                        "form_type": 3,
                                        "form_id": $form_three_id,
                                        "form_three_id": $form_three_id,
                                        "institution_id": $institution_id,
                                        "implemented_places": $institution_name,
                                        "system_name": $system_name
                                    };
                                    var arr2 = {
                                        "attributes": implementedObject
                                    }
                                    implementedArray.push(arr2);

                                    const edits = {
                                        addFeatures: implementedArray
                                    };

                                    applyEditsToIncidents(edits);
                                    return;
                                }

                                const edits = {
                                    updateFeatures: features
                                };

                                applyEditsToIncidents(edits);
                            }

                            function applyEditsToIncidents(params) {

                                layer_.applyEdits(params).then(function(
                                        editsResult) {
                                        console.log("Added", editsResult);

                                        location.reload();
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

                        // location.reload();
                    } else {
                        // alert('Unable to update publish status');
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                }
            });
        });
    })
</script>

{{-- <script src="https://js.arcgis.com/4.15/"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $(document).on("click", ".publish", function() {

            var $form_three_id = $(this).data('value');
            var $publish_status = $(this).data('status');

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


                console.log($publish_status);

                var layer_ = new FeatureLayer({
                    url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_Edit/FeatureServer/1"
                });

                queryFormThree().then(displayResults);

                function queryFormThree() {
                    var query = layer_.createQuery();

                    query.where = " form_three_id = '" + $form_three_id + "' ";

                    console.log(query.where);
                    return (layer_.queryFeatures(query));
                }

                function displayResults(results) {

                    console.log("form_three_Data", results);
                    var features = results.features;

                    console.log("Features - ", features);

                    // Update the publish_status value of each feature
                    for (var i = 0; i < features.length; i++) {
                        features[i].attributes.status = $publish_status;
                    }

                    const edits = {
                        updateFeatures: features
                    };

                    applyEditsToIncidents(edits);
                }

                function applyEditsToIncidents(params) {

                    layer_.applyEdits(params).then(function(editsResult) {
                            console.log("Added", editsResult);

                            location.reload();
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
    });
</script> --}}
</body>

</html>
