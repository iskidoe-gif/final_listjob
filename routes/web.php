<?php

use App\Models\ListJobs;

use Illuminate\Support\Facades\Route;

Route::get('/', function(){return view('home');});

Route::get('/about', function(){return view('about'); });

Route::get('/contact', function(){ return view('contact');});

Route::get('/jobs', function () {
    return view('jobs', ['jobs' => ListJobs::all()]);
});

Route::get('/jobs/{id}', function ($id) {
    return view('jobpage', ['job' => ListJobs::findOrFail((int) $id)]);
});
