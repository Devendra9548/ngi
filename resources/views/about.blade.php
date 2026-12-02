@extends('templates.front.main')
@section('customcss')
<link rel="stylesheet" href="/assets/css/front/about.css" />
<title>About Us | NextGen Impact</title>
@endsection
@section('body')
@inject('cms', 'App\Services\HomeCms')
<x-mainbanner :name="$cms->get('about_banner','banner_title','About Us')" :para="$cms->get('about_banner','banner_text','We are here always..')" :imgs="$cms->get('about_banner','banner_image','/assets/imgs/banners/about-us.webp')" />

<section class="first-section pt-5 py-md-5">
    <div class="container">
        <p class="text-center main-headling">{{ $cms->get('about_intro','text') }}</p>
        <img src="{{ $cms->get('about_intro','image') }}" alt="About Us" width="100%">
    </div>
</section>

<section class="second-section">
    <div class="container">
        @foreach($cms->items('about_story.rows') as $row)
        @php $flip = $loop->iteration % 2 === 0; @endphp
        <div class="row {{ $loop->first ? '' : 'mt-90' }}" @if($row->subtitle) id="{{ $row->subtitle }}" @endif>
            @if($flip)
            <div class="col-12 col-md-6 order-2 order-md-1" data-animate="fade-left">
                <img src="{{ $row->image }}" alt="{{ $row->title }}" width="100%">
            </div>
            @endif
            <div class="col-12 col-md-6 flex-box {{ $flip ? 'order-1 order-md-2' : '' }}" data-animate="{{ $flip ? 'fade-right' : 'fade-left' }}">
                <div class="about-clm text-center text-md-start {{ $flip ? 'ps-md-3 pe-md-2' : 'pe-md-5' }}">
                    <div class="title ct-tooltip">{{ $row->title }}</div>
                    <p>{{ $row->description }}</p>
                </div>
            </div>
            @if(!$flip)
            <div class="col-12 col-md-6" data-animate="fade-right">
                <img src="{{ $row->image }}" alt="{{ $row->title }}" width="100%">
            </div>
            @endif
        </div>
        @endforeach
    </div>
</section>

