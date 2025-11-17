<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController
{
    public function list(Request $request)
    {
        $search = $request->input('search');
        $teams = Team::when($search, function ($query, $search) {
            return $query->where('title', 'like', '%' . $search . '%')
                ->orWhere('sub_title', 'like', '%' . $search . '%');
        })->get();

        return view('backend.components.teams_list', compact('teams', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.components.teams_create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'twitter' => 'required|url|max:255',
            'facebook' => 'required|url|max:255',
            'linkedin' => 'required|url|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'title.required' => 'The title field is required.',
            'sub_title.required' => 'The sub title field is required.',
            'twitter.required' => 'The Twitter URL is required.',
            'twitter.url' => 'The Twitter URL must be a valid URL.',
            'facebook.required' => 'The Facebook URL is required.',
            'facebook.url' => 'The Facebook URL must be a valid URL.',
            'linkedin.required' => 'The LinkedIn URL is required.',
            'linkedin.url' => 'The LinkedIn URL must be a valid URL.',
            'image.required' => 'The image field is required.',
            'image.image' => 'The file must be an image.',
            'image.max' => 'The image must not be greater than 2MB.',
        ]);

        // Create new Team
        $team = new Team;
        $team->title = $request->title;
        $team->sub_title = $request->sub_title;
        $team->twitter = $request->twitter;
        $team->facebook = $request->facebook;
        $team->linkedin = $request->linkedin;

        // Image Upload
        if ($request->hasFile('image')) {
            // Ensure img directory exists
            $imgDir = public_path('img');
            if (!file_exists($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            
            $img_file = $request->file('image');
            $img_name = time() . '_team.' . $img_file->getClientOriginalExtension();
            $img_file->move($imgDir, $img_name);
            $team->image = 'img/' . $img_name;
        }

        // Save
        $team->save();

        return redirect()->route('admin.teams.list')
            ->with('success', 'Team member created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $teams = Team::findOrFail($id);
        return view('backend.components.teams_edit', compact('teams'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $teams = Team::findOrFail($id);

        $teams->title = $request->title;
        $teams->sub_title = $request->sub_title;
        $teams->twitter = $request->twitter;
        $teams->facebook = $request->facebook;
        $teams->linkedin = $request->linkedin;

        // Image Update
        if ($request->hasFile('image')) {
            // Delete old image
            if ($teams->image && file_exists(public_path($teams->image))) {
                unlink(public_path($teams->image));
            }
            
            // Ensure img directory exists
            $imgDir = public_path('img');
            if (!file_exists($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            
            $img_file = $request->file('image');
            $img_name = time() . '_team.' . $img_file->getClientOriginalExtension();
            $img_file->move($imgDir, $img_name);
            $teams->image = 'img/' . $img_name;
        }

        $teams->save();

        return redirect()->route('admin.teams.list')
            ->with('success', 'Team member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $teams = Team::findOrFail($id);

        if ($teams->image && file_exists(public_path($teams->image))) {
            unlink(public_path($teams->image));
        }

        $teams->delete();

        return redirect()->route('admin.teams.list')
            ->with('success', 'Team deleted!');
    }
}
