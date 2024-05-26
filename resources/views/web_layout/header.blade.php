<!doctype html>

<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
    <meta name="viewport" content="initial-scale=1,maximum-scale=1,user-scalable=no" />
    <title>Sri Lanka Digital Health Atlas</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');
    </style>
    <!-- Bootstrap CSS -->
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.js" integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" crossorigin="anonymous"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <link rel="stylesheet" href="https://js.arcgis.com/4.23/esri/themes/light/main.css" />
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <script src="{{ asset('admin/plugins/select2/js/select2.full.min.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $('.select2').select2()
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })
        })
    </script>
    <script src="https://js.arcgis.com/4.23/"></script>
    <style>
        /*plain map css*/
        html,
        body,
        #viewDiv {
            padding: 0;
            margin: 0;
            height: 100vh;
            width: 100%;
        }

        /*plain map css*/

        /*left menu*/
        .bs-canvas-overlay {
            opacity: 0.2;
            z-index: 1100;
        }

        .bs-canvas-header {
            background-color: #49b0f2;
            text-align: center;
        }

        .center {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .h-center {
            display: flex;
            justify-content: center;
        }

        .h-equal {
            display: flex;
            align-items: center;
            justify-content: space-evenly;
        }


        .bs-canvas {
            font-family: 'Poppins', sans-serif;
            border-radius: 0 0.5rem 0.5rem 0;
            top: 0;
            z-index: 1110;
            overflow-x: hidden;
            overflow-y: auto;
            width: 20%;
            transition: margin 4s ease;
            -webkit-transition: margin .4s ease;
            -moz-transition: margin .4s ease;
            -ms-transition: margin .4s ease;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .bs-canvas-left {
            left: 0;
            margin-left: -20%;
        }

        .bs-canvas-right {
            right: 0;
            margin-right: -20%;
        }

        /* Only for demo */
        body {
            min-height: 100vh;
        }

        /*left menu*/

        .card-header {
            background-color: white;
        }

        .text-danger {
            text-align: left !important;
        }




        /*// Extra small devices portrait phones, less than 576px*/
        @media (max-width: 575.98px) {

            .bs-canvas {
                font-family: 'Poppins', sans-serif;
                border-radius: 0 0.5rem 0.5rem 0;
                top: 0;
                z-index: 1110;
                overflow-x: hidden;
                overflow-y: auto;
                width: 60%;
                transition: margin 4s ease;
                -webkit-transition: margin .4s ease;
                -moz-transition: margin .4s ease;
                -ms-transition: margin .4s ease;
            }

            .bs-canvas-left {
                left: 0;
                margin-left: -60%;
            }

            .bs-canvas-right {
                right: 0;
                margin-right: -60%;
            }

             .left-middle {
            position: fixed; /* Fixes the position relative to the viewport */
            margin-left: 58vw;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
             z-index: 7000;
        }


        }

        /*// Small devices landscape phones, 576px and up*/
        @media (min-width: 576px) and (max-width: 767.98px) {

            .bs-canvas {
                font-family: 'Poppins', sans-serif;
                border-radius: 0 0.5rem 0.5rem 0;
                top: 0;
                z-index: 1110;
                overflow-x: hidden;
                overflow-y: auto;
                width: 48%;
                transition: margin 4s ease;
                -webkit-transition: margin .4s ease;
                -moz-transition: margin .4s ease;
                -ms-transition: margin .4s ease;
            }

            .bs-canvas-left {
                left: 0;
                margin-left: -48%;
            }

            .bs-canvas-right {
                right: 0;
                margin-right: -48%;
            }

            .left-middle {
            position: fixed; /* Fixes the position relative to the viewport */
            margin-left: 48vw;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
             z-index: 7000;
        }

        }

        /*// Medium devices tablets, 768px and up*/
        @media (min-width: 768px) and (max-width: 991.98px) {

            .bs-canvas {
                font-family: 'Poppins', sans-serif;
                border-radius: 0 0.5rem 0.5rem 0;
                top: 0;
                z-index: 1110;
                overflow-x: hidden;
                overflow-y: auto;
                width: 38%;
                transition: margin 4s ease;
                -webkit-transition: margin .4s ease;
                -moz-transition: margin .4s ease;
                -ms-transition: margin .4s ease;
            }

            .bs-canvas-left {
                left: 0;
                margin-left: -38%;
            }

            .bs-canvas-right {
                right: 0;
                margin-right: -38%;
            }

              .left-middle {
            position: fixed; /* Fixes the position relative to the viewport */
            margin-left: 38vw;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
             z-index: 7000;
        }

        }

        /*// Large devices desktops, 992px and up*/
        @media (min-width: 992px) and (max-width: 1199.98px) {

            .bs-canvas {
                font-family: 'Poppins', sans-serif;
                border-radius: 0 0.5rem 0.5rem 0;
                top: 0;
                z-index: 1110;
                overflow-x: hidden;
                overflow-y: auto;
                width: 28%;
                transition: margin 4s ease;
                -webkit-transition: margin .4s ease;
                -moz-transition: margin .4s ease;
                -ms-transition: margin .4s ease;
            }

            .bs-canvas-left {
                left: 0;
                margin-left: -28%;
            }

            .bs-canvas-right {
                right: 0;
                margin-right: -28%;
            }

                .left-middle {
            position: fixed; /* Fixes the position relative to the viewport */
            margin-left: 28vw;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
             z-index: 7000;
        }

        }

        @media (min-width: 1200px) and (max-width: 1599.98px) {

            .bs-canvas {
                font-family: 'Poppins', sans-serif;
                border-radius: 0 0.5rem 0.5rem 0;
                top: 0;
                z-index: 1110;
                overflow-x: hidden;
                overflow-y: auto;
                width: 23%;
                transition: margin 4s ease;
                -webkit-transition: margin .4s ease;
                -moz-transition: margin .4s ease;
                -ms-transition: margin .4s ease;
            }

            .bs-canvas-left {
                left: 0;
                margin-left: -23%;
            }

            .bs-canvas-right {
                right: 0;
                margin-right: -23%;
            }

                  .left-middle {
            position: fixed; /* Fixes the position relative to the viewport */
            margin-left: 23vw;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
             z-index: 7000;
        }

        }


        /*// Extra large devices large desktops, 1200px and up*/
        @media (min-width: 1600px) {

            .bs-canvas {
                font-family: 'Poppins', sans-serif;
                border-radius: 0 0.5rem 0.5rem 0;
                top: 0;
                z-index: 1110;
                overflow-x: hidden;
                overflow-y: auto;
                width: 20%;
                transition: margin 4s ease;
                -webkit-transition: margin .4s ease;
                -moz-transition: margin .4s ease;
                -ms-transition: margin .4s ease;
            }

            .bs-canvas-left {
                left: 0;
                margin-left: -20%;
            }

            .bs-canvas-right {
                right: 0;
                margin-right: -20%;
            }

             .left-middle {
            position: fixed; /* Fixes the position relative to the viewport */
            margin-left: 23vw;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
             z-index: 7000;
        }

        }
    </style>
    <title>SLDHA</title>


</head>
