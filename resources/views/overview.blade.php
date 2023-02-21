@include('web_layout.header')
<style type="text/css">
    body {
        font-family: Arial, sans-serif !important;
        font-style: italic;
    }
</style>

<body style="background-color: #9EDDFF;" class="h-center">

    {{-- <div class="modal fade bd-example-modal-lg" id="myModal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add New Health System</h5>
                </div>
                <div class="modal-body">
                    <select class="form-control selectpicker" id="h_system" data-live-search="true">
                        <option value="select health system" selected disabled>select health system</option>
                        @foreach ($health_systems as $system)
                            <option value="{{ $system->system_name }}">{{ $system->system_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

    </div> --}}
    <form action={{ route('map.overview_new') }} method="POST">
        @csrf
        <div class="form-group row" style=" margin-top: 300px">
            <select id="h_system" class="form-control select2bs4 " style="width: 600px; height: 100px;" name="h_system">
                <option selected="selected" disabled>Select health institution Name</option>

                @foreach ($health_systems as $system)
                    <option value={{ $system->system_name }},{{$id}}>{{ $system->system_name }}</option>
                @endforeach

            </select>
        </div>
        <div class="form-group row">
            <button style="width: 600px;" type="submit" class="btn btn-primary">Submit Health System</button>
        </div>
    </form>
    <script>
        // $(document).ready(function() {
        //     $('#main_body').hide();
        //     $('#myModal').modal('show');
        // });


        // $('#h_system').change(function() {
        //     var selectedValue = $("#h_system").val();
        //     console.log(selectedValue);
        //     var url = "{{ route('map.overview_new') }}";

        //     window.open(url);
        //     // $.ajax({    
        //     //     url: "{{ route('map.overview_new') }}",
        //     //     type: "GET"

        //     // });
        //     console.log('url: "{{ route('map.overview_new') }}"');
        // });
    </script>
</body>

</html>
