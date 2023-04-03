@include('web_layout.header')
<style type="text/css">
    body {
        font-family: Arial, sans-serif !important;
        font-style: italic;
    }
</style>

<body style="background-color: #9EDDFF;">
    @if (empty($health_systems[0]))
        <h1 style="font: bold; padding: 50px; text-align:center;">No Systems Implemented yet to this Institution</h1>
    @else
        <nav class="navbar " style="background-color: white; font-family: Arial,sans-serif!important;font-style: normal;">
            <h4 class="font-weight-bold p-1">{{ $health_systems == null ? '' : $health_systems[0]->institution_name }}
            </h4>
        </nav>
        <form id="my-select-form" action={{ route('map.overview_new') }} method="POST">
            @csrf
            @foreach ($health_systems as $index => $item)
                @if ($index % 3 == 0)
                    <div class="row"
                        style="margin-top: 100px; margin-left: 0; margin-right: 0; justify-content: space-evenly;"
                        style="flex: space-evenly;">
                @endif

                <div class="card m-5">
                    <h5 class="card-header" style="font-weight: bold">{{ $item->system_name }}</h5>
                    <div class="card-body">
                        <h5 class="card-title">{{ $health_systems == null ? '' : $health_systems[0]->institution_name }}
                        </h5>
                        <p class="card-text">Show Overview of the software Solution.</p>
                        <button id="h_system" name="h_system" type="submit" class="btn btn-primary btn-lg"
                            value="{{ $item->system_name }},{{ $id }}">{{ $item->system_name }}</button>
                    </div>
                </div>

                @if ($index % 3 == 2 || $index == count($health_systems) - 1)
                    </div>
                @endif
            @endforeach
        </form>
    @endif

</body>

</html>
