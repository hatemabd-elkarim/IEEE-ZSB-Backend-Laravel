<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\User;
use App\Http\Requests\IdeaRequest;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ideas = Auth::user()->ideas;
        return view('ideas.index', [
            'ideas' => $ideas,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ideas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IdeaRequest $request)
    {
        /* $request->validate([
            'idea' => ['required', 'min:10', 'max:255']
        ]);
        */
        /** @var \App\Models\User $user */
        
        $user = Auth::user();

        $user->ideas()->create([
            'description' => $request->input('idea'),
        ]);

        return redirect('/ideas')->with('success', 'Idea created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {
        return view('ideas.show', [
            'idea' => $idea
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        return view('ideas.edit', [
            'idea' => $idea
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IdeaRequest $request, Idea $idea)
    {
        $idea->update([
            'description' => $request->input('idea')
        ]);

        return redirect('/ideas/' . $idea->id)->with('success', 'Idea updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        $idea->delete();
        return redirect('/ideas')->with('success', 'Idea deleted successfully!');
    }
}
