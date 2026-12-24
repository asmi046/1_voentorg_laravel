@extends('layouts.all')

@php
    $title = 'Корзина';
    $description = 'Выбранные Вами товары';
    $policy_pages_json = ($policy_pages ?? collect())
        ->map(fn ($p) => [
            'title' => $p->title,
            'anchor' => $p->anchor ?: $p->title,
            'slug' => $p->slug,
            'url' => route('site_page', $p->slug),
        ])
        ->values()
        ->toJson();
@endphp

@push('scripts')
    <script>
        window.policyPages = {!! $policy_pages_json !!};
    </script>
@endpush

@section('title', $title)
@section('description', $description)

@section('content')
    <x-breadcrumbs :title="$title"></x-breadcrumbs>
    <div class="container">
        <h1>Корзина</h1>
    </div>

    <section>

        <div id="cart_app" class="container">
            <x-test-magaz-message></x-test-magaz-message>
            <cart></cart>
        </div>
    </section>
@endsection
