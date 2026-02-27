<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlider;

class HeroSliderSeeder extends Seeder
{
    public function run()
    {
        // Static Slider
        HeroSlider::create([
            'type' => 'static',
            'is_active' => true,
            'title' => 'Welcome to Our Amazing Website',
            'description' => 'Discover the best solutions for your business needs with our professional services.',
            'button_text_1' => 'Get Started',
            'button_url_1' => '/services',
            'button_text_2' => 'Learn More',
            'button_url_2' => '/about',
            'order_index' => 1
        ]);



        // Video Slider
        HeroSlider::create([
            'type' => 'video',
            'is_active' => false,
            'title' => 'Experience Innovation',
            'description' => 'Watch how we transform businesses through cutting-edge technology solutions.',
            'button_text_1' => 'Watch Demo',
            'button_url_1' => '/portfolio',
            'button_text_2' => 'Get Started',
            'button_url_2' => '/contact',
            'order_index' => 1
        ]);
    }
}
