@extends('core/base::layouts.admin.master')
@section('content')
    <div style="background-image:url({{url('/images/New.png')}})">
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

            <?php  $user = auth()->user()->role_id;
            $user_name = auth()->user()->first_name;
            ?>

                <!-- Start container-fluid -->
                <center>
                    <h3>Hi {{$user_name}}, following are the offers on your properties</h3>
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
                                        <strong>Offer: </strong> - <text>{{  $pro->offer }} AED</text>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Payment Plan: </strong> - <text>{{  ucfirst($pro->payment) }} </text>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Made by:</strong> - <text>{{  $pro->username }}</text>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Your Offer:</strong> - <text>{{  $pro->agent_offer }} AED</text>
                                    </div>
                                    <div class="col-md-4">
                                        @if( $pro->agent_status == 1 && $user == 5)
                                            <strong>Status: </strong> - <text>Agent Accept Offer</text>

                                        @elseif( $pro->agent_status == 2 && $user == 5)
                                            <strong>Status: </strong> - <text>Agent Reject Offer</text>
                                        @elseif($user == 5)
                                            <td> Pending</td>
                                        @endif
                                        @if( $pro->agent_status == 1 && $user != 5)
                                            <strong>Status: </strong> - <text>You have accepted Offer</text>
                                        @elseif( $pro->agent_status == 2 && $user != 5)
                                            <strong>Status: </strong> - <text>You have rejected Offer</text>
                                        @elseif($user == 5)
                                            <td> Pending</td>
                                        @endif
                                    </div>
                                </div>
                                <br>
                                <a class="btn btn-primary btn-sm"
                                   data-toggle="modal" data-id="{{$pro->id}}"
                                   onclick="fetchPropDetail({{$pro->id}});" data-target="#exampleModal"
                                   type="button" style="color:white">Send Offer</a>
                                <a href="{{route('admin/acceptOffer',['pro'=> $pro->id])}}" class="btn btn-sm btn-danger">Accept</a>
                                <a href="{{route('admin/rejectOffer',['pro'=> $pro->id])}}" class="btn btn-sm btn-danger">Reject</a>

                            </div>
                        </div>
                    </center>


                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog snd-offer" role="document">
                        <div class="modal-content">


                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <div class="modal-body">
                                <center>
                                    <h5>
                                        Send Offer To Mr. {{ ucfirst($pro->username) }}
                                    </h5>
                                </center>
                                <br>

                                <div class="form-group">
                                    {{--<label for="agent_offer" class="col-form-label">Send Offer AED</label>--}}
                                    <input type="number" class="form-control" id="agent_offer" name="agent_offer" required>
                                    <input type="hidden" id = "prop_id" value="">

                                </div>


                            </div>
                            <div class="modal-footer">
                                <button type="submit" id="submitButton" class="btn btn-primary">Send</button>
                            </div>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>
        </div>
    </div>
@stop

@section('jsOutside')

    <script>
        function fetchPropDetail(obj) {
            var prop_id = obj
            $('#prop_id').val(obj);
            console.log('prop_id',prop_id);
        }


        $('#submitButton').on("click",function() {
            var agent_offer = $('#agent_offer').val();
            var prop_id_modal = $('#prop_id').val();
            $.ajax({
                headers: {'XSRF-TOKEN': $('meta[name="_token"]').attr('content')},

                type:'GET',
                url:"{{route('admin/agentoffers')}}",
                data:{
                    agent_offer:agent_offer,
                    prop_id_modal:prop_id_modal,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success:function(data) {
                    location.reload();
                    $("#exampleModal").modal('hide');
                    //hide


                }
            });
        });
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

    </script>


    <script>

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
