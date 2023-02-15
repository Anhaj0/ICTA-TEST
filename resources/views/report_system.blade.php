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
                                <h3 class="card-title">Report Generating System</h3>
                            </div>
                            <!-- /.card-header -->
                            {{-- <div class="card-body" id="card">
                              generate the system report

                              <table>
                                <thead>
                                    <tr>
                                        <th>Column 1</th>
                                        <th>Column 2</th>
                                        <th>Column 3</th>
                                        <th>Column 4</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $row)
                                        <tr>
                                            <td>{{ $row->institution_name }}</td>
                                            <td>{{ $row->system_name }}</td>
                                            <td>{{ $row->institution_type }}</td>
                                            <td>{{ $row->institution_location }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            </div> --}}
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

</body>

</html>