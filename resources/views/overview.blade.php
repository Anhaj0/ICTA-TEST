@include('web_layout.header')
<style type="text/css">
    body {
        font-family: Arial, sans-serif !important;
        font-style: italic;
    }
</style>

<body style="background-color: #9EDDFF;" class="h-center">

    <form id="my-select-form" action={{ route('map.overview_new') }} method="POST">
        @csrf
        <div class="form-group row" style=" margin-top: 300px">
            <select id="h_system" class="form-control select2bs4 " style="width: 600px; height: 100px;" name="h_system">
                <option selected="selected" disabled>Select health institution Name</option>
                @foreach ($health_systems as $system)
                        
                        <option value={{ $system->system_name }},{{ $id }}>{{ $system->system_name }}</option>
                @endforeach

            </select>
        </div>
    </form>
</body>

</html>

<script>
    $(document).ready(function(){
        $('#h_system').change(function(){
            var selectedValue = $(this).val();
            console.log(selectedValue);
            $('#my-select-form').submit();
        })
    })
</script>
