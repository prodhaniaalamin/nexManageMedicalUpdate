@extends('layouts.website')
 
@section('title', $pageInfo->seo_title ?? 'Pricing Plans')
@section('meta_description', $pageInfo->seo_meta_description ?? 'Choose the perfect plan for your business needs')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="pricing-header" style="
    background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#667eea' }} 0%, {{ $colorSettings->secondary_color ?? '#764ba2' }} 100%);
    @if(isset($settings) && $settings->banner_image)
        background-image: 
            linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
            url('{{ asset('storage/' . $settings->banner_image) }}');
        background-size: cover;
        background-position: center;
        background-blend-mode: overlay;
    @endif
">
    <div class="container">
        <h1>{{ $pageInfo->page_header ?? 'Pricing Plans' }}</h1>
        <p>{{ $pageInfo->page_title ?? 'Choose the perfect plan for your business needs' }}</p>
    </div>
</div>

<div class="pricing-section">
    <div class="container">
        <div class="pricing-toggle">
            <span class="toggle-label">Monthly</span>
            <label class="toggle-switch">
                <input type="checkbox" id="pricing-toggle">
                <span class="slider"></span>
            </label>
            <span class="toggle-label">Yearly Save</span>
        </div>

        <div class="pricing-grid">
            @forelse($pricings as $pricing)
                <div class="pricing-card {{ $pricing->is_most_popular ? 'popular' : '' }}">
                    @if($pricing->is_most_popular)
                        <div class="popular-badge">Most Popular</div>
                    @endif
                    <div class="pricing-header-card">
                        <h3>{{ $pricing->h3_title }}</h3>
                        <p>{{ $pricing->p_title }}</p>
                    </div>
                    <div class="pricing-price">
                        <span class="currency">{{ $settings->currency_symbol ?? '$' }}</span>
                        <span class="amount monthly-price">{{ number_format($pricing->monthly_price, 0) }}</span>
                        @if($pricing->yearly_price)
                            <span class="amount yearly-price" style="display: none;">{{ number_format($pricing->yearly_price / 12, 0) }}</span>
                        @endif
                        <span class="period monthly-period">/month</span>
                        <span class="period yearly-period" style="display: none;">/month</span>
                        @if($pricing->offer_percentage)
                            <div class="discount-badge">{{ $pricing->offer_percentage }}% OFF</div>
                        @endif
                    </div>
                    <div class="pricing-features">
                        <ul>
                            @if(!empty($pricing->description_list) && is_array($pricing->description_list))
                                @foreach($pricing->description_list as $description)
                                    @if(!empty(trim($description)))
                                        <li><i class="fas fa-check"></i> {{ trim($description) }}</li>
                                    @endif
                                @endforeach
                            @else
                                <li><i class="fas fa-info-circle"></i> No features listed</li>
                            @endif
                        </ul>
                    </div>
                    <a href="#" class="pricing-btn">Get Started</a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No pricing plans available</h5>
                    <p class="text-muted">Please check back later for our pricing options.</p>
                </div>
            @endforelse
        </div>

        
    </div>
</div>

<script>
document.getElementById('pricing-toggle').addEventListener('change', function() {
    const monthlyPrices = document.querySelectorAll('.monthly-price');
    const yearlyPrices = document.querySelectorAll('.yearly-price');
    const monthlyPeriods = document.querySelectorAll('.monthly-period');
    const yearlyPeriods = document.querySelectorAll('.yearly-period');
    
    if (this.checked) {
        // Show yearly pricing
        monthlyPrices.forEach(price => price.style.display = 'none');
        yearlyPrices.forEach(price => price.style.display = 'inline');
        monthlyPeriods.forEach(period => period.style.display = 'none');
        yearlyPeriods.forEach(period => period.style.display = 'inline');
    } else {
        // Show monthly pricing
        monthlyPrices.forEach(price => price.style.display = 'inline');
        yearlyPrices.forEach(price => price.style.display = 'none');
        monthlyPeriods.forEach(period => period.style.display = 'inline');
        yearlyPeriods.forEach(period => period.style.display = 'none');
    }
});
</script>
@endsection