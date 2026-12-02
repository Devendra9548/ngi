<section class="cta-section {{ $ctaClass ?? '' }}">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-center">
                <h2>{{ $cms->get('contact','office_heading','Our Registered') }} <span>{{ $cms->get('contact','office_span','Offices') }}</span></h2>
                <p class="heading">{{ $cms->get('contact','office_label','Our Address') }}</p>
                <p class="address">{{ $cms->get('global','address','Plot No. 36, Portion Left, Ground Floor, Block-F14, Phase II, Model Town, Delhi – 110009') }}</p>
                <a href="{{ route('contact') }}" class="globalbtn">{{ $cms->get('contact','office_button','Need Help? Get in Touch') }} <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
