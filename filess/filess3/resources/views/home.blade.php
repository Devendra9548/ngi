@extends('templates.front.main')
@section('customcss')
<link rel="stylesheet" href="/assets/css/front/home.css">
<link rel="stylesheet" href="/assets/css/front/first.css">
<link rel="stylesheet" href="/assets/css/front/preloader.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
@if($cms->items('hero.slides')->first())
<link rel="preload" href="{{ $cms->items('hero.slides')->first()->image }}" as="image">
@endif
@endsection

@section('body')

<div id="ngo-preloader" class="ngo-preloader-bg">
    <img src="{{ asset('assets/1.webp') }}" class="notebook-img" alt="preloader" width="100%" fetchpriority="high"
        loading="eager">
    <div class="preloader-container text-center">
        <div class="orbit-stage">
            <div class="orbit-ring ring-1">
                <span class="orbit-dot dot-green"></span>
            </div>
            <div class="orbit-ring ring-2">
                <span class="orbit-dot dot-blue"></span>
            </div>
            <div class="logo-core">
                <img src="{{ asset('assets/imgs/NGI-Logo.webp') }}" alt="NextGen Impact" class="ngo-logo">
            </div>
        </div>
        <div class="counter-display mt-4">
            <span id="load-count">0</span><span class="percent-symbol">%</span>
        </div>
        <div class="ngo-progress-bar-wrapper">
            <div id="ngo-progress-fill" class="ngo-progress-bar-fill"></div>
        </div>
        <div class="tagline-wrapper mt-3">
            <span id="typewriter-text" class="typewriter-headline"></span>
            <span class="cursor-blink">|</span>
        </div>
    </div>
</div>

<section class="first-hero-section">
    @foreach($cms->items('hero.slides') as $slide)
    <picture>
        @if($slide->image_mobile)
        <source media="(max-width: 767px)" srcset="{{ $slide->image_mobile }}">
        @endif
        <source media="(min-width: 768px)" srcset="{{ $slide->image }}">
        <img src="{{ $slide->image }}" alt="{{ $slide->title ?: 'Banner' }}" width="100%">
    </picture>
    @endforeach
</section>

<div class="torn-edge">
    <svg viewBox="0 0 1440 60" preserveAspectRatio="none" overflow="visible" xmlns="http://www.w3.org/2000/svg">
        <path fill="#dfe8e2" transform="translate(0,-7)"
            d="M0,38 L34,30 L66,40 L98,27 L132,37 L160,29 L196,41 L228,32 L262,43 L290,30 L326,38 L356,26 L392,36 L424,29 L458,42 L490,33 L524,40 L556,28 L592,37 L624,30 L660,43 L694,32 L728,39 L760,27 L796,36 L830,31 L862,42 L898,29 L930,38 L964,28 L998,41 L1030,33 L1064,40 L1096,27 L1130,37 L1162,30 L1198,43 L1230,32 L1264,39 L1296,28 L1330,36 L1362,31 L1396,42 L1440,33 L1440,64 L0,64Z" />
        <path fill="#ffffff"
            d="M0,40 L30,32 L58,41 L90,28 L118,38 L150,30 L185,42 L215,33 L250,44 L280,31 L312,39 L345,27 L378,37 L410,30 L445,43 L478,34 L510,41 L545,29 L580,38 L612,31 L648,44 L680,33 L715,40 L748,28 L785,37 L818,32 L850,43 L885,30 L918,39 L950,29 L985,42 L1018,34 L1050,41 L1085,28 L1118,38 L1150,31 L1185,44 L1218,33 L1250,40 L1285,29 L1318,37 L1350,32 L1385,43 L1415,34 L1440,38 L1440,64 L0,64Z" />
    </svg>
</div>

