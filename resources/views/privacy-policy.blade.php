@extends('templates.front.main')
@section('customcss')
<title>Privacy Policy | NextGen Impact</title>
<link rel="stylesheet" href="/assets/css/front/about.css" />
<link rel="stylesheet" href="/assets/css/front/policy.css" />
@endsection
@section('body')
@inject('cms', 'App\Services\HomeCms')
<x-mainbanner :name="$cms->get('privacy','banner_title','Privacy Policy')" :para="$cms->get('privacy','banner_text','')" :imgs="$cms->get('privacy','banner_image','/assets/imgs/our-team.jpeg')" />

@include('partials.policy', ['key' => 'privacy'])
@endsection
