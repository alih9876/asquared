@extends('core/base::layouts.admin.master')
@section('content')
<style type="text/css">
    .db-content {
    background-image: url(http://localhost:8000/images/New.png);
    margin-top: 0px;
}
</style>
    <div class="db-content">
        <!-- Navigation Bar-->

        <!-- End Navigation Bar-->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->
       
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
                    <h3>Hi {{$user_name}}, your favorite properties are here.</h3>
                </center>
                <br>
                @foreach ($properties as $pro)
                    <center>
                        <div id="card-{{$pro->id}}" class="card shadow-lg p-3 mb-5 rounded" style="width: 80%; background-color: inherit;">
                            <div align="right">
                            <a class="remove-fav" id="{{$pro->id}}" href="#" title="Remove Favorite">X</a>
                        </div>
                            <div class="card-body">
                                <h5 class="card-title">{{  $pro->name }} - {{$pro->Property_Ref_No}} - {{  format_price($pro->price) }} AED</h5>
                                <br>
                                <div class="row">
                                      
                                            @foreach ($pro->images as $ind=>$image)
                                            <?php if($ind == 3) break;?>
                                            <div class="col-md-4">
                                                @if(file_exists(public_path('storage/'.get_object_image_thumb($image,225) ) ) )
                                                <img style="width:100%; height: 100%;" src="{{ get_object_image(get_object_image_thumb($image,225)) }}" class="old-img">
                                                @else
                                                <img style="width:100%; height: 100%;" src="{{ get_object_image($image) }}" class="old-img">
                                                @endif
                                            </div>
                                            @endforeach

                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-12" align="center">

                                        <a href="{{$pro->url}}" target="_blank">View Details <i class="fas fa-external-link-alt"></i></a>
                                        
                                    </div>
                                </div>
                                <br>
                            </div>
                        </div>
                    </center>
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

        $("body").on("click",".remove-fav",function(){

            var   id=$(this).attr('id');
                                    $.ajax({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },

                                type:'POST',

                                url:"{{route('remove-fav')}}",

                                data:{id:id},

                                success:function(data) {
                                    $("#card-"+id).remove();
                               }
                            });

                            });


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