<section class="focus" id="focus-areas" aria-labelledby="focus-title">
    <div class="focus__inner mb-4">

        <div class="about-clm text-center">
            <div class="title ct-tooltip" data-animate="fade-left" data-delay="2">{{ $cms->get('focus','tag') }}</div>
            <h2 data-animate="fade-right">{{ $cms->get('focus','heading') }} <span>{{ $cms->get('focus','heading_span') }}</span></h2>
            <p>{{ $cms->get('focus','quote') }}</p>
        </div>

        <ul class="focus__grid container-fluid">
            @foreach($cms->items('focus.cards') as $card)
            <li class="card">
                <div class="card__ring">
                    <div class="card__circle">
                        <img src="{{ $card->image }}" alt="{{ $card->title }} illustration" width="200" height="200">
                    </div>
                </div>
                <h2 class="card__label">{{ $card->title }}</h2>
            </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="second-section scroll-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 order-2 order-md-1">
                <img src="{{ $cms->get('about','image') }}" alt="{{ $cms->get('about','heading') }}" width="100%" class="mt-3">
            </div>
            <div class="col-12 col-md-6 ps-md-4 order-1 order-md-2">
                <h2 data-animate="fade-left" data-delay="9">{{ $cms->get('about','heading') }} <span>{{ $cms->get('about','heading_span') }}</span></h2>
                <p class="mb-2" data-animate="fade-left" data-delay="11">{!! $cms->get('about','para1') !!}</p>
                <p data-animate="fade-left" data-delay="9">{!! $cms->get('about','para2') !!}</p>
                @if($cms->get('about','button_text'))
                <a href="{{ $cms->get('about','button_link','#') }}" class="globalbtn" data-animate="fade-left" data-delay="11">{{ $cms->get('about','button_text') }}</a>
                @endif
            </div>
        </div>
    </div>
</section>

@include('partials.torn-edge')

<section class="third-section scroll-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 d-flex align-items-center order-2 order-md-1">
                <div class="content">
                    <h2 class="mb-4" data-animate="fade-left" data-delay="2">{{ $cms->get('goal','heading') }} <span>{{ $cms->get('goal','heading_span') }}</span></h2>
                    <p class="mb-3" data-animate="fade-right" data-delay="2">{!! $cms->get('goal','para1') !!}</p>
                    <p class="mb-4" data-animate="fade-left" data-delay="2">{!! $cms->get('goal','para2') !!}</p>
                    @if($cms->get('goal','button_text'))
                    <a href="{{ $cms->get('goal','button_link','#') }}" class="globalbtn" data-animate="fade-top" data-delay="2">{{ $cms->get('goal','button_text') }}</a>
                    @endif
                </div>
            </div>
            <div class="col-12 col-md-6 order-1 order-md-2">
                <div id="india-map"></div>
                <div id="state-tooltip"></div>
            </div>
        </div>
    </div>
</section>

