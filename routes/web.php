<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'greeting' => 'Hello',
        'person' => request('name', 'World')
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