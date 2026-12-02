@extends('templates.front.main')
@section('customcss')
<title>Terms and Conditions | NextGen Impact</title>
<link rel="stylesheet" href="/assets/css/front/about.css" />
<link rel="stylesheet" href="/assets/css/front/policy.css" />
@endsection
@section('body')
@inject('cms', 'App\Services\HomeCms')
<x-mainbanner :name="$cms->get('terms','banner_title','Terms and Conditions')" :para="$cms->get('terms','banner_text','')" :imgs="$cms->get('terms','banner_image','/assets/imgs/our-team.jpeg')" />

@include('partials.policy', ['key' => 'terms'])
@endsection
