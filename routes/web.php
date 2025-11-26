<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

Route::get('/', function () {
    $title = 'Laravel Learning';
    $heading = 'This is laravel views';
    $htmlwithcontent = '<h1>This is HTML Content</h1>';
    // $data['title'] = 'Laravel Learning';
    // $data['heading'] = 'This is laravel views';
    // return view('welcome',['title'=>$title, 'heading'=>$heading]);
    // return view('welcome',$data);
    return view('welcome',compact('title', 'heading', 'htmlwithcontent'));
});

Route::get('/about', function () {
    $title = 'Laravel Learning';
    $heading = 'This is laravel views';
    $day = DATE('D');
    return view('about',compact('title', 'heading', 'day'));
});


Route::get('/day/{number}', function ($number) {
    $title = 'Laravel Learning - Batch-10';
    $heading = 'Switch case';
    $days = [
        1 => 'Sunday',
        2 => 'Monday',
        3 => 'Tuesday',
        4 => 'Wednesday',
        5 => 'Thuresday',
        6 => 'Friday',
        7 => 'Saturday',
    ];
    $day = $days[$number] ?? 'No Day Found';
    return view('welcome',compact('title', 'heading', 'number', 'day'));
});

Route::get('/loop', function () {
    $title = 'Laravel Learning - Batch-10';
    $heading = 'Foor Loop';
    $days = ['Sunday','Monday','Tuesday','Wednesday','Thuresday','Friday','Saturday'];
    return view('welcome',compact('title', 'heading', 'days'));
});
