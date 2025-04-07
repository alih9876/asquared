@extends('core/base::layouts.admin.master')
@section('content')
<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->


<div class="content-page">
    <div class="content">
        @include('core/base::layouts.admin.alert')
        <div class="row bt-line ">
            <div class="col-md-12">
                <h1 class="welcome-note">Hey {{auth()->user()->first_name}}, welcome to your Springfield property platform</h1>
            </div>
        </div>
        <div class="row pt-5 pl-6">
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="db-card">
                    <a href="{{url('client/bookings')}}"></a>
                    <div class="badge badge--primary badge--larger">{{$viewings}}</div>
                    <p>Upcoming Viewings</p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="db-card">
                    <a href="{{url('client/offers')}}"></a>
                    <div class="badge badge--primary badge--larger">{{$offers}}</div>
                    <p>Offers Sent</p>

                </div>
            </div>
            <div class="col-md-2"></div>
        </div>
        <!-- Footer Start -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                                <!-- <div class="col-md-12">
                                    2017 - 2020 &copy; Simple theme by <a href="">Coderthemes</a>
                                </div> -->
                            </div>
                        </div>
                    </footer>
                    <!-- end Footer -->

                </div>
                <!-- end content -->

            </div>
            <!-- END content-page -->


            @endsection