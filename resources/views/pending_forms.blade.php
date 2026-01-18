@include('admin_layout.header')
<div class="wrapper">
  <div class="content-wrapper">
      <div class="modal fade bd-example-modal-lg" id="myModal" tabindex="-1" role="dialog"
           aria-labelledby="exampleModalLabel">
          <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 40%;">
              <div class="modal-content">
                  <div class="row">
                      <div class="col-md-12">
                          <button id="hide-add-new-institution" type="button" class="close"
                                  aria-label="Close" style="font-size: 1.5em;">
                                            <span
                                                class="text-danger rounded d-flex justify-content-center align-items-center"
                                                aria-hidden="true"
                                                style="width: 1.0em; height: 1.0em; border: 2px solid red;">&times;</span>
                          </button>


                      </div>
                  </div>

                  <div class="modal-header align-items-center">
                      <h5 class="modal-title" id="exampleModalCenterTitle">Choose Form 2 or Form 3 which you like to continue</h5>
                  </div>
                  <div class="modal-body" style="padding-left: 30%">
{{--                      <a style="margin: 10px" href="{{ URL::to('/application_two/') }}" id="form_two_link">--}}
                          <button style="margin: 10px" href="{{ URL::to('/application_two/') }}" class="btn btn-primary" id="form_two_button">Form 2</button>
{{--                      </a>--}}
{{--                      <a style="margin: 10px" href="{{ URL::to('/application_three_one/') }}" id="form_three_link">--}}
                          <button style="margin: 10px" href="{{ URL::to('/application_three_one/') }}" class="btn btn-primary" id="form_three_button">Form 3</button>
{{--                      </a>--}}

                  </div>
                  <span id="is_form2_submit" class="text-danger text-center" hidden>You have already submitted the Form 2 for this system</span>
                  <span id="is_form3_submit" class="text-danger text-center" hidden>You have already submitted the Form 3 for this system</span>
              </div>
          </div>

      </div>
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
                <h3 class="card-title">Application 01 List</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="pending_users" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Institution</th>
                    <th>System</th>
{{--                    <th>Focus Area</th>--}}
{{--                    <th>System Category</th>--}}
{{--                    <th>System Challenges</th>--}}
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
{{--                    <td>{{ $form_one_data->focus_area }}</td>--}}
{{--                    <td>{{ $form_one_data->system_category }}</td>--}}
{{--                    <td>{{ $form_one_data->system_challenges }}</td>--}}
                    <td>{{ date('Y-m-d', strtotime($form_one_data->created_date )) }}</td>
                    <td>
                        @if($form_one_data->status == 1 )
                            <label
                                class="unclickable btn btn-block btn-success btn-sm">Approved</label>
                        @elseif($form_one_data->status == 0 )
                            <label
                                class="unclickable btn btn-block btn-warning btn-sm">Pending</label>
                        @elseif($form_one_data->status == 3 )
                            <label
                                class="unclickable btn btn-block btn-primary btn-sm">Reverted</label>
                        @else
                            <label
                                class="unclickable btn btn-block btn-danger btn-sm">Rejected</label>
                        @endif </td>
                    <td>
                       <?php  if(session('user_category') == 'MOH - Health Information Unit Users' && $form_one_data->status == 1 )   {   ?>
                        <a>
                            @if($form_one_data->moh_status == 1 )
                                <label
                                    class="btn btn-block btn-success btn-sm">Approved</label>
                            @elseif($form_one_data->moh_status == 0 )
                                <label
                                    class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                            @elseif($form_one_data->moh_status == 3 )
                                <label
                                    class="btn btn-block btn-primary btn-sm">Reverted</label>
                            @else
                                <label
                                    class="btn btn-block btn-danger btn-sm">Rejected</label>
                            @endif
                        </a>
                          <?php   }  else { ?>
                            @if($form_one_data->moh_status == 1 )
                            <label
                                class="btn btn-block btn-success btn-sm unclickable">Approved</label>
                            @elseif($form_one_data->moh_status == 0 )
                            <label
                                class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                        @elseif($form_one_data->moh_status == 3 )
                            <label
                                class="btn btn-block btn-primary btn-sm unclickable">Reverted</label>
                        @else
                            <label
                                class="btn btn-block btn-danger btn-sm unclickable">Rejected</label> @endif
                       <?php   } ?>
                    </td>
                      <td>
                          <?php if(session('user_category') != 'MOH - Health Information Unit Users')   {
                             ?>
                                @if($form_one_data->publish_status == 0)
                              <label
                                  class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                @else
                              <label
                                  class="btn btn-block btn-success btn-sm unclickable">Published</label> @endif
                              <?php
                          }else {
                              ?>
                               @if($form_one_data->publish_status == 0)
                              <label
                                  class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                          @else
                              <label
                                  class="btn btn-block btn-success btn-sm unclickable">Published</label> @endif
                              <?php
                          } ?>
                      </td>
                     <td>
                       <?php  if(session('user_category') != 'MOH - Health Information Unit Users')   {
                              if(session('user_category') == 'Data Approver'){
                             ?>
                         <a href="{{ URL::to('/approval_request_login/'.$form_one_data->id) }}">
                             <label class="btn btn-block btn-warning btn-sm">Pending</label> </a>
                             <?php

                              }else {
                             ?>
                         @switch(true)
                             {{--                           @case($formTwoCheck)--}}
                             {{--                           <label class="btn btn-block btn-success btn-sm unclickable">Completed</label>--}}
                             {{--                           @break--}}
                             @case($form_one_data->moh_status == 1 && $form_one_data->status == 1 )
{{--                                 <a href="{{ URL::to('/application_three_one/'.$form_one_data->id) }}">--}}
                                     {{--                        <a href="{{ URL::to('/application_two/') }}">--}}
                             @if(session('user_category') == 'Observer')
                                     <label class="btn btn-block btn-success btn-sm unclickable">Continue</label>
                                 @else
                                     <label id="form_one_continue" class="btn btn-block btn-success btn-sm" data-form-one-id="{{ $form_one_data->id }}">Continue</label>
                             @endif

{{--                                     <label id="form_one_continue" class="btn btn-block btn-success btn-sm" data-form-one-id="{{ $form_one_data->id }}">Continue</label>--}}
{{--                                 </a>--}}
                                 @break
                             @case($form_one_data->moh_status == 2 || $form_one_data->status == 2)
                                 {{--                         <a href="{{ URL::to('/form_one_edit_page/'.$form_one_data->id) }}">--}}
                                 {{--                         <label class="btn btn-block btn-danger btn-sm">Edit</label>  </a>--}}
                                 <label class="btn btn-block btn-danger btn-sm unclickable">Rejected</label>
                                 @break
                             @case($form_one_data->moh_status == 3 || $form_one_data->status == 3)

                                     @if(session('user_category') == 'Observer')
                                         <label class="btn btn-block btn-primary btn-sm unclickable">Edit</label>
                                     @else
                                     <a href="{{ URL::to('/form_one_edit_page/'.$form_one_data->id) }}">
                                         <label class="btn btn-block btn-primary btn-sm">Edit</label>  </a>
                                     @endif

                                 @break
                             @default
                                 <label class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                         @endswitch
                             <?php
                         }
                         }  else { ?>
                                                    {{--                         @switch(true) --}}
                                                    {{--                             @case($form_one_data->moh_status == 1 && $form_one_data->status == 1 && $form_one_data->publish_status == 1) --}}
                                                    {{--                                 <label data-status="0" data-value="{{ $form_one_data->id }}" class="btn btn-block btn-primary btn-sm publish">Unpublish</label> --}}
                                                    {{--                             @break --}}
                                                    {{--                             @case($form_one_data->moh_status == 1 && $form_one_data->status == 1 && $form_one_data->publish_status == 0) --}}
                                                    {{--                                 <label data-status="1" data-value="{{ $form_one_data->id }}" class="btn btn-block btn-success btn-sm publish">Publish</label> --}}
                                                    {{--                             @break --}}
                                                    {{--                             @case($form_one_data->moh_status == 2 || $form_one_data->status == 2) --}}
                                                    {{--                                 <label class="btn btn-block btn-danger btn-sm unclickable">Rejected</label> --}}
                                                    {{--                             @break --}}
                                                    {{--                             @case($form_one_data->moh_status == 0 || $form_one_data->status == 0) --}}
                                                    {{--                                 <label class="btn btn-block btn-warning btn-sm unclickable">Pending</label> --}}
                                                    {{--                             @break --}}
                                                    {{--                             @case($form_one_data->moh_status == 3 || $form_one_data->status == 3) --}}
                                                    {{--                                 <label class="btn btn-block btn-warning btn-sm unclickable">Pending</label> --}}
                                                    {{--                             @break --}}
                                                    {{--                             @default --}}
                                                    {{--                                 <label class="btn btn-block btn-danger btn-sm unclickable">Rejected</label> --}}

                                                    {{--                         @endswitch --}}

                                                    @if ($form_one_data->moh_status == 1 && $form_one_data->status == 1 && $form_one_data->publish_status == 1)
                                                        <label data-status="0" data-value="{{ $form_one_data->id }}"
                                                            data-insti="{{ $form_one_data->institution_id }}"
                                                            data-instn="{{ $form_one_data->institution_name }}"
                                                            data-instt="{{ $form_one_data->institution_type }}"
                                                            data-system="{{ $form_one_data->system_name }}"
                                                               data-applicantemail="{{ $form_one_data->applicant_email }}"
                                                               data-headofemail="{{ $form_one_data->email_of_head }}"
                                                            class="btn btn-block btn-primary btn-sm publish">Unpublish</label>
                                                    @elseif($form_one_data->moh_status == 1 && $form_one_data->status == 1 && $form_one_data->publish_status == 0)
                                                        <label data-status="1" data-value="{{ $form_one_data->id }}"
                                                            data-insti="{{ $form_one_data->institution_id }}"
                                                            data-instn="{{ $form_one_data->institution_name }}"
                                                            data-instt="{{ $form_one_data->institution_type }}"
                                                            data-system="{{ $form_one_data->system_name }}"
                                                               data-applicantemail="{{ $form_one_data->applicant_email }}"
                                                               data-headofemail="{{ $form_one_data->email_of_head }}"
                                                            class="btn btn-block btn-success btn-sm publish">Publish</label>
                                                    @elseif($form_one_data->moh_status == 0 && $form_one_data->status == 1)
                                                        <a
                                                            href="{{ URL::to('/approval_request_moh/' . $form_one_data->id) }}"><label
                                                                class="btn btn-block btn-warning btn-sm">Pending</label></a>
                                                    @elseif($form_one_data->moh_status == 2 || $form_one_data->status == 2)
                                                        <label
                                                            class="btn btn-block btn-danger btn-sm unclickable">Rejected</label>
                                                    @elseif($form_one_data->moh_status == 3 || $form_one_data->status == 3)
                                                        <label
                                                            class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                                    @elseif($form_one_data->moh_status == 0 || $form_one_data->status == 0)
                                                        <label
                                                            class="btn btn-block btn-warning btn-sm unclickable">Pending</label>
                                                    @else
                                                        <label
                                                            class="btn btn-block btn-danger btn-sm unclickable">Rejected</label>
                                                    @endif
                                                    <?php   } ?>
                                                </>

                                                <td>
                                                    <a href="{{ URL::to('/preview_form_one/' . $form_one_data->id) }}">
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
<script>
    $(document).ready(function() {

        $('#hide-add-new-institution').click(function() {
            $('#myModal').modal('hide');
        });

        // $('#form_one_continue').click(function() {
        $(document).on('click', '#form_one_continue', function(){
            var form_one_id = $(this).data('form-one-id');
           // alert(form_one_id);
          //  $('#form_two_button').prop('disabled', true); // Disable the button
          //  $('#form_two_link').attr('href', 'javascript:void(0)'); // Reset the URL
            $('#myModal').modal('show');

            $.ajax({
                url: '/get_form_one_data_to_check',
                type: 'GET',
                data: {formOneId: form_one_id},
                success: function (response) {
                    if (response.formOneData){

                        var system_name = response.formOneData.system_name;
                        var institution_id = response.formOneData.institution_id;

                        // Send an AJAX request to check if the institutionId exists in the Institution table
                        $.ajax({
                            url: '/check_institution_form_two',
                            type: 'GET',
                            data: {institutionId: institution_id, systemName: system_name},
                            success: function(response) {
                                if (response.exists) {
                                    $('#form_two_button').prop('disabled', false);
                                    $('#is_form2_submit').prop('hidden', true);
                                }else {
                                    $('#form_two_button').prop('disabled', true);
                                    $('#is_form2_submit').prop('hidden', false);
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                // alert('Error checking Institution ID.'+ errorThrown);
                            }
                        });

                        $.ajax({
                            url: '/check_institution_form_three',
                            type: 'GET',
                            data: {
                                institutionId: institution_id,
                                systemName: system_name
                            },
                            success: function(response) {
                                if (response.exists) {
                                    $('#form_three_button').prop('disabled', false);
                                    $('#is_form3_submit').prop('hidden', true);
                                } else {
                                    $('#form_three_button').prop('disabled', true);
                                    $('#is_form3_submit').prop('hidden', false);
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                alert('Error checking Institution ID.' + errorThrown);
                            }
                        });

                    }else {

                    }
                },
            });

            $('#form_two_button').click(function() {

                // var url = $(this).attr('href').replace('application_two', 'application_two/' + form_one_id);
                // $(this).attr('href', url);

                // Construct the new URL based on the ID
                var newUrl = '/application_two/' + form_one_id;


                // Redirect to the new URL
               window.location.href = newUrl;
            });

            $('#form_three_button').click(function() {

                var newUrl = '/application_three_one/' + form_one_id;
                window.location.href = newUrl;
            });
        });
    });
</script>

<script src="https://js.arcgis.com/4.15/"></script>
<script type="text/javascript">
    (function() {
        $(document).on("click", ".publish", function() {
            var $publish_status = $(this).data('status');
            //  alert($form_one_id);
            var $form = '1';
            var $form_id = $(this).data('value');
            var $institution_id = $(this).data('insti');
            var $institution_name = $(this).data('instn');
            // var $institution_type = $(this).data('instt');
            var $system_name = $(this).data('system');
            var $applicantemail = $(this).data('applicantemail');
            var $headofemail = $(this).data('headofemail');
            var implementedArray = [];
            var implementedObject = {
                "status": $publish_status,
                "form_type": $form,
                "form_id": $form_id,
                "institution_id": $institution_id,
                "implemented_places": $institution_name,
                // "institution_type": $institution_type,
                "system_name": $system_name
            };
            var arr2 = {
                "attributes": implementedObject
            }
            implementedArray.push(arr2);
            console.log($publish_status, $form, $form_id, $institution_name,
                $system_name);
            $.ajax({
                url: '/update_publish_status',
                method: 'POST',
                data: {
                    form_one_id: $form_id,
                    publish_status: $publish_status,
                    applicant_email: $applicantemail,
                    head_of_email: $headofemail,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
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
                        console.log(implementedArray);
                        var layer_ = new FeatureLayer({
                            url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_Edit/FeatureServer/1"
                        });
                        const edits = {
                            addFeatures: implementedArray
                        };
                        queryFormOne().then(displayResults);
                        // console.log(form_id);
                        function queryFormOne() {
                            var query = layer_.createQuery();
                            console.log("form_id = '" + $form_id +
                                "' AND system_name = '" + $system_name +
                                "' AND form_type = '1'");
                            query.where = "form_id = '" + $form_id +
                                "' AND system_name = '" + $system_name +
                                "' AND form_type = '1'";
                            //query.outSpatialReference = new SpatialReference(4326);
                            console.log(query.where);
                            return (layer_.queryFeatures(query));
                        }
                        function displayResults(results) {
                            console.log("Form_Three_Data", results);
                            var features = results.features;
                            console.log("Features - ", features);

                            if ($publish_status == 1) {
                                if (features.length) {
                                    for (var i = 0; i < features.length; i++) {
                                        features[i].attributes.status = $publish_status;
                                    }
                                    const updates = {
                                        updateFeatures: features
                                    };
                                    applyEditsToIncidents(updates);
                                    return;
                                }

                                console.log(edits);
                                applyEditsToIncidents(edits);
                                return;
                            }

                            if ($publish_status == 0 && features.length) {
                                const deletes = {
                                    deleteFeatures: features
                                };
                                applyEditsToIncidents(deletes);
                            }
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
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                }
            });
        });
    })();
</script>
</body>
</html>