<section class="fourth-section scroll-section">
    <div class="main-row">
        <div class="left-img">
            <img src="{{ $cms->get('numbers','image') }}" alt="left" width="100%">
        </div>
        <div class="right-content">
            <div class="inner-content">
                <h2 class="mb-3" data-animate="fade-top" data-delay="2">{{ $cms->get('numbers','heading') }} <span class="subheading">{{ $cms->get('numbers','heading_span') }}</span></h2>
                <p data-animate="fade-bottom" data-delay="2">{!! $cms->get('numbers','intro') !!}</p>
            </div>
            <div class="row mt-5">
                @foreach($cms->items('numbers.stats') as $stat)
                <div class="col-6 col-md-4 mb-5 text-center">
                    <h2 class="counter" data-target="{{ (int) $stat->title }}">{{ (int) $stat->title }}</h2>
                    <p>{{ $stat->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="story-section scroll-section">
    <div class="container">
        <div class="row">
            <div class="about-clm text-center">
                <h2>{{ $cms->get('stories','heading') }} <span>{{ $cms->get('stories','heading_span') }}</span></h2>
                <div class="row mt-4">
                    @foreach($cms->items('stories.cards') as $story)
                    <div class="col-12 col-md-3" data-animate="fade-bottom" data-delay="{{ $loop->iteration + 1 }}">
                        @if($story->link)<a href="{{ $story->link }}" style="text-decoration:none;color:inherit;display:block">@endif
                        <div class="story-box">
                            <img src="{{ $story->image }}" alt="{{ $story->title }}" width="100%">
                            <div class="content">
                                <h3>{{ $story->title }}</h3>
                                <p>{{ $story->description }}</p>
                            </div>
                        </div>
                        @if($story->link)</a>@endif
                    </div>
                    @endforeach
                </div>
                @if($cms->get('stories','button_text'))
                <div class="readmore text-center mt-md-5">
                    <a href="{{ $cms->get('stories','button_link','#') }}" class="globalbtn">{{ $cms->get('stories','button_text') }}</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="our-work-section scroll-section">
    <div class="container">
        <div class="about-clm text-center">
            <div class="title ct-tooltip" data-animate="fade-left" data-delay="2">{{ $cms->get('impact','tag') }}</div>
            <h2 data-animate="fade-right" data-delay="2">{{ $cms->get('impact','heading') }} <span>{{ $cms->get('impact','heading_span') }}</span></h2>
        </div>
        <div class="row text-center mt-5">
            @foreach($cms->items('impact.areas') as $area)
            <div class="col-6 col-md-3" data-animate="fade-left" data-delay="{{ $loop->iteration + 1 }}">
                <img src="{{ $area->image }}" alt="{{ $area->title }}" width="60%">
                <p class="{{ ['first','second','third','fourth'][$loop->index % 4] }}">{{ $area->title }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @if($cms->get('impact','video'))
    <div class="video-clm text-center mt-5">
        <video autoplay muted loop playsinline preload="metadata" width="56%">
            <source src="{{ $cms->get('impact','video') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    @endif
</section>

<section class="fifth-section scroll-section">
    <div class="container">
        <h2 class="text-center mb-4"><i>{{ $cms->get('mission','quote') }}</i></h2>
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="img-box">
                    <img src="{{ $cms->get('mission','main_image') }}" alt="mission" width="100%">
                    <h3>{{ $cms->get('mission','main_text') }}<span></span></h3>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="right-img-box">
                    <img src="{{ $cms->get('mission','side_image_1') }}" alt="mission 1" width="48%" class="me-3">
                    <img src="{{ $cms->get('mission','side_image_2') }}" alt="mission 2" width="48%">
                </div>
                <div class="content-box">
                    <h3 class="first">{{ $cms->get('mission','text') }}</h3>
                    <h3 class="number">{{ $cms->get('mission','number') }}</h3>
                    <h3 class="last">{!! $cms->get('mission','last_text') !!}</h3>
                    @if($cms->get('mission','button_text'))
                    <a href="{{ $cms->get('mission','button_link','#') }}" class="globalbtn">{{ $cms->get('mission','button_text') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@if($cms->get('mission','divider_image'))
<div class="img-fluid text-center image-two-girs">
    <img src="{{ $cms->get('mission','divider_image') }}" alt="bg-girls" width="64%">
</div>
@endif

<section class="cta-section">
    <div class="container-fluid">
        <h2 class="text-center" data-animate="fade-top">{{ $cms->get('actions','heading') }} <span>{{ $cms->get('actions','heading_span') }}</span></h2>
        <div class="row">
            @foreach($cms->items('actions.cards') as $card)
            <div class="col-12 col-md-6 text-center inner-clms" data-animate="{{ $loop->first ? 'fade-left' : 'fade-right' }}">
                <img src="{{ $card->image }}" alt="{{ $card->button_text }}" width="100%">
                <a href="{{ $card->link ?: '#' }}" class="globalbtn">{{ $card->button_text }} <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.torn-edge')

<section class="clinic-testimonial-section my-md-5 scroll-section">
    <div class="testimonial-bg-title">
        {{ $cms->get('testimonials','bg_title') }}
    </div>

    <div class="testimonial-images testimonial-left">
        @foreach($cms->items('testimonials.left_images')->take(5) as $face)
        <div class="test-img img-{{ $loop->iteration }}">
            <img src="{{ $face->image }}" alt="Donor">
        </div>
        @endforeach
    </div>

    <div class="testimonial-images testimonial-right">
        @foreach($cms->items('testimonials.right_images')->take(5) as $face)
        <div class="test-img img-{{ $loop->iteration + 5 }}">
            <img src="{{ $face->image }}" alt="Donor">
        </div>
        @endforeach
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="testimonial-content">
                    <div class="testimonial-heading">
                        <h2>{{ $cms->get('testimonials','heading') }} <span>{{ $cms->get('testimonials','heading_span') }}</span></h2>
                    </div>
                    <div class="testimonial-slider">
                        @foreach($cms->items('testimonials.slides') as $t)
                        <div class="testimonial-slide">
                            <p class="testimonial-text">{{ $t->description }}</p>
                            <div class="testimonial-author">
                                <span>–</span>
                                {{ $t->title }},
                                <strong>{{ $t->subtitle }}</strong>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="story-section scroll-section">
    <div class="container">
        <div class="row">
            <div class="about-clm text-center">
                <h2>{{ $cms->get('blogs','heading') }} <span>{{ $cms->get('blogs','heading_span') }}</span></h2>
                <div class="row mt-4">
                    @foreach($homeBlogs as $b)
                    <div class="col-12 col-md-3">
                        <a href="/blog/{{ $b->slug }}" style="text-decoration:none;color:inherit;display:block">
                            <div class="story-box">
                                <img src="/blogs/{{ $b->file }}" alt="{{ $b->title }}" width="100%">
                                <div class="content">
                                    <h3>{{ $b->title }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($b->shortdesc ?: $b->description), 90) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                @if($cms->get('blogs','button_text'))
                <div class="readmore text-center mt-md-5">
                    <a href="{{ route('blog') }}" class="globalbtn">{{ $cms->get('blogs','button_text') }}</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section id="FAQ" class="br-faq-section scroll-section">
    <div class="container-fluid">
        <div class="br-faq-wrapper row">
            <div class="br-faq-visual col-md-6">
                <div class="br-question-mark">?</div>
            </div>
            <div class="br-faq-content col-md-6">
                <h2 class="br-faq-title">{{ $cms->get('faq','heading') }}</h2>
                <div class="br-faq-list">
                    @foreach($cms->items('faq.items') as $faq)
                    <div class="br-faq-item">
                        <button class="br-faq-question">
                            <span class="br-faq-icon">+</span>
                            <span>{{ $faq->title }}</span>
                        </button>
                        <div class="br-faq-answer">
                            <p>{{ $faq->description }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
@section('customjs')
<script src="https://cdn.jsdelivr.net/npm/d3@7"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

<script>
const workingStates = [
    "Andhra Pradesh",
    "Arunachal Pradesh",
    "Assam",
    "Bihar",
    "Chhattisgarh",
    "Goa",
    "Gujarat",
    "Haryana",
    "Himachal Pradesh",
    "Jharkhand",
    "Karnataka",
    "Kerala",
    "Madhya Pradesh",
    "Maharashtra",
    "Manipur",
    "Meghalaya",
    "Mizoram",
    "Nagaland",
    "Odisha",
    "Punjab",
    "Rajasthan",
    "Sikkim",
    "Tamil Nadu",
    "Telangana",
    "Tripura",
    "Uttar Pradesh",
    "Uttarakhand",
    "West Bengal",
    "Andaman and Nicobar Islands",
    "Chandigarh",
    "Dadra and Nagar Haveli and Daman and Diu",
    "Delhi",
    "Jammu and Kashmir",
    "Ladakh",
    "Lakshadweep",
    "Puducherry"
];

const indiaGeoJSON =
    "https://cdn.jsdelivr.net/npm/geojson-india@0.0.2/india.json";


const width = 650;
const height = 650;


const svg = d3.select("#india-map")
    .append("svg")
    .attr("viewBox", `0 0 ${width} ${height}`)
    .attr("preserveAspectRatio", "xMidYMid meet");


const tooltip =
    document.getElementById("state-tooltip");


d3.json(indiaGeoJSON)

    .then(function(india) {

        const projection = d3.geoMercator()
            .fitSize(
                [width - 20, height - 20],
                india
            );
        const path = d3.geoPath()
            .projection(projection);
        svg.selectAll(".state")
            .data(india.features)
            .enter()
            .append("path")

            .attr("class", function(d) {

                const stateName =
                    getStateName(d);

                if (
                    workingStates.includes(stateName)
                ) {
                    return "state working-state";
                }

                return "state";
            })

            .attr("d", path)

            .attr(
                "data-state",
                function(d) {
                    return getStateName(d);
                }
            )

            .on(
                "mouseenter",
                function(event, d) {
                    const stateName =
                        getStateName(d);
                    if (
                        !workingStates.includes(
                            stateName
                        )
                    ) {
                        return;
                    }


                    tooltip.innerText =
                        stateName;

                    tooltip.style.display =
                        "block";


                    tooltip.style.left =
                        (event.clientX + 12) +
                        "px";

                    tooltip.style.top =
                        (event.clientY + 12) +
                        "px";
                }
            )

            .on(
                "mousemove",
                function(event, d) {

                    const stateName =
                        getStateName(d);


                    if (
                        !workingStates.includes(
                            stateName
                        )
                    ) {
                        return;
                    }


                    tooltip.style.left =
                        (event.clientX + 12) +
                        "px";

                    tooltip.style.top =
                        (event.clientY + 12) +
                        "px";
                }
            )

            .on(
                "mouseleave",
                function() {

                    tooltip.style.display =
                        "none";
                }
            );

    })

    .catch(function(error) {

        console.error(
            "India Map Error:",
            error
        );

    });

function getStateName(d) {

    const p = d.properties || {};

    return (
        p.st_nm ||
        p.ST_NM ||
        p.NAME_1 ||
        p.name ||
        p.NAME ||
        p.State ||
        p.state ||
        ""
    );
}
</script>
<script src="https://cdn.jsdelivr.net/npm/d3@7"></script>

<script>
const workingStates = [
    "Uttarakhand",
    "Uttar Pradesh",
    "Delhi",
    "Haryana",
    "Punjab"
];

const indiaGeoJSON =
    "https://cdn.jsdelivr.net/npm/geojson-india@0.0.2/india.json";

const width = 650;
const height = 650;


const svg = d3.select("#india-map")
    .append("svg")
    .attr("viewBox", `0 0 ${width} ${height}`)
    .attr("preserveAspectRatio", "xMidYMid meet");
const tooltip = document.getElementById("state-tooltip");
d3.json(indiaGeoJSON)
    .then(function(india) {
        console.log("India GeoJSON Loaded:", india);
        const projection = d3.geoMercator()
            .fitSize(
                [width - 20, height - 20],
                india
            );

        const path = d3.geoPath()
            .projection(projection);

        svg.selectAll(".state")
            .data(india.features)
            .enter()
            .append("path")
            .attr("class", function(d) {
                const stateName = getStateName(d);
                if (workingStates.includes(stateName)) {
                    return "state working-state";
                }
                return "state";
            })
            .attr("d", path)
            .attr("data-state", function(d) {
                return getStateName(d);
            })
            .on("mouseenter", function(event, d) {
                const stateName = getStateName(d);
                if (!workingStates.includes(stateName)) {
                    return;
                }
                tooltip.innerText = stateName;
                tooltip.style.display = "block";
                tooltip.style.left =
                    (event.clientX + 12) + "px";
                tooltip.style.top =
                    (event.clientY + 12) + "px";
            })

            .on("mousemove", function(event, d) {
                const stateName = getStateName(d);
                if (!workingStates.includes(stateName)) {
                    return;
                }
                tooltip.style.left =
                    (event.clientX + 12) + "px";
                tooltip.style.top =
                    (event.clientY + 12) + "px";
            })


            .on("mouseleave", function() {

                tooltip.style.display = "none";

            });

    })

    .catch(function(error) {

        console.error(
            "India map load error:",
            error
        );

        document.getElementById("india-map").innerHTML =
            "<p style='color:red'>India map load nahi ho paya.</p>";
    });

function getStateName(d) {
    const p = d.properties || {};
    return (
        p.st_nm ||
        p.ST_NM ||
        p.NAME_1 ||
        p.name ||
        p.NAME ||
        p.State ||
        p.state ||
        ""
    );
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const counters = document.querySelectorAll(".counter");
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute("data-target"));
        let current = 0;
        const duration = 2000; // 2 seconds
        const increment = target / (duration / 16);

        function updateCounter() {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current) + "+";
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target + "+";
            }
        }
        updateCounter();
    });

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const faqItems = document.querySelectorAll(".br-faq-item");
    faqItems.forEach(function(item) {
        const question = item.querySelector(".br-faq-question");
        const icon = item.querySelector(".br-faq-icon");
        question.addEventListener("click", function() {
            const isActive = item.classList.contains("active");
            faqItems.forEach(function(otherItem) {
                otherItem.classList.remove("active");
                const otherIcon =
                    otherItem.querySelector(".br-faq-icon");
                otherIcon.textContent = "+";
            });
            if (!isActive) {
                item.classList.add("active");
                icon.textContent = "−";
            }
        });
    });
});
</script>

