<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController
{
    public function list(Request $request)
    {
        $search = $request->input('search');
        $portfolios = Portfolio::when($search, function ($query, $search) {
            return $query->where('title', 'like', '%' . $search . '%')
                ->orWhere('sub_title', 'like', '%' . $search . '%');
        })->get();
        return view('backend.components.portfolios_list', compact('portfolios', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.components.portfolios_create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'description' => 'required|string',
            'client' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'big_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'small_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ], [
            'title.required' => 'The title field is required.',
            'sub_title.required' => 'The sub title field is required.',
            'description.required' => 'The description field is required.',
            'client.required' => 'The client field is required.',
            'category.required' => 'The category field is required.',
            'big_image.image' => 'The big image must be an image file.',
            'big_image.max' => 'The big image must not be greater than 2MB.',
            'small_image.image' => 'The small image must be an image file.',
            'small_image.max' => 'The small image must not be greater than 1MB.',
        ]);

        $portfolio = new Portfolio;
        $portfolio->title = $request->title;
        $portfolio->sub_title = $request->sub_title;
        $portfolio->description = $request->description;
        $portfolio->client = $request->client;
        $portfolio->category = $request->category;

        // Big Image Upload
        if ($request->hasFile('big_image')) {
            // Delete old image if exists
            if ($portfolio->big_image && file_exists(public_path($portfolio->big_image))) {
                unlink(public_path($portfolio->big_image));
            }
            
            // Ensure img directory exists
            $imgDir = public_path('img');
            if (!file_exists($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            
            $img_file = $request->file('big_image');
            $img_name = time() . '_big.' . $img_file->getClientOriginalExtension();
            $img_file->move($imgDir, $img_name);
            $portfolio->big_image = 'img/' . $img_name;
        }

        // Small Image Upload
        if ($request->hasFile('small_image')) {
            // Delete old image if exists
            if ($portfolio->small_image && file_exists(public_path($portfolio->small_image))) {
                unlink(public_path($portfolio->small_image));
            }
            
            // Ensure img directory exists
            $imgDir = public_path('img');
            if (!file_exists($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            
            $img_file = $request->file('small_image');
            $img_name = time() . '_small.' . $img_file->getClientOriginalExtension();
            $img_file->move($imgDir, $img_name);
            $portfolio->small_image = 'img/' . $img_name;
        }

        $portfolio->save();

        return redirect()->route('admin.portfolios.list')->with('success', 'Portfolio created successfully.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $portfolios = Portfolio::findOrFail($id);
        return view('backend.components.portfolios_edit', compact('portfolios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);

        $portfolio->title = $request->title;
        $portfolio->sub_title = $request->sub_title;
        $portfolio->description = $request->description;
        $portfolio->client = $request->client;
        $portfolio->category = $request->category;

        // Big Image Update
        if ($request->hasFile('big_image')) {
            if ($portfolio->big_image && file_exists(public_path($portfolio->big_image))) {
                unlink(public_path($portfolio->big_image));
            }
            
            // Ensure img directory exists
            $imgDir = public_path('img');
            if (!file_exists($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            
            $img_file = $request->file('big_image');
            $img_name = time() . '_big.' . $img_file->getClientOriginalExtension();
            $img_file->move($imgDir, $img_name);
            $portfolio->big_image = 'img/' . $img_name;
        }

        // Small Image Update
        if ($request->hasFile('small_image')) {
            if ($portfolio->small_image && file_exists(public_path($portfolio->small_image))) {
                unlink(public_path($portfolio->small_image));
            }
            
            // Ensure img directory exists
            $imgDir = public_path('img');
            if (!file_exists($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            
            $img_file = $request->file('small_image');
            $img_name = time() . '_small.' . $img_file->getClientOriginalExtension();
            $img_file->move($imgDir, $img_name);
            $portfolio->small_image = 'img/' . $img_name;
        }

        $portfolio->save();

        return redirect()->route('admin.portfolios.list')->with('success', 'Portfolio updated successfully.');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $portfolio = Portfolio::findOrFail($id);

        if ($portfolio->big_image && file_exists(public_path($portfolio->big_image))) {
            unlink(public_path($portfolio->big_image));
        }
        if ($portfolio->small_image && file_exists(public_path($portfolio->small_image))) {
            unlink(public_path($portfolio->small_image));
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolios.list')->with('success', 'Portfolio deleted!');
    }
}
