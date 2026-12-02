@extends('templates.admin.cms')
@section('title', 'Edit Category')
@section('customcss')
<link rel="stylesheet" type="text/css" href="/assets/css/admin/rte_theme_default.css">
@endsection

@section('body')
<form method="POST" action="{{ route('update-blog-category') }}" enctype="multipart/form-data" id="catForm">
    @csrf
    <input type="hidden" name="id" value="{{ $cat->id }}">
    @include('admin.blogs-categories._form', ['cat' => $cat])
</form>
@endsection

@section('customjs')
@include('admin.blogs-categories._scripts')
@endsection
