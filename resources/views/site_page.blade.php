@extends('layouts.all')

@php
    $title = (empty($page->seo_title)) ? $page->title : $page->seo_title;
    $description = (empty($page->seo_description)) ? $page->title : $page->seo_description;
@endphp

@section('title', $title)
@section('description', $description)

@section('content')
    <x-breadcrumbs :title="$title"></x-breadcrumbs>
    <div class="container text_decoration">
        <h1>{{ $title }}</h1>

        {!! $page->content !!}
    </div>
@endsection
