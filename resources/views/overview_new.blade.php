@include('web_layout.header')

<style type="text/css">
    body {
        font-family: system-ui !important;
        font-style: italic;
    }
</style>

<body style="background-color: #9EDDFF;" class="h-center">

    <div class="container-fluid h-custom pl-0 pr-0" id="main_body">
        <!-- Image and text -->
        <nav class="navbar " style="background-color: white; font-family: system-ui!important;font-style: normal;">
            @if ($formTwoData == null && $formThreeData == null && $formOneData)
                <h4 class="font-weight-bold p-1">{{ $formOneData == null ? '' : $formOneData->institution_name }}</h4>
                <h4 class="font-weight-bold p-1">Last Updated :
                    {{ $formOneData == null ? '' : date('Y-m-d', strtotime($formOneData->lastupdate)) }}</h4>
            @endif

            @if (!$formThreeData && $formTwoData)
                <h4 class="font-weight-bold p-1">
                    {{ $formTwoData->institution_name == null ? '' : $formTwoData->institution_name }}</h4>
                <h4 class="font-weight-bold p-1">Last Updated :
                    {{ $formTwoData == null ? '' : date('Y-m-d', strtotime($formTwoData->lastupdate)) }}</h4>
            @endif

            @if ($formThreeData)

                @foreach ($implemented_name as $implemented_place_name)
                    <h4 class="font-weight-bold p-1">
                        {{ $implemented_place_name == null ? '' : $implemented_place_name->implemented_places }}</h4>
                @endforeach
                <h4 class="font-weight-bold p-1">Last Updated :
                    {{ $formThreeData == null ? '' : date('Y-m-d', strtotime($formThreeData->lastupdate)) }}</h4>
            @endif
        </nav>

        <div class="container-fluid p-5 center">
            <div class="row justify-content-center" style="min-width:75%;">
                <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="card shadow-2-strong" style="border-radius: 1rem;">

                        @if ($formOneData != null && $formTwoData != null && $formThreeData != null)

                        <div class="card-header p-2 " style="border-radius: 1rem 1rem 0 0 ; background-color: rgb(25, 193, 235);">
                            <h5 class="font-weight-bold p-2">Current Form</h5>
                        </div>

                        @include('overview_three', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])

                        <div class="card-header p-2 " style="border-radius: 1rem 1rem 0 0 ; background-color: rgb(25, 193, 235);">
                            <h5 class="font-weight-bold p-2">Previous Form Two</h5>
                        </div>

                        @include('overview_two', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])

                        <div class="card-header p-2 " style="border-radius: 1rem 1rem 0 0 ; background-color: rgb(25, 193, 235);">
                            <h5 class="font-weight-bold p-2">Previous Form One</h5>
                        </div>

                        @include('overview_one', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])

                        <div class="container d-flex justify-content-end">
                            <div class="mt-2 p-4">
                                <a href="/">
                                    <button type="button" class="btn btn-primary">Home</button>
                                </a>
                                <button type="button" class="btn btn-primary" onclick="goBack()">Back</button>
                            </div>
                        </div>

                        @elseif ($formOneData ==null && $formTwoData != null && $formThreeData != null)

                        <div class="card-header p-2 " style="border-radius: 1rem 1rem 0 0 ; background-color: rgb(25, 193, 235);">
                            <h5 class="font-weight-bold p-2">Current Form</h5>
                        </div>

                        @include('overview_three', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])


                        <div class="card-header p-2 " style="border-radius: 1rem 1rem 0 0 ; background-color: rgb(25, 193, 235);">
                            <h5 class="font-weight-bold p-2">Previous Form Two</h5>
                        </div>

                        @include('overview_two', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])

                        <div class="container d-flex justify-content-end">
                            <div class="mt-2 p-4">
                                <a href="/">
                                    <button type="button" class="btn btn-primary">Home</button>
                                </a>
                                <button type="button" class="btn btn-primary" onclick="goBack()">Back</button>
                            </div>
                        </div>

                        @elseif ($formOneData !=null && $formTwoData == null && $formThreeData != null)

                        <div class="card-header p-2 " style="border-radius: 1rem 1rem 0 0 ; background-color: rgb(25, 193, 235);">
                            <h5 class="font-weight-bold p-2">Current Form</h5>
                        </div>

                        @include('overview_three', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])


                        <div class="card-header p-2 " style="border-radius: 1rem 1rem 0 0 ; background-color: rgb(25, 193, 235);">
                            <h5 class="font-weight-bold p-2">Previous Form One</h5>
                        </div>

                        @include('overview_one', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])

                        <div class="container d-flex justify-content-end">
                            <div class="mt-2 p-4">
                                <a href="/">
                                    <button type="button" class="btn btn-primary">Home</button>
                                </a>
                                <button type="button" class="btn btn-primary" onclick="goBack()">Back</button>
                            </div>
                        </div>

                        @elseif ($formOneData !=null && $formTwoData != null && $formThreeData == null)

                        <div class="card-header p-2 " style="border-radius: 1rem 1rem 0 0 ; background-color: rgb(25, 193, 235);">
                            <h5 class="font-weight-bold p-2">Current Form</h5>
                        </div>

                        @include('overview_two', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])


                        <div class="card-header p-2 " style="border-radius: 1rem 1rem 0 0 ; background-color: rgb(25, 193, 235);">
                            <h5 class="font-weight-bold p-2">Previous Form One</h5>
                        </div>

                        @include('overview_one', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])

                        <div class="container d-flex justify-content-end">
                            <div class="mt-2 p-4">
                                <a href="/">
                                    <button type="button" class="btn btn-primary">Home</button>
                                </a>
                                <button type="button" class="btn btn-primary" onclick="goBack()">Back</button>
                            </div>
                        </div>


                        @elseif ($formOneData ==null && $formTwoData == null && $formThreeData != null)

                        @include('overview_three', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])

                        <div class="container d-flex justify-content-end">
                            <div class="mt-2 p-4">
                                <a href="/">
                                    <button type="button" class="btn btn-primary">Home</button>
                                </a>
                                <button type="button" class="btn btn-primary" onclick="goBack()">Back</button>
                            </div>
                        </div>

                        @elseif ($formOneData ==null && $formTwoData != null && $formThreeData == null)

                        @include('overview_two', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])

                        <div class="container d-flex justify-content-end">
                            <div class="mt-2 p-4">
                                <a href="/">
                                    <button type="button" class="btn btn-primary">Home</button>
                                </a>
                                <button type="button" class="btn btn-primary" onclick="goBack()">Back</button>
                            </div>
                        </div>

                        @elseif ($formOneData !=null && $formTwoData == null && $formThreeData == null)

                        @include('overview_one', [
                            'allFilesOne' => $allFilesOne,
                            'allFiles2' => $allFiles2,
                            'form_two_developer' => $form_two_developer,
                            'institution' => $institution,
                            'formOneData' => $formOneData,
                            'formTwoData' => $formTwoData,
                            'formThreeData' => $formThreeData,
                            'funding_source' => $funding_source,
                            'owner_category' => $owner_category,
                            'user_category' => $user_category,
                            'allFiles' => $allFiles,
                            'implemented_name' => $implemented_name,
                            'places_implemented' => $places_implemented,
                        ])

                        <div class="container d-flex justify-content-end">
                            <div class="mt-2 p-4">
                                <a href="/">
                                    <button type="button" class="btn btn-primary">Home</button>
                                </a>
                                <button type="button" class="btn btn-primary" onclick="goBack()">Back</button>
                            </div>
                        </div>


                        @endif

                        @if (!$formThreeData && !$formTwoData && !$formOneData)
                        <div style="background-color: #9EDDFF;">
                            <h1 style="font: bold; padding: 50px; text-align:center;">No Systems Implemented yet to this Institution</h1>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>




    </div>

</body>

</html>

<script>
    function goBack() {
        window.history.back();
    }
</script>
