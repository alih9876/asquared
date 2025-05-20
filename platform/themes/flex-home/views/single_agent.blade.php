<style type="text/css">
    .tab-content p {
    color: #000;
    text-align: justify;
    font-weight: 500;
    font-size: 18px;
    line-height: 1.5;
}
</style>
<header class="head-main2 hight-auto">

    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}
    <?php
$svg_green_filled = '<span class="icon_svg "> <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M19.7001 9.59998L12.2001 17.3C11.6001 18 10.5001 18 9.80013 17.4C9.80013 17.4 9.80013 17.4 9.70013 17.3L2.20013 9.59998C0.200131 7.49998 0.200131 3.99998 2.30013 1.79998C4.30013 -0.300018 7.70013 -0.400018 9.90013 1.59998C9.90013 1.59998 10.3001 1.99998 11.0001 2.69998C11.7001 1.89998 12.1001 1.59998 12.1001 1.49998C14.3001 -0.500018 17.6001 -0.400018 19.7001 1.69998C21.8001 3.89998 21.8001 7.39998 19.7001 9.59998Z" fill="#73bf45"/>
</svg></span>';
$svg_green = '<span class="icon_svg ">
<svg class="button__icon--style6" viewBox="0 0 22 18"
xmlns="http://www.w3.org/2000/svg">
<path
d="M18.6001 8.69998C20.2001 6.99998 20.2001 4.39998 18.6001 2.69998C17.1001 1.19998 14.6001 1.09998 13.1001 2.49998C13.1001 2.49998 12.5001 3.09998 11.5001 4.09998L11.0001 4.69998L10.5001 4.19998C10.0001 3.59998 9.40013 3.09998 8.90013 2.59998C7.30013 1.09998 4.90013 1.19998 3.40013 2.79998C1.80013 4.49998 1.80013 7.09998 3.40013 8.79998L10.9001 16.5C11.0001 16.6 11.1001 16.6 11.2001 16.5L18.6001 8.69998ZM12.1001 1.49998C14.3001 -0.500018 17.6001 -0.400018 19.7001 1.69998C21.8001 3.89998 21.8001 7.39998 19.7001 9.59998L12.2001 17.3C11.6001 18 10.5001 18 9.80013 17.4C9.80013 17.4 9.80013 17.4 9.70013 17.3L2.20013 9.59998C0.200131 7.49998 0.200131 3.99998 2.30013 1.79998C4.30013 -0.300018 7.70013 -0.400018 9.90013 1.59998C9.90013 1.59998 10.3001 1.99998 11.0001 2.69998C11.7001 1.89998 12.1001 1.59998 12.1001 1.49998Z" />
</svg>
</span>';
?>
    <!--cover section-->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css">
    <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/intlTelInput.min.js"></script>
    <div class="w-100  position-relative pb-md-0 mb-md-0">
        <div class="inner-bg2 pb-md-5 mb-md-5">
            <img src="{{ Theme::asset()->url('images/td-cover.png') }}" class="img-fluid back" class="back" alt="">

            <div class="td-main">

                <div class="iner-box">

                    <div class="row">
                        <div class="col-md-8">

                            <div class="col-md-12 bg-transparent  mt-2 pl-0 pr-0">
                                <div class="img-thumbnail rounded bg-white">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-4 pt-md-1">
                                            @if($agent->profile_image)
                                           
                                            <img src="{{ get_object_image($agent->profile_image) }}"  class="img-fluid img-thumbnail" alt="">
                                            @else
                                            <img src="{{ Theme::asset()->url('images/tm-profile.png') }}"
                                                class="img-fluid img-thumbnail" alt="">
                                            @endif
                                        </div>
                                        <div class="col-8 col-md-6 col-lg-5 pl-md-0  text-left">
                                            <h4>{{$agent->name}}</h4>
                                            <span class="position">{{$agent->title}}</span>
                                            <ul class="address-lists1 address-list-detail">
                                                <li class="phone">
                                                    <span class="icon_svg ">
                                                        <svg viewBox="0 0 20 20" class="button__icon--style6"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M19.8679 15.8389C19.8679 16.1074 19.8679 16.3758 19.7359 16.9128C19.6038 17.3154 19.6038 17.7181 19.4718 17.8523C19.3397 18.3893 18.6794 18.7919 17.755 19.3289C16.8305 19.8658 16.0381 20 15.1137 20C14.8496 20 14.5855 20 14.3213 20C14.0572 20 13.7931 19.8658 13.529 19.8658C13.2649 19.7315 13.0007 19.7315 12.8687 19.5973C12.7366 19.5973 12.4725 19.4631 12.0763 19.3289C11.6801 19.1946 11.416 19.0604 11.416 19.0604C10.4916 18.7919 9.69919 18.3893 8.90682 17.8523C7.71827 17.047 6.52971 16.1074 5.2091 14.7651C3.88848 13.4228 2.96405 12.2148 2.17168 11.0067C1.7755 10.3356 1.37931 9.39597 0.983125 8.45638C0.983125 8.32215 0.851064 8.18792 0.719002 7.78524C0.586941 7.51678 0.58694 7.24832 0.454879 7.11409C0.454879 6.97987 0.322817 6.71141 0.190756 6.44295C0.190756 6.1745 0.190756 5.90604 0.0586941 5.63758C-0.0733676 5.36913 0.0586941 5.10067 0.0586941 4.83221C0.0586941 3.89262 0.322817 3.08725 0.719002 2.14765C1.24725 1.20805 1.77549 0.671141 2.30374 0.402685C2.56786 0.268456 2.83199 0.134228 3.22817 0.134228C3.62436 0.134228 4.02054 0 4.28467 0C4.41673 0 4.54879 0 4.54879 0C4.68085 0 4.94497 0.402685 5.34116 1.07383C5.47322 1.20805 5.60528 1.47651 5.73734 1.87919C5.86941 2.28188 6.00147 2.55034 6.13353 2.81879C6.26559 3.08725 6.52971 3.3557 6.66178 3.62416C6.66178 3.62416 6.79384 3.75839 6.9259 4.02685C7.05796 4.16107 7.19002 4.42953 7.19002 4.56376C7.19002 4.56376 7.32208 4.69799 7.32208 4.83221C7.32208 4.96644 7.19002 5.2349 6.9259 5.50336C6.52971 5.90604 6.26559 6.1745 6.00147 6.30872C5.73734 6.57718 5.34116 6.84564 5.07704 7.11409C4.81291 7.38255 4.68085 7.65101 4.68085 7.78524C4.68085 7.91946 4.68085 7.91946 4.81291 8.05369C4.81291 8.18792 4.94497 8.32215 4.94497 8.32215C4.94497 8.32215 5.07704 8.45638 5.07704 8.72483C5.2091 8.85906 5.2091 8.99329 5.2091 8.99329C5.86941 10.3356 6.79384 11.4094 7.71827 12.349C8.6427 13.2886 9.69919 14.094 11.0198 14.8993C11.0198 14.8993 11.1519 14.8993 11.2839 15.0336C11.416 15.1678 11.5481 15.1678 11.6801 15.1678C11.6801 15.1678 11.8122 15.302 11.9442 15.302C12.0763 15.302 12.2084 15.4362 12.2084 15.4362C12.3404 15.4362 12.6045 15.302 12.8687 15.0336C13.1328 14.7651 13.3969 14.4966 13.661 14.094C13.9252 13.8255 14.1893 13.4228 14.4534 13.1544C14.7175 12.8859 14.9817 12.7517 15.1137 12.7517C15.2458 12.7517 15.3778 12.7517 15.5099 12.8859C15.642 12.8859 15.774 13.0201 16.0382 13.1544C16.1702 13.2886 16.3023 13.4228 16.4343 13.4228C16.6985 13.557 16.9626 13.6913 17.2267 13.8255C17.4908 13.9597 17.755 14.094 18.1511 14.3624C18.4153 14.4966 18.6794 14.6309 18.9435 14.7651C19.6038 15.0336 20 15.302 20 15.5705C19.8679 15.7047 19.8679 15.7047 19.8679 15.8389Z" />
                                                        </svg>
                                                    </span>
                                                    <a href="tel:{{$agent->phone}}">{{$agent->phone}}</a>
                                                </li>
                                                <li class="message"> <a
                                                        href="mailto:{{$agent->email}}">{{$agent->email}}</a></li>
                                            </ul>
                                            <div class="detail-social-icons">
                                                @if($agent->facebook)
                                                <a href="{{$agent->facebook}}">
                                                    <img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"
                                                        class="rounded-circle img-thumbnail" alt="">
                                                </a>
                                                @endif
                                                @if($agent->facebook)
                                                <a href="{{$agent->instagram}}">
                                                    <img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"
                                                        class="rounded-circle img-thumbnail" alt="">
                                                </a>
                                                @endif
                                                @if($agent->facebook)
                                                <a href="{{$agent->linkedin}}">
                                                    <img src="{{ Theme::asset()->url('images/tm-in.png') }}"
                                                        class="rounded-circle img-thumbnail" alt="">
                                                </a>
                                                @endif
                                                @if($agent->facebook)
                                                <a href="{{$agent->twitter}}">
                                                    <img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"
                                                        class="rounded-circle img-thumbnail" alt="">
                                                </a>
                                                @endif
                                            </div>
                                        </div>

                                        @if($properties->total() > 0)
                                        <div class=" col-4 col-md-2  col-lg-3 pt-5 td-sideimg listing-summary"
                                            align="center">
                                            <img src="{{ Theme::asset()->url('images/td-house.png') }}" class="mt-1"
                                                alt="">
                                            <span class="list-num">{{$properties->total()}}</span>
                                            <br><span class="list-text">Listings</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-12 mt-2  rounded pr-0 pl-0 detail-page-tabs">
                                <ul class="mem-link nav nav-tabs responsive mb-3 " id="myTab" role="tablist">
                                    <li class="bg-white toggle">
                                        <a class="active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                                            aria-controls="home" aria-selected="true">Home</a>
                                    </li>
                                
                                    <li class="bg-white toggle">
                                        <a id="contact-tab" data-toggle="tab" href="#contact" role="tab"
                                            aria-controls="contact" aria-selected="false">Contact</a>
                                    </li>
                                    <li class="bg-white toggle">
                                        <a id="my-listing-tab" data-toggle="tab" href="#my-listing" role="tab"
                                            aria-controls="my-listing" aria-selected="false">My listing</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel"
                                        aria-labelledby="home-tab">
                                        <h3>About Me</h3>
                                        <p class="para1">
                                            {{ strip_tags($agent->about_me) }}
                                        </p>

                                    </div>
                               
                                    <div class="tab-pane fade" id="contact" role="tabpanel"
                                        aria-labelledby="contact-tab">
                                        <h3>Contact Me</h3>
                                        <form action="{{ route('public.send.contact') }}" method="post">
                                            @csrf<div class="row">

                                                <div class="col-md-6">
                                                    <input type="text" class="cont-input border" name="name"
                                                        placeholder="Your Name*">
                                                    <input type="email" class="cont-input border" name="email"
                                                        placeholder="Email Address*">
                                                    <!-- <input type="text" class="cont-input border" name="phone-number" id="phone" placeholder="Phone Number*"> -->
                                                    <input autocomplete="0" type="text" class="cont-input border"
                                                        placeholder="Phone Number*" name="phone" id="phone" required="">
                                                    <div id="error-msg"></div>
                                                    <div id="valid-msg"></div>
                                                </div>
                                                <div class="col-md-6">
                                                    <textarea placeholder="Message" name="content"
                                                        class="cont-input border" id="" cols="30" rows="8"></textarea>
                                                    <div class="alert alert-success text-success text-left"
                                                        style="display: none;">
                                                        <span></span>
                                                    </div>
                                                    <div class="alert alert-danger text-danger text-left"
                                                        style="display: none;">
                                                        <span></span>
                                                    </div>
                                                    <a href="#" class="green-btn float-right"><button type="submit"
                                                            id="csubmit"
                                                            style="background: none;border: none;color: white">Submit</button></a>
                                                </div>

                                            </div>
                                        </form>

                                    </div>
                                    @if($properties->total() > 0)
                                    <div class="tab-pane fade" id="my-listing" role="tabpanel"
                                        aria-labelledby="my-listing-tab">

                                        @foreach($properties as $property)
                                        <!-- Property Card -->
                                        <div class="prop_card-list">
                                            <a class="prop_card-list-item" style="cursor:pointer">
                                                <div class="prop_card-image"
                                                    onclick="javascript:openurl('{{$property->url}}')">
                                                    <div class="prop__image">
                                                        <img src="{{ get_object_image($property->image) }}"
                                                            id="{{$property->id}}_images" style="height: 100%">
                                                    </div>
                                                    <div class="prop__btn-360">
                                                        <span class="icon_svg">
                                                            <svg width="34" height="34" viewBox="0 0 34 34" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M9.69527 17.9958C11.3488 17.9958 12.6902 17.2653 12.6902 15.3196V15.0938C12.6902 14.1376 12.1789 13.6129 11.4816 13.354C12.0726 13.0817 12.3914 12.2782 12.3914 11.4149C12.3914 9.82114 11.2558 9.27661 9.75503 9.27661C7.723 9.27661 7.05894 10.4719 7.05894 11.395C7.05894 11.9661 7.16519 12.1387 8.01519 12.1387C8.69917 12.1387 8.87847 11.8665 8.87847 11.4614C8.87847 11.0032 9.1773 10.8571 9.75503 10.8571C10.2398 10.8571 10.6316 11.0231 10.6316 11.7071C10.6316 12.6633 10.1601 12.7231 9.70855 12.7231C9.30347 12.7231 9.1773 13.0751 9.1773 13.4337C9.1773 13.7856 9.31011 14.1442 9.70855 14.1442C10.3593 14.1442 10.8441 14.2969 10.8441 15.0872V15.313C10.8441 16.0833 10.5586 16.3755 9.75503 16.3755C9.22378 16.3755 8.69917 16.2426 8.69917 15.6915C8.69917 15.2399 8.50659 15.0739 7.7562 15.0739C7.10542 15.0739 6.87964 15.2133 6.87964 15.7512C6.87964 16.754 7.66323 17.9958 9.69527 17.9958Z"
                                                                    fill="white" />
                                                                <path
                                                                    d="M17.02 10.8836C17.5778 10.8836 18.0493 11.1227 18.0493 11.5676C18.0493 12.1122 18.5009 12.245 19.0056 12.245C19.5966 12.245 19.8688 12.0657 19.8688 11.5012C19.8688 10.5184 19.0786 9.27661 17.0798 9.27661C15.3731 9.27661 14.0649 10.0336 14.0649 12.0657V15.2C14.0649 17.2321 15.3399 17.9891 16.9735 17.9891C18.6071 17.9891 19.8688 17.2321 19.8688 15.2V15.0938C19.8688 13.2012 18.7333 12.6102 17.3852 12.6102C16.8208 12.6102 16.2829 12.7164 15.9044 13.1282V12.0657C15.9044 11.2489 16.3161 10.8836 17.02 10.8836ZM16.9602 14.0313C17.6376 14.0313 18.0227 14.3633 18.0227 15.2266V15.3328C18.0227 16.1496 17.6309 16.5016 16.9669 16.5016C16.3028 16.5016 15.9044 16.1496 15.9044 15.3328V15.1203C15.9044 14.3368 16.3161 14.0313 16.9602 14.0313Z"
                                                                    fill="white" />
                                                                <path
                                                                    d="M24.1986 17.9958C25.8322 17.9958 27.1072 17.2388 27.1072 15.2067V12.0724C27.1072 10.0404 25.8322 9.28333 24.1986 9.28333C22.565 9.28333 21.3032 10.0404 21.3032 12.0724V15.2067C21.2966 17.2388 22.565 17.9958 24.1986 17.9958ZM23.1427 12.0657C23.1427 11.2489 23.5345 10.8837 24.1986 10.8837C24.8626 10.8837 25.2611 11.2489 25.2611 12.0657V15.2001C25.2611 16.0169 24.856 16.3821 24.1986 16.3821C23.5411 16.3821 23.1427 16.0169 23.1427 15.2001V12.0657Z"
                                                                    fill="white" />
                                                                <path
                                                                    d="M30.1286 12.7829C29.7036 12.4907 29.1193 12.597 28.8271 13.022C28.5349 13.447 28.6411 14.0313 29.0661 14.3235C29.9825 14.9544 31.065 15.9571 31.065 17.1923C31.065 18.3079 30.1353 19.4634 28.4486 20.4528C26.6025 21.5286 23.9595 22.3255 21.0111 22.704C20.4997 22.7704 20.1345 23.2353 20.2009 23.7466C20.2607 24.2181 20.6658 24.5634 21.124 24.5634C21.1638 24.5634 21.2036 24.5634 21.2435 24.5567C24.4841 24.145 27.2997 23.2817 29.3849 22.0665C31.7025 20.7118 32.931 19.0317 32.931 17.1923C32.9376 15.572 31.9681 14.0513 30.1286 12.7829Z"
                                                                    fill="white" />
                                                                <path
                                                                    d="M15.1672 20.7317C14.802 20.3665 14.2109 20.3665 13.8457 20.7317C13.4805 21.097 13.4805 21.688 13.8457 22.0532L14.6559 22.8634C11.6676 22.6509 8.925 22.0333 6.7668 21.0638C4.32305 19.9747 2.92852 18.5602 2.92852 17.1856C2.92852 16.0899 3.83164 14.9411 5.47852 13.9716C5.92344 13.7059 6.06953 13.1348 5.80391 12.6899C5.53828 12.245 4.96719 12.0989 4.52227 12.3645C1.6668 14.0645 1.0625 15.9239 1.0625 17.1923C1.0625 19.3704 2.82227 21.3559 6.00977 22.777C8.43359 23.8595 11.5016 24.5434 14.8152 24.7493L13.8523 25.7122C13.4871 26.0774 13.4871 26.6684 13.8523 27.0337C14.0316 27.213 14.2707 27.3059 14.5098 27.3059C14.7488 27.3059 14.9879 27.213 15.1672 27.0337L17.6574 24.5434C18.0227 24.1782 18.0227 23.5872 17.6574 23.222L15.1672 20.7317Z"
                                                                    fill="white" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="prop_card-content">
                                                    <div class="prop_card-header"
                                                        onclick="javascript:openurl('{{$property->url}}')">
                                                        <div class="prop_card-price">
                                                            <p class="price name-head greem-text price-prop">

                                                                {{ format_price($property->price, $property->currency) }}
                                                            </p>
                                                        </div>
                                                        <h2 class="prop_card-title">
                                                            @if(strlen($property->name) > 25 )
                                                            {{substr($property->name,0,25).'...'}}
                                                            @else
                                                            {{$property->name}}
                                                            @endif

                                                        </h2>
                                                        <p class="prop_card-location ">
                                                            <span class="icon_svg d-none d-sm-block">
                                                                <svg class="button__icon--style4" viewBox="0 0 20 20"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M12.9165 7.08335C12.9165 6.25002 12.6665 5.58335 12.0832 5.00002C11.4998 4.41669 10.8332 4.16669 9.99984 4.16669C9.1665 4.16669 8.49984 4.41669 7.9165 5.00002C7.33317 5.58335 7.08317 6.25002 7.08317 7.08335C7.08317 7.91669 7.33317 8.58335 7.9165 9.16669C8.49984 9.75002 9.1665 10 9.99984 10C10.8332 10 11.4998 9.75002 12.0832 9.16669C12.6665 8.58335 12.9165 7.91669 12.9165 7.08335ZM15.8332 7.08335C15.8332 7.91669 15.6665 8.58335 15.4165 9.16669L11.2498 18C11.1665 18.25 10.9165 18.4167 10.6665 18.5834C10.4165 18.75 10.1665 18.8334 9.9165 18.8334C9.6665 18.8334 9.4165 18.75 9.1665 18.5834C8.9165 18.4167 8.74984 18.25 8.6665 18L4.49984 9.16669C4.24984 8.58335 4.1665 7.91669 4.1665 7.08335C4.1665 5.50002 4.74984 4.08335 5.9165 2.91669C7.08317 1.75002 8.4165 1.16669 10.0832 1.16669C11.7498 1.16669 13.0832 1.75002 14.2498 2.91669C15.4165 4.08335 15.8332 5.41669 15.8332 7.08335Z" />
                                                                </svg>
                                                            </span>
                                                            <span class="prop_card-location-text">
                                                                @if(strlen($property->location) > 22 )
                                                                {{substr($property->location,0,22).'...'}}
                                                                @else
                                                                {{$property->location}}
                                                                @endif</span>
                                                        </p>
                                                    </div>
                                                    <div class="prop-card-info">
                                                        <div class="prop_card-info-content">
                                                            <ul class="prop_card-amenities">
                                                                <li>
                                                                    {{$property->category->name}}
                                                                </li>
                                                                <li>
                                                                    {{$property->number_bedroom}} Beds <span
                                                                        class="icon_svg">
                                                                        <svg class="button__icon--style5"
                                                                            viewBox="0 0 22 18"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M21.2858 11.9143C21.2858 10.7143 21.0286 9.68573 20.5144 8.9143V7.7143C20.5144 5.74287 19.7429 3.94287 18.2858 2.57145C16.9144 1.20002 15.0286 0.428589 13.0572 0.428589H8.94293C6.9715 0.428589 5.08578 1.20002 3.62864 2.57145C2.25721 3.94287 1.40007 5.82859 1.40007 7.7143V9.00002C0.971498 9.77145 0.714355 10.8 0.714355 11.9143C0.714355 11.9143 0.714355 12.1714 0.714355 12.3429V16.5429C0.714355 17.1429 1.14293 17.5714 1.65721 17.5714H2.51436C3.02864 17.5714 3.45721 17.1429 3.45721 16.6286C3.45721 15.7714 3.9715 15.1714 4.65721 15.1714H17.5144C18.2001 15.1714 18.7144 15.8572 18.7144 16.6286C18.7144 17.1429 19.1429 17.5714 19.6572 17.5714H20.5144C21.0286 17.5714 21.4572 17.1429 21.4572 16.6286V12.4286C21.2858 12.2572 21.2858 11.9143 21.2858 11.9143ZM3.62864 8.48573H18.2858C19.2286 8.48573 20.0858 9.77145 20.2572 11.4H1.74293C1.91436 9.77145 2.68578 8.48573 3.62864 8.48573ZM17.7715 7.54287H11.5144V5.3143C11.5144 5.05716 11.6858 4.88573 11.9429 4.88573H17.4286C17.6858 4.88573 17.8572 5.05716 17.8572 5.3143V7.54287H17.7715ZM10.4858 7.54287H4.22864V5.3143C4.22864 5.05716 4.40007 4.88573 4.65721 4.88573H10.1429C10.4001 4.88573 10.5715 5.05716 10.5715 5.3143V7.54287H10.4858ZM8.94293 1.37145H13.0572C16.6572 1.37145 19.4858 4.20002 19.4858 7.7143V7.88573C19.2286 7.7143 18.9715 7.62859 18.7144 7.54287V5.3143C18.7144 4.54287 18.1144 3.94287 17.3429 3.94287H11.8572C11.5144 3.94287 11.1715 4.02859 11.0001 4.28573C10.7429 4.1143 10.4858 3.94287 10.1429 3.94287H4.65721C3.88578 3.94287 3.28578 4.62859 3.28578 5.3143V7.54287C3.02864 7.62859 2.7715 7.7143 2.51436 7.88573V7.7143C2.42864 4.28573 5.34293 1.37145 8.94293 1.37145ZM20.3429 16.6286H19.6572C19.6572 15.2572 18.6286 14.1429 17.4286 14.1429H4.5715C3.3715 14.1429 2.34293 15.2572 2.34293 16.6286H1.65721V12.4286H20.2572V16.6286H20.3429Z" />
                                                                        </svg>
                                                                    </span>
                                                                </li>

                                                                <li>
                                                                    {{$property->square}} Sqft
                                                                </li>
                                                            </ul>

                                                        </div>
                                                    </div>
                                                    <div class="prop-card-actions" style="display: inline-flex">
                                                        <button class="btn btn-default-outline btn-md callnumber"
                                                            data-id="{{$property->id}}"
                                                            data-num="{{$property->agent->phone}}">
                                                            <span class="icon_svg ">
                                                                <svg viewBox="0 0 20 20" class="button__icon--style6"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M19.8679 15.8389C19.8679 16.1074 19.8679 16.3758 19.7359 16.9128C19.6038 17.3154 19.6038 17.7181 19.4718 17.8523C19.3397 18.3893 18.6794 18.7919 17.755 19.3289C16.8305 19.8658 16.0381 20 15.1137 20C14.8496 20 14.5855 20 14.3213 20C14.0572 20 13.7931 19.8658 13.529 19.8658C13.2649 19.7315 13.0007 19.7315 12.8687 19.5973C12.7366 19.5973 12.4725 19.4631 12.0763 19.3289C11.6801 19.1946 11.416 19.0604 11.416 19.0604C10.4916 18.7919 9.69919 18.3893 8.90682 17.8523C7.71827 17.047 6.52971 16.1074 5.2091 14.7651C3.88848 13.4228 2.96405 12.2148 2.17168 11.0067C1.7755 10.3356 1.37931 9.39597 0.983125 8.45638C0.983125 8.32215 0.851064 8.18792 0.719002 7.78524C0.586941 7.51678 0.58694 7.24832 0.454879 7.11409C0.454879 6.97987 0.322817 6.71141 0.190756 6.44295C0.190756 6.1745 0.190756 5.90604 0.0586941 5.63758C-0.0733676 5.36913 0.0586941 5.10067 0.0586941 4.83221C0.0586941 3.89262 0.322817 3.08725 0.719002 2.14765C1.24725 1.20805 1.77549 0.671141 2.30374 0.402685C2.56786 0.268456 2.83199 0.134228 3.22817 0.134228C3.62436 0.134228 4.02054 0 4.28467 0C4.41673 0 4.54879 0 4.54879 0C4.68085 0 4.94497 0.402685 5.34116 1.07383C5.47322 1.20805 5.60528 1.47651 5.73734 1.87919C5.86941 2.28188 6.00147 2.55034 6.13353 2.81879C6.26559 3.08725 6.52971 3.3557 6.66178 3.62416C6.66178 3.62416 6.79384 3.75839 6.9259 4.02685C7.05796 4.16107 7.19002 4.42953 7.19002 4.56376C7.19002 4.56376 7.32208 4.69799 7.32208 4.83221C7.32208 4.96644 7.19002 5.2349 6.9259 5.50336C6.52971 5.90604 6.26559 6.1745 6.00147 6.30872C5.73734 6.57718 5.34116 6.84564 5.07704 7.11409C4.81291 7.38255 4.68085 7.65101 4.68085 7.78524C4.68085 7.91946 4.68085 7.91946 4.81291 8.05369C4.81291 8.18792 4.94497 8.32215 4.94497 8.32215C4.94497 8.32215 5.07704 8.45638 5.07704 8.72483C5.2091 8.85906 5.2091 8.99329 5.2091 8.99329C5.86941 10.3356 6.79384 11.4094 7.71827 12.349C8.6427 13.2886 9.69919 14.094 11.0198 14.8993C11.0198 14.8993 11.1519 14.8993 11.2839 15.0336C11.416 15.1678 11.5481 15.1678 11.6801 15.1678C11.6801 15.1678 11.8122 15.302 11.9442 15.302C12.0763 15.302 12.2084 15.4362 12.2084 15.4362C12.3404 15.4362 12.6045 15.302 12.8687 15.0336C13.1328 14.7651 13.3969 14.4966 13.661 14.094C13.9252 13.8255 14.1893 13.4228 14.4534 13.1544C14.7175 12.8859 14.9817 12.7517 15.1137 12.7517C15.2458 12.7517 15.3778 12.7517 15.5099 12.8859C15.642 12.8859 15.774 13.0201 16.0382 13.1544C16.1702 13.2886 16.3023 13.4228 16.4343 13.4228C16.6985 13.557 16.9626 13.6913 17.2267 13.8255C17.4908 13.9597 17.755 14.094 18.1511 14.3624C18.4153 14.4966 18.6794 14.6309 18.9435 14.7651C19.6038 15.0336 20 15.302 20 15.5705C19.8679 15.7047 19.8679 15.7047 19.8679 15.8389Z" />
                                                                </svg>
                                                            </span>
                                                            <span id="{{$property->id}}_call">Call</span>
                                                        </button>

                                                        <button class="btn btn-default-outline btn-md emailbtn"
                                                            data-email="{{$property->agent->email}}">

                                                            <span class="icon_svg ">
                                                                <svg class="button__icon--style6" viewBox="0 0 20 14"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M19.434 13.2727C19.0566 13.7273 18.3962 14 17.7358 14H2.16981C1.50943 14 0.943396 13.7273 0.471698 13.2727L6.88679 7.09091L8.67925 8.81818C9.33962 9.45455 10.4717 9.45455 11.2264 8.81818L13.0189 7.09091L19.434 13.2727ZM20 12L13.9623 6.18182L19.5283 0.818181C19.8113 1.18182 20 1.63636 20 2.18182V11.8182C20 11.9091 20 11.9091 20 12ZM0 12C0 11.9091 0 11.9091 0 11.8182V2.18182C0 1.72727 0.188679 1.18182 0.471698 0.818181L6.03774 6.18182C5.9434 6.18182 0 12 0 12ZM18.3962 0.090909L10.283 7.90909C10.0943 8.09091 9.81132 8.09091 9.62264 7.90909L1.60377 0.090909C1.79245 -8.80523e-08 1.98113 0 2.26415 0H17.8302C18.0189 0 18.2075 0.090909 18.3962 0.090909Z" />
                                                                </svg>
                                                            </span>Email
                                                        </button>
                                                        <button class="btn btn-default-outline btn-md img1  mark-fav"
                                                            data-id="{{$property->id}}">
                                                            <span id="svButton{{$property->id}}">
                                                                <?php
                                                          if($property->favourite) :
                                                              echo $svg_green_filled;
                                                          else :
                                                              echo $svg_green;
                                                          endif;
                                                          ?>
                                                            </span>
                                                            <span
                                                                id="savetext{{$property->id}}">@if($property->favourite)
                                                                Saved @else Save @endif</span></button>




                                                    </div>
                                                </div>
                                                <div class="prop-card-logo">
                                                    <div class="prop_card-broker-image">

                                                        <img src="http://127.0.0.1:8000/themes/flex-home/images/logo-blue.svg"
                                                            width="80">
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <!-- End Property Card -->
                                        @endforeach

                                        <div class="col-12 mt-4">

                                            <nav aria-label="Page navigation example "
                                                class="custom-pagination text-center d-n-xs">
                                                {!! $properties->withQueryString()->links() !!}
                                            </nav>
                                            <nav aria-label="Page navigation example" class="visible-xs">
                                                {!! $properties->withQueryString()->links() !!}
                                            </nav>


                                        </div>

                                    </div>
                                    @endif
                                </div>





                            </div>

                        </div>
                        <div class="col-md-4 mt-2  d-n-xs">
                            <div class="row">
                                <div class="col-md-12 rounded bg-white pb-3 ft-youtube">
                                    <img src="{{ Theme::asset()->url('images//td-youtube.png') }}"
                                        class="img-fluid d-block mt-3" alt="">
                                    <iframe class="img-fluid rounded mt-3 po-st" src="{{$agent->featured_video1}}"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                                    <iframe class="img-fluid rounded mt-3 po-st" src="{{$agent->featured_video2}}"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                                    <!-- <button class="btn btn-light btn-block mt-3">Watch More</button> -->
                                </div>

                                <div class="col-md-12 rounded bg-white mt-2 pb-3">
                                    <img src="{{ Theme::asset()->url('images/td-instagram.png') }}"
                                        class="img-fluid d-block mt-3" alt="">
                                    <div class="row">
                                        <div class="col-md-6 pr-md-1">
                                            <img src="{{ Theme::asset()->url('images/td-post1.png') }}"
                                                class="img-fluid rounded mt-2" alt="">
                                        </div>
                                        <div class="col-md-6 pl-md-1">
                                            <img src="{{ Theme::asset()->url('images/td-post2.png') }}"
                                                class="img-fluid rounded mt-2" alt="">
                                        </div>
                                        <div class="col-md-6 pr-md-1">
                                            <img src="{{ Theme::asset()->url('images/td-post3.png') }}"
                                                class="img-fluid rounded mt-2" alt="">
                                        </div>
                                        <div class="col-md-6 pl-md-1">
                                            <img src="{{ Theme::asset()->url('images/td-post4.png') }}"
                                                class="img-fluid rounded mt-2" alt="">
                                        </div>
                                    </div>

                                    <button class="btn btn-light btn-block mt-3">Fallow us on instagram</button>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>


                <div style="display: none" id="svg_green">
                    <?php echo $svg_green; ?>
                </div>

                <div style="display: none" id="svg_green_filled">
                    <?php echo $svg_green_filled; ?>
                </div>

                <!--cover section end-->

                <!-- Main Menu -->
                {!! Theme::partial('menu') !!}
