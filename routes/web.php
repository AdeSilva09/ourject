<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.index');
});

Route::get('/about', function () {
    return view('frontend.about');
});

Route::get('/category', function () {
    return view('frontend.category');
});

Route::get('/contact', function () {
    return view('frontend.contact');
});

Route::get('/job-detail', function () {
    return view('frontend.job-detail');
});

Route::get('/job-list', function () {
    return view('frontend.job-list');
});

Route::get('/testimonial', function () {
    return view('frontend.testimonial');
});

Route::get('/404', function () {
    return view('frontend.404');
});