<script>
$(document).ready(function() {
    $('.testimonial-slider').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 5000,
        speed: 700,
        arrows: false,
        dots: true,
        adaptiveHeight: true,
        pauseOnHover: true,
        swipe: true
    });
});
</script>
<script>
$('.first-hero-section').slick({
    slidesToShow: 1,
    arrows: true,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 2000,
    responsive: [{
        breakpoint: 768,
        settings: {
            slidesToShow: 1,
            arrows: false,
            dots: true,
        }
    }]
});
</script>

<script>
(function() {
    var cards = document.querySelectorAll(".focus .card");
    if (!cards.length) return;

    function show(card, index) {
        setTimeout(function() {
            card.classList.add("is-visible");
        }, index * 120);
    }

    // Older browsers: just show everything
    if (!("IntersectionObserver" in window)) {
        cards.forEach(function(card) {
            card.classList.add("is-visible");
        });
        return;
    }

    var shown = 0;
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (!entry.isIntersecting) return;
            show(entry.target, shown++ % cards.length);
            observer.unobserve(entry.target);
        });
    }, {
        threshold: 0.25
    });

    cards.forEach(function(card) {
        observer.observe(card);
    });
})();
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const textTarget = document.getElementById('typewriter-text');
    const counterTarget = document.getElementById('load-count');
    const progressFill = document.getElementById('ngo-progress-fill');
    const preloader = document.getElementById('ngo-preloader');

    const phrase = @json($cms->get('global','preloader_text','Creating change that last...'));
    let finished = false;

    // Page pehle se load hai to preloader turant hata do
    if (document.readyState === 'complete') {
        if (preloader) preloader.remove();
        return;
    }

    // 1. Text turant dikhao, typewriter sirf 12ms/letter (~0.3 sec)
    let textIndex = 0;
    function typeLetter() {
        if (finished) { textTarget.textContent = phrase; return; }
        if (textIndex < phrase.length) {
            textTarget.textContent += phrase.charAt(textIndex++);
            setTimeout(typeLetter, 12);
        }
    }
    typeLetter();

    // 2. Counter: animation frame se smooth, 400ms me 90% tak
    let percent = 0;
    const start = performance.now();
    function tick(now) {
        if (finished) return;
        if (percent < 90) {
            percent = Math.min(90, Math.floor(((now - start) / 400) * 90));
            counterTarget.textContent = percent;
            progressFill.style.width = percent + '%';
            requestAnimationFrame(tick);
        }
    }
    requestAnimationFrame(tick);

    // 3. Exit
    function finishLoading() {
        if (finished) return;
        finished = true;
        counterTarget.textContent = 100;
        progressFill.style.width = '100%';
        textTarget.textContent = phrase;
        setTimeout(() => {
            if (preloader) {
                preloader.classList.add('fade-out');
                setTimeout(() => preloader.remove(), 250);
            }
        }, 80);
    }

    window.addEventListener('load', finishLoading);

    // Safety: 1.2 sec me kuch bhi ho, preloader hat jaye
    setTimeout(finishLoading, 1200);
});
</script>
@endsection
