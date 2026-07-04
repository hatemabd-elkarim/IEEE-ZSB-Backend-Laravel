<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $ideas = DB::table('ideas')->get();

    return view('welcome', [
        'greeting' => 'Hello',
        'person' => request('name', 'World'),
        'ideas' => $ideas
    ]);
});


Route::get('/about', function () {
    return view('about');
});


Route::view('/contact', 'contact'); // Route::view(uri, view_file)

Route::view('/idea', 'idea');

Route::post('/idea', function () {
    $idea = request('idea');

    session()->push('ideas', $idea);

    return redirect('/')->with('success', 'Idea submitted successfully!');
});