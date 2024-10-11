<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SLDHA</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.min.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/toastr/toastr.min.css') }}">

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

    <!-- Year picker -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css"
        rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>


    {{-- map for select lat long in register modal --}}

    <link rel="stylesheet" href="https://js.arcgis.com/4.25/esri/themes/light/main.css" />

    <style type="text/css">
        .kbw-signature {
            width: 40%;
            height: 200px;
        }

        #sig canvas {
            width: 100% !important;
            height: auto;
            border: rgb(194, 188, 188) solid 3px;
            border-radius: 10px;
        }

        /*Select2 ReadOnly Start*/
        select[readonly].select2-hidden-accessible+.select2-container {
            pointer-events: none;
            touch-action: none;
        }

        select[readonly].select2-hidden-accessible+.select2-container .select2-selection {
            background: #eee;
            box-shadow: none;
        }

        select[readonly].select2-hidden-accessible+.select2-container .select2-selection__arrow,
        select[readonly].select2-hidden-accessible+.select2-container .select2-selection__clear {
            display: none;
        }

        .kbw-signature {
            width: 100%;
            max-width: 100%;
            min-width: 300px;
            height: 200px;
        }

        .unclickable {

            cursor: not-allowed !important;
            /*pointer-events: none;*/
            /*opacity: 0.9;*/
            /*filter: alpha(opacity=65);*/
            -webkit-box-shadow: none;
            box-shadow: none;
            transition: unset;

        }
        .header-padding{

            margin: 1rem;
            background-color: rgb(25, 193, 235)!important;

        }
        #csv_file_upload {
            display: none;
        }

        /*    .unclickable:hover{
        cursor: not-allowed  !important;
       background-color: #FDC131;
     -webkit-box-shadow: none;
  box-shadow: none;
  transition: unset;
        text-decoration: none;
  }*/

        /*Select2 ReadOnly End*/
    </style>

</head>
<?php if(Session()->has('user_id')){ ?>
{{ \App\Http\Controllers\WebController::load_approved_institution_id() }}
<?php } ?>
