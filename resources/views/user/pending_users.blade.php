@include('admin_layout.header')         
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
                <h3 class="card-title">User List</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="user_details" class="table table-bordered table-striped">
                  <thead>                  
                  <tr>
                    <th>Name</th>
                    <th>Organization</th>
                    <th>Designation</th>
                    <th>User Category</th>
                    <th>Email</th>
                    <th>Reason</th>
                    <th>Status</th>
                
                  </tr>
                  </thead>
                  <tbody>
                      @foreach ($user_details as $key => $user)
                  <tr>
                    <td>{{ $user->first_name .' '. $user->last_name }}</td>
                    <td>{{ $user->organisation }}</td>
                    <td>{{ $user->designation }}</td>
                    <td>{{ $user->user_category }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->registration_reason }}</td>
                    <td> 
                        <?php  if(session('user_category') == 'MOH - Health Information Unit Users')   { ?>
                          <a href="{{ URL::to('/edit_users/'.$user->id) }}">@if($user->moh_status == 1 ) <label class="btn btn-block btn-success btn-sm">Approved</label> @elseif($user->moh_status == 0 ) <label class="btn btn-block btn-warning btn-sm">Pending</label> @else <label class="btn btn-block btn-danger btn-sm">Rejected</label> @endif </a>
                             <?php } ?>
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
<script src="{{asset('admin/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<!-- DataTables  & Plugins -->
<script src="{{asset('admin/plugins/datatables/jquery.dataTables.min.js')}}" src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{asset('admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('admin/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{asset('admin/plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('admin/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset('admin/plugins/jszip/jszip.min.js')}}"></script>
<script src="{{asset('admin/plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{asset('admin/plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{asset('admin/plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('admin/plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<!-- <script src="{{asset('admin/plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script> -->

<!-- Page specific script -->
<script>
  $(function () {
    $("#user_details").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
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
</body>
</html>
