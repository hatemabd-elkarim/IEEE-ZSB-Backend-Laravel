<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\User;
use App\Http\Requests\IdeaRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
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
        Gate::authorize('create', Idea::class); // pass model name, if there is no instance to be passed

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
        Gate::authorize('update', $idea); // authorizing a policy on a model, inside controller function itself or on the route

        // if (! Auth::user()->can('update', $idea)){
        //     return 'unauthorized';
        // }; // another syntax

        return view('ideas.show', [
            'idea' => $idea
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        Gate::authorize('update', $idea);
        return view('ideas.edit', [
            'idea' => $idea
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IdeaRequest $request, Idea $idea)
    {
        Gate::authorize('update', $idea);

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
        Gate::authorize('update', $idea);
        
        $idea->delete();
        return redirect('/ideas')->with('success', 'Idea deleted successfully!');
    }
}
