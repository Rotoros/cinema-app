<?php

use Illuminate\Support\Facades\Route;
use App\Models\Movie;

Route::get('/', function () {

    $movies = Movie::all();

    return view('movies', compact('movies'));
});