<?php
use Illuminate\Support\Str;

$cat=Str::plural('category'); // returns 'categories'
Str::plural('child');    // returns 'children'
Str::plural('person');   // returns 'people'


dd($cat);