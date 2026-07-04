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


// index
Route::view('/ideas', 'ideas.index', [
    'ideas' => Idea::all()
]);

// create
Route::view('/ideas/create', 'ideas.create');

// store

Route::post('/ideas', function () {
    $idea = request('idea');

    Idea::create([
        'description' => $idea,
    ]);

    return redirect('/ideas')->with('success', 'Idea submitted successfully!');
});

// show
Route::get('/ideas/{idea}', function (Idea $idea) {
    return view('ideas.show', [
        'idea' => $idea
    ]);
});

// edit
Route::get('/ideas/{idea}/edit', function (Idea $idea) {
    return view('ideas.edit', [
        'idea' => $idea
    ]);
});

// update
Route::patch('/ideas/{idea}', function (Idea $idea) {
    $idea->update([
        'description' => request('idea')
    ]);

    return redirect('/ideas/' . $idea->id)->with('success', 'Idea updated successfully!');
});

// delete
Route::delete('/ideas/{idea}', function (Idea $idea) {
    $idea->delete();

    return redirect('/ideas')->with('success', 'Idea deleted successfully!');
});