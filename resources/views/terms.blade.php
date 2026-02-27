@extends('layouts.website')

@section('title', $policy->seo_title)
@section('description', $policy->seo_meta_description)

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="page-header" style="
    background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#667eea' }} 0%, {{ $colorSettings->secondary_color ?? '#764ba2' }} 100%);
">
    <div class="container" style="position: relative; z-index: 3;">
        <h1>{{ $policy->page_header }}</h1>
        <p>{{ $policy->page_title }}</p>
    </div>
</div>

<div class="container" style="padding: 60px 0;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="content-wrapper" style="background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                
                <p>{!! $policy->description !!}</p>
            </div>
        </div>
    </div>
</div>
@endsection