</header>

<script type="text/javascript">
function openurl(params) {
    window.location.href = params;
}

function markAsFavourite(id) {
    var idsave = "#savetext" + id;
    var svButton = "#svButton" + id;
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },

        type: 'POST',
        url: "{{route('mark-fav')}}",
        data: {
            id: id
        },
        success: function(data) {
            console.log(data);
            if (data.state == '0') {
                $(idsave).html("Save");
                $(svButton).html($("#svg_green").html());
            } else if (data.state == '1') {
                $(idsave).html("Saved");
                $(svButton).html($("#svg_green_filled").html());
            }
        }
    });
}


function removeAsFavourite(id) {
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },

        type: 'POST',

        url: "{{route('remove-fav')}}",

        data: {
            id: id
        },

        success: function(data) {

            alert(data.message);

        }
    });





}
jQuery(document).ready(function() {
    var input = document.querySelector("#phone"),
        errorMsg = document.querySelector("#error-msg"),
        validMsg = document.querySelector("#valid-msg");

    // here, the index maps to the error code returned from getValidationError - see readme
    var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

    // initialise plugin
    var iti = window.intlTelInput(input, {
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/utils.js",
        initialCountry: "ae",
        /*allowDropdown: false,*/
        customPlaceholder: null,
        formatOnDisplay: true,
        /*hiddenInput:"phone",*/
        separateDialCode: true,


    });

    var reset = function() {
        input.classList.remove("error");
        errorMsg.innerHTML = "";
        errorMsg.classList.add("hide");
        validMsg.classList.add("hide");
    };

    // on blur: validate
    input.addEventListener('blur', function() {
        reset();
        if (input.value.trim()) {
            if (iti.isValidNumber()) {
                validMsg.classList.remove("hide");
            } else {
                input.classList.add("error");
                var errorCode = iti.getValidationError();
                errorMsg.innerHTML = errorMap[errorCode];
                errorMsg.classList.remove("hide");
            }
        }
    });

    // on keyup / change flag: reset
    input.addEventListener('change', reset);
    input.addEventListener('keyup', reset);


    jQuery("#csubmit").on('click', function() {
        if (iti.isValidNumber())
            return true;
        else
            return false;
    });


    jQuery(".iti").css("width", '100%');
});
</script>
<style type="text/css">
.iti {
    width: 100% !important;
}
</style>