<?php

use App\Models\Idea;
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

Route::view('/ideas', 'ideas.index', [
    'ideas' => Idea::all()
]);

Route::post('/ideas', function () {
    $idea = request('idea');

    Idea::create([
        'description' => $idea,
    ]);

    return redirect('/ideas')->with('success', 'Idea submitted successfully!');
});


Route::get('/ideas/{id}', function ($id) {
    $idea = Idea::findOrFail($id);
    
    return view('ideas.show', [
        'idea' => $idea
    ]);
});