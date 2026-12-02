@extends('templates.admin.cms')
@section('title', 'Add Category')
@section('customcss')
<link rel="stylesheet" type="text/css" href="/assets/css/admin/rte_theme_default.css">
@endsection

@section('body')
<form method="POST" action="{{ route('wpadd-blog-category') }}" enctype="multipart/form-data" id="catForm">
    @csrf
    @include('admin.blogs-categories._form', ['cat' => null])
</form>
@endsection

@section('customjs')
@include('admin.blogs-categories._scripts')
@endsection
