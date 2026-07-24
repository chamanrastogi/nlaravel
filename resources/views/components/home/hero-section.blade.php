<div class="hero-section">
    <div class="hero-slider owl-carousel owl-theme">      
        @foreach ( App\Models\Slider::latest()->get() as $item)
        <x-home.single-slider :$item ></x-home.single-slider>
        @endforeach
    </div>
</div>
