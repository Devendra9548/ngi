@extends('templates.front.main')
@section('customcss')
@php
    $metaDesc = $blog->shortdesc ?: \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $blog->description))), 160);
    $metaUrl  = url('/blog/' . $blog->slug);
    $metaImg  = $blog->file ? url('/blogs/' . $blog->file) : '';
@endphp
<meta name="description" content="{{ $metaDesc }}">
<meta name="author" content="NextGen Impact">
<meta property="og:locale" content="en_US" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ $blog->title }} | NextGen Impact" />
<meta property="og:description" content="{{ $metaDesc }}" />
<meta property="og:url" content="{{ $metaUrl }}" />
<meta property="og:site_name" content="NextGen Impact" />
@if($metaImg)
<meta property="og:image" content="{{ $metaImg }}" />
@endif
<link rel="canonical" href="{{ $metaUrl }}" />
<link rel="stylesheet" href="/assets/css/front/style.css" />
<link rel="stylesheet" href="/assets/css/front/singleblog.css" />
<title>{{ $blog->title }} | NextGen Impact</title>
@endsection
@section('body')
<section class="badge-section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <a href="/">Home</a> /
                <a href="/blog">Blogs</a> /
                <a href="javascript:void(0)">{{$blog->title}}</a>
            </div>
        </div>
    </div>
</section>
<section class="main-blog py-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-8 left-clm">
                @if($blog->file)
                <img src="/blogs/{{ $blog->file }}" alt="{{ $blog->title }}" width="100%">
                @endif
                <div class="main-content">
                    <h1>{{$blog->title}}</h1>
                    <div class="desc">
                        {!!$blog->description!!}
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="right-clm">
                    <h2>Other Blogs</h2>
                    <hr>
                    @foreach($related as $other)
                    <a href="/blog/{{ $other->slug }}">
                        <div class="recent-blog d-flex align-items-center">
                            <div class="left">
                                <img src="/blogs/{{ $other->file }}" alt="{{ $other->title }}" width="100%">
                            </div>
                            <div class="right">
                                <h3>{{ $other->title }}</h3>
                                <p>{{ optional($other->created_at)->format('d M, Y') }}</p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<br><br><br><br>
@endsection
