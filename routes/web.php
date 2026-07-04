<?php

use App\Models\Idea;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // $ideas = Idea::all();
    // $ideas = Idea::where('state', 'complete')->get();
    $ideas = Idea::query()
        ->when(request('state'), function ($query, $state) {
            $query->where('state', $state);
        })
        ->get();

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

    Idea::create([
        'description' => $idea,
    ]);

    return redirect('/')->with('success', 'Idea submitted successfully!');
});
