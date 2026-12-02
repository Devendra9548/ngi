@extends('templates.admin.cms')
@section('title', 'Edit Blog')
@section('customcss')
<link rel="stylesheet" type="text/css" href="/assets/css/admin/rte_theme_default.css">
<style>
    .rte-modern.rte-desktop.rte-toolbar-default{
        width: 100% !important;
        min-width: 100% !important;
    }
</style>
@endsection

@section('body')
<form method="POST" action="{{ route('update-blog') }}" enctype="multipart/form-data" id="blogForm">
    @csrf
    <input type="hidden" name="id" value="{{ $blog->id }}">
    @include('admin.blogs._form', ['blog' => $blog])
</form>
@endsection

@section('customjs')
@include('admin.blogs._scripts')
@endsection
