 <div class="form-div">
    <form action="{{ route('public.send.consult') }}" method="post" id="contact-form" class="generic-form">
        @csrf
        <label class="gfield_label" for="input_1_1">Full Name<span class="gfield_required">*</span></label>
        <input type="text" name="name" class="cont-input" placeholder="Your Name *"
        data-validation-engine="validate[required]"
        data-errormessage-value-missing="{{ __('Please enter name') }}!">
        <label class="gfield_label" for="input_1_2">Email Address<span class="gfield_required">*</span></label>
        <input type="text" name="email" class="cont-input " placeholder="{{ __('Email') }}">
        <label class="gfield_label">Phone Number<span class="gfield_required">*</span></label>
        <input type="text" name="phone" class="cont-input" placeholder="{{ __('Phone') }} *"
        data-validation-engine="validate[required]"
        data-errormessage-value-missing="{{ __('Please enter phone number') }}!">
        <input type="hidden" class="form-control" placeholder="{{ __('Subject') }} *" value="{{ $data->name }}" >
        <hr>
        <p style="line-height: 18px !important;  font-size: 14px  !important;">Please visit <a href="{{URL::to('/')}}/privacypolicy" target="_blank">privacy policy</a> to understand how Springfield handles your personal data.</p>
        <button class="btn btn-darkblue mt-2 float-right" type="submit">
        Submit</button>
        <div class="alert alert-success text-success text-left" style="display: none;">
            <input type="hidden" name="content" value="I am interested in {{ $data->name }} Ref: {{ $data->Property_Ref_No }} ">
            <span></span>
        </div>
        <div class="alert alert-danger text-danger text-left" style="display: none;">
            <span></span>
        </div>
    </form>
    </div>

<!-- 

<form action="{{ route('public.send.consult') }}" method="post" id="contact-form" class="generic-form">
    @csrf
    <input type="hidden" value="{{ $type }}" name="type">
    <input type="hidden" value="{{ $data->id }}" name="data_id">
    <div class="head">{{ __('Contact') }}</div>
    <div class="form-group">
        <input type="text" name="name" class="form-control" placeholder="{{ __('Name') }} *"
               data-validation-engine="validate[required]"
               data-errormessage-value-missing="{{ __('Please enter name') }}!">
    </div>
    <div class="form-group">
        <input type="text" name="phone" class="form-control" placeholder="{{ __('Phone') }} *"
               data-validation-engine="validate[required]"
               data-errormessage-value-missing="{{ __('Please enter phone number') }}!">
    </div>
    <div class="form-group">
        <input type="text" name="email" class="form-control " placeholder="{{ __('Email') }}">
    </div>
    <div class="form-group">
        <input type="text" class="form-control" placeholder="{{ __('Subject') }} *" value="{{ $data->name }}" readonly>
    </div>
    <div class="form-group">
        <textarea name="content" class="form-control" rows="5" placeholder="{{ __('Message') }}"></textarea>
    </div>
    @if (setting('enable_captcha') && is_plugin_active('captcha'))
        <div class="form-group">
            <label for="contact_robot" class="control-label required">{{ trans('plugins/contact::contact.confirm_not_robot') }}</label>
            {!! Captcha::display([], ['lang' => app()->getLocale()]) !!}
        </div>
    @endif
    <div class="form-group">
        <button type="submit" class="btn btn-lg btn-orange btn-block">{{ __('Send') }}</button>
    </div>
    <div class="clearfix"></div>
    <br>
    
</form> -->
<script>
    (function($) {
        "use strict";
        $(document).ready(function () {
            $('#contact-form').validationEngine();
        });
    })(jQuery);
</script>