<section class="project-objectives-section">
    <div class="container">
        <div class="about-clm text-center">
            <div class="title ct-tooltip" data-animate="fade-left">{{ $cms->get('about_objectives','tag') }}</div>
            <h2 data-animate="fade-right">{{ $cms->get('about_objectives','heading') }} <span> {{ $cms->get('about_objectives','heading_span') }}</span></h2>
            <p class="theme-para" data-animate="fade-right" data-delay="2">{{ $cms->get('about_objectives','intro') }}</p>
        </div>
        <div class="row g-4 mt-4">
            @foreach($cms->items('about_objectives.cards') as $o)
            @php
                $wide = $loop->iteration > 3;
                $col  = !$wide ? 'col-lg-4 col-md-6' : ($loop->last ? 'col-lg-6 col-md-12' : 'col-lg-6 col-md-6');
            @endphp
            <div class="{{ $col }}">
                <div class="objective-card {{ $wide ? 'objective-card-wide' : '' }}">
                    <div class="objective-number">{{ sprintf('%02d', $loop->iteration) }}</div>
                    <div class="objective-icon"><i class="{{ $o->icon }}"></i></div>
                    <h4>{{ $o->title }}</h4>
                    <p>{{ $o->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="project-components-section" id="WhatWeDeliver">
    <div class="container">
        <div class="about-clm text-center">
            <div class="title ct-tooltip" data-animate="fade-left">{{ $cms->get('about_components','tag') }}</div>
            <h2 data-animate="fade-right">{{ $cms->get('about_components','heading') }} <span> {{ $cms->get('about_components','heading_span') }}</span></h2>
            <p class="theme-para" data-animate="fade-right" data-delay="2">{{ $cms->get('about_components','intro') }}</p>
        </div>
        @foreach($cms->items('about_components.items') as $c)
        <div class="component-item {{ $loop->iteration % 2 === 0 ? 'component-reverse' : '' }}">
            <div class="component-index"><span>{{ sprintf('%02d', $loop->iteration) }}</span></div>
            <div class="component-content">
                <div class="component-icon"><i class="{{ $c->icon }}"></i></div>
                <div class="component-text">
                    <span class="component-small-title">{{ $c->label }}</span>
                    <h3>{{ $c->title }}</h3>
                    <p>{{ $c->description }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="schools-covered-section" id="ProjectReach">
    <div class="container">
        <div class="about-clm text-center">
            <div class="title ct-tooltip" data-animate="fade-left">{{ $cms->get('about_schools','tag') }}</div>
            <h2 data-animate="fade-right">{{ $cms->get('about_schools','heading') }} <span> {{ $cms->get('about_schools','heading_span') }}</span></h2>
            <p class="theme-para" data-animate="fade-right" data-delay="2">{{ $cms->get('about_schools','intro') }}</p>
        </div>
        <div class="row g-4 mt-5">
            @foreach($cms->items('about_schools.schools') as $s)
            <div class="col-lg-4 col-md-6">
                <div class="school-card">
                    <div class="school-top">
                        <div class="school-number"></div>
                        <div class="school-location">{{ sprintf('%02d', $loop->iteration) }}</div>
                    </div>
                    <div class="school-icon"><i class="{{ $s->icon }}"></i></div>
                    <h3>{{ $s->title }}</h3>
                    <div class="school-address"><span>{{ $s->description }}</span></div>
                    <div class="school-divider"></div>
                    <div class="school-info">
                        <div class="info-icon"><i class="bi bi-person"></i></div>
                        <div>
                            <small>{{ $cms->get('about_schools','head_label','HEAD OF INSTITUTION') }}</small>
                            <strong>{{ $s->head_name }}</strong>
                            <span>- {{ $s->head_role }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @php $schoolStats = $cms->items('about_schools.stats'); @endphp
        @if($schoolStats->count())
        <div class="school-stats">
            @foreach($schoolStats as $st)
            <div class="school-stat">
                <div class="stat-icon"><i class="{{ $st->icon }}"></i></div>
                <div>
                    <strong>{{ $st->title }}</strong>
                    <span>{{ $st->description }}</span>
                </div>
            </div>
            @if(!$loop->last)<div class="stat-line"></div>@endif
            @endforeach
        </div>
        @endif
    </div>
</section>

<section class="implementation-methodology" id="HowWeimplemented">
    <div class="container">
        <div class="about-clm text-center">
            <div class="title ct-tooltip" data-animate="fade-left">{{ $cms->get('about_method','tag') }}</div>
            <h2 data-animate="fade-right">{{ $cms->get('about_method','heading') }} <span>{{ $cms->get('about_method','heading_span') }}</span></h2>
            <p class="theme-para" data-animate="fade-right" data-delay="2">{{ $cms->get('about_method','intro') }}</p>
        </div>
        <div class="method-timeline">
            @foreach($cms->items('about_method.steps') as $st)
            <div class="method-step">
                <div class="method-dot"><span>{{ sprintf('%02d', $loop->iteration) }}</span></div>
                <div class="method-card">
                    <div class="method-icon"><i class="{{ $st->icon }}"></i></div>
                    <div>
                        <span class="method-label">STEP {{ sprintf('%02d', $loop->iteration) }}</span>
                        <h3>{{ $st->title }}</h3>
                        <p>{{ $st->description }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="impact-journey-section">
    <div class="container">
        <div class="about-clm text-center">
            <div class="title ct-tooltip" data-animate="fade-left">{{ $cms->get('about_outcomes','tag') }}</div>
            <h2 data-animate="fade-right">{{ $cms->get('about_outcomes','heading') }} <span>{{ $cms->get('about_outcomes','heading_span') }}</span></h2>
            <p class="theme-para" data-animate="fade-right" data-delay="2">{{ $cms->get('about_outcomes','intro') }}</p>
        </div>
        <div class="impact-journey">
            <div class="impact-center-line"></div>
            @foreach($cms->items('about_outcomes.items') as $o)
            @php $numLeft = $loop->iteration % 2 === 1; @endphp
            <div class="impact-journey-item">
                <div class="impact-side impact-side-left">
                    @if($numLeft)
                        <span class="impact-big-number">{{ sprintf('%02d', $loop->iteration) }}</span>
                    @else
                        <span class="impact-mini-label">{{ $o->label }}</span>
                        <h3>{{ $o->title }}</h3>
                        <p>{{ $o->description }}</p>
                    @endif
                </div>
                <div class="impact-center-dot"><i class="{{ $o->icon }}"></i></div>
                <div class="impact-side impact-side-right">
                    @if($numLeft)
                        <span class="impact-mini-label">{{ $o->label }}</span>
                        <h3>{{ $o->title }}</h3>
                        <p>{{ $o->description }}</p>
                    @else
                        <span class="impact-big-number">{{ sprintf('%02d', $loop->iteration) }}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.team-block')

<section class="ngi-final-section">
    <div class="ngi-final-top"></div>
    <div class="container position-relative">
        <div class="ngi-bg-word">{{ $cms->get('about_cta','bg_word','IMPACT') }}</div>
        <div class="row align-items-center">
            <div class="col-lg-12 text-center">
                <div class="ngi-final-content">
                    <h2>
                        {{ $cms->get('about_cta','heading_a') }}
                        <strong>{{ $cms->get('about_cta','heading_b') }}</strong>
                    </h2>
                    <p class="ngi-final-description">{{ $cms->get('about_cta','text') }}</p>

                    <div class="ngi-impact-row">
                        @foreach($cms->items('about_cta.stats') as $st)
                        <div class="ngi-impact-item">
                            <strong>{{ $st->title }}</strong>
                            <span>{!! $st->label !!}</span>
                        </div>
                        @if(!$loop->last)<div class="ngi-impact-line"></div>@endif
                        @endforeach
                    </div>

                    <div class="ngi-final-action">
                        <a href="{{ $cms->get('about_cta','button_link','#donate') }}" class="ngi-main-donate">
                            <span><i class="fa-solid fa-heart"></i> {{ $cms->get('about_cta','button_text','Donate Now') }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                        <span class="ngi-action-note">{{ $cms->get('about_cta','note') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
