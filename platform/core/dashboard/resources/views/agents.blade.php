@extends('core/base::layouts.admin.master')
@section('content')
    <div style="background-image:url({{url('/images/New.png')}})">
    </div>
        <!-- Navigation Bar-->

        <!-- End Navigation Bar-->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->
        <style type="text/css">
            .loader{
                text-align: center;
                display: block;
                text-align: center;
                display: block;
                position: absolute;
                /* left: 50%; */
                width: 100%;
                height: 100%;

            }
            tr {
                /*height: 150px!important;*/
            }
            .table td, .table th{
                padding: 0.5rem;
            }
        </style>
        <div class="content-page">
            <div class="content">


            @include('core/base::layouts.admin.alert')
            <!--
                    <div id="dashboard-alerts">
                        <verify-license-component verify-url="{{ route('settings.license.verify') }}" setting-url="{{ route('settings.options') }}"></verify-license-component>
                    </div>
                    {!! apply_filters(DASHBOARD_FILTER_ADMIN_NOTIFICATIONS, null) !!}
                <div class="row">
{!! apply_filters(DASHBOARD_FILTER_TOP_BLOCKS, null) !!}
                </div>
-->

                <?php  $user = auth()->user()->role_id;
                $user_name = auth()->user()->first_name;
                ?>
                <center>
                    <h3>Hi {{$user_name}}, following are your scheduled meetings with the clients</h3>
                </center>
                <br>
                @foreach ($properties as $pro)
                    <center>
                        <div class="card shadow-lg p-3 mb-5 rounded" style="width: 80%; background-color: inherit;">
                            <div class="card-body">
                                <h5 class="card-title">{{  $pro->name }} - {{$pro->Property_Ref_No}}</h5>
                                <br>
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Meeting Date: </strong>  <text>{{  $pro->meeting_date }}</text>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Meeting Time: </strong>  <text>{{  ucfirst($pro->meeting_time) }} </text>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Meeting Duration:</strong>  <text>{{  $pro->meeting_duration }}</text>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Meeting With:</strong>  <text>{{  $pro->username }}</text>
                                    </div>
                                </div>
                                <br>
                                <button style="float: right;" class="btn btn-sm btn-info pull-right">Confirm</button>
                            </div>
                        </div>
                    </center>
                @endforeach

            <!-- Start container-fluid -->
                {{--            <div class="card-body">--}}
                {{--                <table id="example1" class="table table-bordered table-striped {{ count($properties) > 0 ? 'datatable' : '' }}">--}}
                {{--                    <thead>--}}
                {{--                    <tr>--}}
                {{--                        <th>Id</th>--}}
                {{--                        <th width="">Property name</th>--}}
                {{--                        <th width="">Meeting Date</th>--}}
                {{--                        <th width="">Meeting Time</th>--}}
                {{--                        <th width="">Meeting Duration</th>--}}
                {{--                        <th width="">Person</th>--}}
                {{--                        <th>Action</th>--}}
                {{--                    </tr>--}}
                {{--                    </thead>--}}
                {{--                    <tbody>--}}
                {{--                    @if (count($properties) > 0)--}}
                {{--                        <?php--}}
                {{--                        $r = 1;--}}
                {{--                        ?>--}}
                {{--                        @foreach ($properties as $pro)--}}
                {{--                            <tr style="text-align: center; vertical-align: middle;">--}}
                {{--                                <td>{{  $r++}}</td>--}}
                {{--                                <td>{{  $pro->name }} - {{$pro->Property_Ref_No}}</td>--}}
                {{--                                <td>{{  $pro->meeting_date }}</td>--}}
                {{--                                <td>{{  $pro->meeting_time }}</td>--}}
                {{--                                <td>{{  $pro->meeting_duration }} min</td>--}}
                {{--                                <td>{{  $pro->username }}</td>--}}
                {{--                                <td>--}}

                {{--                                    --}}{{--@if(in_array('factory_edit',$per))--}}
                {{--                                        <a href="" class="btn btn-sm btn-info">Confirm</a>--}}
                {{--                                    --}}{{--@endif--}}
                {{--                                    --}}{{--@if(in_array('factory_edit',$per))--}}
                {{--                                        --}}{{--<a href="{{ route('admin.factories.report',[$factories->id]) }}" class="btn btn-sm btn-dark">@lang('Detail')</a>--}}
                {{--                                    --}}{{--@endif--}}
                {{--                                </td>--}}

                {{--                            </tr>--}}
                {{--                        @endforeach--}}
                {{--                    @else--}}
                {{--                        <tr>--}}
                {{--                            <td colspan="3">@lang('global.app_no_entries_in_table')</td>--}}
                {{--                        </tr>--}}
                {{--                    @endif--}}
                {{--                    </tbody>--}}
                {{--                </table>--}}
                {{--            </div>--}}
            <!-- END content-page -->

                @stop

@section('jsOutside')

    <script>

        $('.filter-input').keyup(function(){

            $('.table-responsive').addClass('loaderdiv');
            $('.loader').show();
            val = $(this).val();
            type = $(this).attr('data-type');
            var url = '{{url("get-property-list-search")}}?'+type+'='+val;
            $('.filter-input').each(function(){

                dtype = $(this).attr('data-type');
                dval = $(this).val();

                if(dtype!=type){
                    var param = '&'+dtype+'='+dval;
                    url = url + param;
                }

            });

            $.ajax({
                type:'GET',
                url:url,

                data:{_token: "{{ csrf_token() }}"
                },
                success: function( msg ) {
                    $('#tbody').html(msg);
                    $('.table-responsive').removeClass('loaderdiv');
                    $('.loader').hide();
                }
            });
        });




        $('.filter-input').change(function(){

            $('.table-responsive').addClass('loaderdiv');
            $('.loader').show();
            val = $(this).val();

            type = $(this).attr('data-type');
            var url = '{{url("get-property-list-search")}}?'+type+'='+val;
            $('.filter-input').each(function(){

                dtype = $(this).attr('data-type');
                dval = $(this).val();

                if(dtype!=type){
                    var param = '&'+dtype+'='+dval;
                    url = url + param;
                }

            });

            $.ajax({
                type:'GET',
                url:url,

                data:{_token: "{{ csrf_token() }}"
                },
                success: function( msg ) {
                    $('#tbody').html(msg);
                    $('.table-responsive').removeClass('loaderdiv');
                    $('.loader').hide();
                }
            });
        });


        $(function(){

            //
            $(document).on('click', '.pagination a', function(event){
                event.preventDefault();
                // alert('hii');
                var page = $(this).attr('href').split('page=')[1];
                $('.table-responsive').addClass('loaderdiv');
                $('.loader').show();
                val = $(this).val();
                type = $(this).attr('data-type');
                var url = '{{url("get-property-list-search")}}?'+type+'='+val;
                $('.filter-input').each(function(){

                    dtype = $(this).attr('data-type');
                    dval = $(this).val();

                    if(dtype!=type){
                        var param = '&'+dtype+'='+dval;
                        url = url + param;
                    }

                });

                url+='&page='+page;
                /***
                 */

                fetch_data(url);
            });

        });

        function fetch_data(pageUrl)
        {
            $.ajax({
                url:pageUrl,
                data:{_token: "{{ csrf_token() }}"},
                type:"GET",
                success:function(data)
                {
                    $('#tbody').html(data);
                    $('.table-responsive').removeClass('loaderdiv');
                    $('.loader').hide();
                }
            });
        }

    </script>

@endsection
