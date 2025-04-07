<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>{{ page_title()->getTitle() }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Responsive bootstrap 4 admin template" name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <script src="https://code.jquery.com/jquery-2.2.4.min.js" integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>


        <!-- App favicon -->
        <link rel="shortcut icon" href="{{asset('themes/new_theme/assets/images/favicon.ico')}}">
        <!-- App css -->
        <link href="{{asset('themes/new_theme/assets/libs/switchery/switchery.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('themes/new_theme/assets/css/app.min.css')}}" rel="stylesheet" type="text/css" id="app-stylesheet" />
        <link href="{{asset('themes/new_theme/assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="bootstrap-stylesheet" />
        <link href="{{asset('themes/new_theme/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="http://code.jquery.com/ui/1.8.24/themes/blitzer/jquery-ui.css" rel="stylesheet" type="text/css" />
        <link href="{{asset('themes/new_theme/assets/libs/datatables/dataTables.bootstrap4.css')}}" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" type="{{asset('themes/new_theme/assets/quality_score/css/modl.css')}}" href="css/modl.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    
    <script src="{{asset('themes/new_theme/assets/js/zepto.min.js')}}"></script>
    <script src="{{asset('themes/new_theme/assets/js/zepto.dragswap.js')}}"></script>
    

    <link href="{{asset('themes/flex-home/libraries/owl-carousel/owl.carousel.min.css')}}" rel="stylesheet" type="text/css" />

<link href="{{asset('themes/flex-home/libraries/owl-carousel/owl.theme.default.css')}}" rel="stylesheet" type="text/css" />
<script src="{{asset('themes/flex-home/libraries/owl-carousel/owl.carousel.min.js')}}"></script>

    






    <style type="text/css">

        .text-green{
            color: green;
        }

        .tab-pane{
            /*min-width: 1160px;*/
            height: auto;
        }

        .text-blue{
            color: #458bc4;
        }

        .div-media-bg{
            background-image: url('{{asset('themes/new_theme/assets/images/property.jpg')}}');height: 120px;width: 250px;background-size: 100%;background-repeat: no-repeat;
        }

        .price_input{
            width: 93px;
            border: 0px;
            border-bottom: 1px solid #9a9a9a;
            background-color: transparent;
        }

        .image-media{
            height: 115px;
                width: 145px;
                margin-left: -10px;
                display: none;
        }


        .selected_media{
            width: 145px;
            border: 4px solid black;
        }

        .amenesti_li{
    background-color: #3db9dc;
    padding: 5px 10px 5px 10px;
    display: inline-block;
    color: white;
        }


.main-canvas {
    /*outline: 1px solid #dddddd;;*/
    width: 500px;
    height: 300px;
    /*margin: 50px auto 0;*/
    position: relative;
}

.box{
    width: 150px;
    height: 150px;
    position: absolute;
    top: 100px;
    font-size: 24px;
    color: #ffffff;
    line-height: 100px;
    text-align: center;
    cursor: move;
}

.box1 { left: 0px; top: 0;  background-color: grey; }
.box2 { left: 154px; top: 0; background-color: grey; }
.box3 { left: 308px; top: 0; background-color: grey; }
.box4 { left: 462px; top: 0px; background-color: grey; }
.box5 { left: 616px; top: 0px; background-color: grey; }


.box6 { left: 0px; top: 154px; background-color: grey; }
.box7 { left: 154px; top: 154px; background-color: grey; }
.box8 { left: 308px; top: 154px; background-color: grey; }
.box9 { left: 462px; top: 154px; background-color: grey; }
.box10 { left: 616px; top: 154px; background-color: grey; }


.box11 { left: 0px; top: 308px; background-color: grey; }
.box12 { left: 154px; top: 308px; background-color: grey; }
.box13 { left: 308px; top: 308px; background-color: grey; }
.box14 { left: 462px; top: 308px; background-color: grey; }
.box15 { left: 616px; top: 308px; background-color: grey; }


.success-label{
    background-color: green;color: white;padding: 2px 5px 0px 5px;border-radius: 5px;margin-top: 6px;
}

.danger-label{
    background-color: red;color: white;padding: 2px 5px 0px 5px;border-radius: 5px;margin-top: 6px;
}

.filter-input{
    width: 100%;
    height: 28px;
    padding: 0 5px;
}
.filter-input:first-child{
/*width: 25px;*/
}
.table-bordered th{
    vertical-align: inherit !important;
    text-align: center;
}
.table{
    color: #312c36;
}
.loaderdiv{
    background: #fdfdfd;
    opacity: 0.5;
}

.quality_score_div{
position: absolute;
    width: 300px !important;
    max-width: 300px;
    left: -245%;
    z-index: 11111;
    /* display: block !important; */
    background-color: white;
    display: none;
    height: 325px;
    box-shadow: 0px 0px 3px 1px;
}

.clear-amenities{
    position: absolute;
    right: 16px;
    top: 3px;
    font-size: 21px;
    cursor: pointer;
    display: none;
}
    </style>
    </head>
    <script type="text/javascript">
        var amenities_list = [];
    </script>
    <body>


        <!-- Begin page -->
        <div id="wrapper">
