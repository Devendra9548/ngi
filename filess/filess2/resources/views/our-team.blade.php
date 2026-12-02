@extends('templates.front.main')
@section('customcss')
<link rel="stylesheet" href="/assets/css/front/about.css" />
<title>About Us | NextGen Impact</title>
@endsection
@section('body')
@inject('cms', 'App\Services\HomeCms')
<x-mainbanner :name="$cms->get('team','banner_title','Our Team')" :para="$cms->get('team','banner_text','We are here always..')" :imgs="$cms->get('team','banner_image','/assets/imgs/our-team.jpeg')" />

@include('partials.team-block')

@endsection
