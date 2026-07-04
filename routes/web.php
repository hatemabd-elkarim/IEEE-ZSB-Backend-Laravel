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


Route::get('/ideas/{idea}', function (Idea $idea) {
    return view('ideas.show', [
        'idea' => $idea
    ]);
});

Route::get('/ideas/{idea}/edit', function (Idea $idea) {
    return view('ideas.edit', [
        'idea' => $idea
    ]);
});

Route::patch('/ideas/{idea}', function (Idea $idea) {
    $idea->update([
        'description' => request('idea')
    ]);

    return redirect('/ideas/' . $idea->id)->with('success', 'Idea updated successfully!');
});

Route::delete('/ideas/{idea}', function (Idea $idea) {
    $idea->delete();

    return redirect('/ideas')->with('success', 'Idea deleted successfully!');
});