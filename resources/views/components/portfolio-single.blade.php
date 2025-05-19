@props(['cat','id','page', 'name','image','text'])
@php
if (!empty($image)) {
$small_img = $image;
} else {
$small_img = asset('/upload/no_image.jpg'); # code...
}
@endphp
<li class="mix {{strtolower($cat)}}" data-bound="" style="display: inline-block;">
    <a href="{{ route($page.'.details',$id) }}"><div class="item">
        <img src="{{$image}}" alt="">
        <div class="portfolio-caption">
            <h3>{{$name}}</h3>
            <p>{{$text}}</p>            
        </div>
    </div>
</a>
</li>