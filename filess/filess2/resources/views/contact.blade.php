@extends('templates.front.main')
@section('customcss')
<link rel="stylesheet" href="/assets/css/front/contact.css" />
<link rel="stylesheet" href="/assets/css/front/style.css" />
<link rel="stylesheet" href="/assets/css/front/careers.css" />
<title>Contact Us </title>
<style>
.address-here:hover {
    color: #000 !important;
    cursor: default;
}


</style>
@endsection
@section('body')
@inject('cms', 'App\Services\HomeCms')
<x-mainbanner :name="$cms->get('contact','banner_title','Reach Out.')" :para="$cms->get('contact','banner_text','We are here always..')" :imgs="$cms->get('contact','banner_image','/assets/imgs/contact/12.jpeg')" />

<section class="first-section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center">{{ $cms->get('contact','support_heading','General') }} <span>{{ $cms->get('contact','support_span','Support') }}</span></h2>
            </div>
            <div class="col-12 col-md-6 left-clm">
                <img src="{{ $cms->get('contact','support_image','/assets/imgs/contact/7.webp') }}" alt="Support" width="100%">
                <div class="contact-box">
                    <div class="single-contact-box d-flex align-items-center">
                        <div class="icon-box">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Our Mail</h3>
                            <p>{{ $cms->get('global','email','info@nextgenimpact.com') }}</p>
                        </div>
                    </div>
                </div>
                <div class="contact-box">
                    <div class="single-contact-box d-flex align-items-center">
                        <div class="icon-box">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Our Contact</h3>
                            <p>{{ $cms->get('global','phone','+91 91273 65136') }}</p>
                        </div>
                    </div>
                </div>
                <div class="contact-box">
                    <div class="single-contact-box d-flex align-items-center">
                        <div class="icon-box">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Registered Office Address</h3>
                            <p>{{ $cms->get('global','address','Plot No. 36, Portion Left, Ground Floor, Block-F14, Phase II, Model Town, Delhi – 110009') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 right-clm">
              <div class="right-inner-clm">
                <p class="mb-0">{{ $cms->get('contact','card_line1','Ready To Bring The Change?') }}</p>
                <p class="mb-3">{{ $cms->get('contact','card_line2','Let\'s get to work.') }}</p>
                <img src="{{ $cms->get('contact','card_image','/assets/imgs/contact/3.webp') }}" alt="Contact" width="100%">
                <a href="#" class="globalbtn">{{ $cms->get('contact','card_button','Contact Us Now') }} <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
        </div>
    </div>
</section>

<section class="contact-us-section pt-0">
    <div class="container-fluid py-5">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center">{{ $cms->get('contact','cp_heading','Child Protection') }} <span>{{ $cms->get('contact','cp_span','Code Of Conduct') }}</span></h2>
            </div>
            <div class="col-12 col-md-6 left-clm">
              <div class="right-inner-clm">
                <p class="mb-3">{{ $cms->get('contact','cp_text','Child Protection Code Of Conduct For Children of India.') }}</p>
                <img src="{{ $cms->get('contact','cp_image','/assets/imgs/contact/5.webp') }}" alt="Child protection" width="100%">
              </div>
            </div>
            <div class="col-12 col-md-6 mt-5 mt-md-0">
                <div class="ctform">
                    <form action="" method="post" id="contactform">
                        @csrf
                        <input type="hidden" name="lat" id="lat">
                        <input type="hidden" name="lon" id="lon">
                        <div class="groups-2">
                            <label for="name">Full Name<span class="star">*</span></label>
                            <input type="text" id="name" name="name" placeholder="Full Name" required>
                        </div>
                        <div class="groups-2">
                            <label for="email">Email<span class="star">*</span></label>
                            <input type="email" id="email" name="email" placeholder="Email Address" required>
                        </div>
                        <div class="groups-2">
                            <label for="phone">Phone Number<span class="star">*</span></label>
                            <input type="text" id="phone" name="phone" placeholder="Phone Number"
                                onchange="validphone()" required>
                            <span id="error"
                                style="color: red;font-size: 12px;margin-bottom: 0px;margin-top: -10px;   display: block;position: absolute;"></span>

                        </div>
                        <div class="groups-2">
                            <label for="subject">Subject<span class="star">*</span></label>
                            <input type="subject" id="subject" name="subject" placeholder="Subject" required>
                        </div>
                        <div class="groups-2">
                            <label for="cname">Message<span class="star">*</span></label>
                            <textarea name="message" id="message" cols="30" rows="10" placeholder="Write Message"
                                required></textarea>
                        </div>
                        <button type="submit" class="globalbtn">Submit <i class="fa-solid fa-arrow-right"></i></button>
                        <img src="/assets/imgs/spinner.gif" alt="" width="22px" id="CtSpinner">
                        <p id="messagehere">Thank you for your submission.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.office-cta')

<script src="/assets/js/front/contact.js"></script>

@endsection

@section('customjs')
<script>
function validphone() {
    const phoneInput = document.getElementById('phone');
    const errorSpan = document.getElementById('error');
    const phone = phoneInput.value.trim();

    // Check if input is only digits
    const numberRegex = /^[0-9]+$/;

    // Optional: check phone number length (5 to 15 digits)
    if (!numberRegex.test(phone)) {
        errorSpan.textContent = 'Phone number must contain only digits';
        phoneInput.value = '';
        phoneInput.focus();
    } else if (phone.length < 5 || phone.length > 15) {
        errorSpan.textContent = 'Phone number must be between 5 and 15 digits';
        phoneInput.value = '';
        phoneInput.focus();
    } else {
        errorSpan.textContent = '';
    }
}
</script>
@endsection
