<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Validation\ValidatesRequests;
use App\Models\Main;
use Illuminate\Http\Request;

class MainController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $main = Main::first();
        return view('backend.components.main', compact('main'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.components.dashboard');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'sub_title' => 'required|string',
            'bc_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'resume' => 'nullable|mimes:pdf|max:10000',
        ], [
            'title.required' => 'The title field is required.',
            'sub_title.required' => 'The sub title field is required.',
            'bc_img.image' => 'The background image must be an image file.',
            'bc_img.max' => 'The background image must not be greater than 2MB.',
            'resume.mimes' => 'The resume must be a PDF file.',
            'resume.max' => 'The resume must not be greater than 10MB.',
        ]);

        $main = Main::first();

        if (!$main) {
            $main = new Main();
        }

        $main->title = $request->title;
        $main->sub_title = $request->sub_title;

        if ($request->hasFile('bc_img')) {
            // Ensure img directory exists
            $imgDir = public_path('img');
            if (!file_exists($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            
            $img_file = $request->file('bc_img');
            $img_name = 'bc_img.' . $img_file->getClientOriginalExtension();
            $img_file->move($imgDir, $img_name); 
            $main->bc_img = 'img/' . $img_name;
        }

        if ($request->hasFile('resume')) {
            // Ensure pdf directory exists
            $pdfDir = public_path('pdf');
            if (!file_exists($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
            
            $pdf_file = $request->file('resume');
            $pdf_name = 'resume.' . $pdf_file->getClientOriginalExtension();
            $pdf_file->move($pdfDir, $pdf_name); 
            $main->resume = 'pdf/' . $pdf_name;
        }

        $main->save();

        return redirect()->route('admin.main')->with('success', 'Main information created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Main $main)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Main $main)
    {
        return view('backend.components.edit_main', compact('main'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Main $main)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'sub_title' => 'required|string',
            'bc_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'resume' => 'nullable|mimes:pdf|max:10000',
        ], [
            'title.required' => 'The title field is required.',
            'sub_title.required' => 'The sub title field is required.',
            'bc_img.image' => 'The background image must be an image file.',
            'bc_img.max' => 'The background image must not be greater than 2MB.',
            'resume.mimes' => 'The resume must be a PDF file.',
            'resume.max' => 'The resume must not be greater than 10MB.',
        ]);

        $main->title = $request->title;
        $main->sub_title = $request->sub_title;

        if ($request->hasFile('bc_img')) {
            if ($main->bc_img && file_exists(public_path($main->bc_img))) {
                unlink(public_path($main->bc_img));
            }
            
            // Ensure img directory exists
            $imgDir = public_path('img');
            if (!file_exists($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            
            $img_file = $request->file('bc_img');
            $img_name = 'bc_img.' . $img_file->getClientOriginalExtension();
            $img_file->move($imgDir, $img_name); 
            $main->bc_img = 'img/' . $img_name;
        }

        if ($request->hasFile('resume')) {
            if ($main->resume && file_exists(public_path($main->resume))) {
                unlink(public_path($main->resume));
            }
            
            // Ensure pdf directory exists
            $pdfDir = public_path('pdf');
            if (!file_exists($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
            
            $pdf_file = $request->file('resume');
            $pdf_name = 'resume.' . $pdf_file->getClientOriginalExtension();
            $pdf_file->move($pdfDir, $pdf_name); 
            $main->resume = 'pdf/' . $pdf_name;
        }

        $main->save();

        return redirect()->route('admin.main')->with('success', 'Main information updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Main $main)
    {
        if ($main->bc_img && file_exists(public_path($main->bc_img))) {
            unlink(public_path($main->bc_img));
        }
        if ($main->resume && file_exists(public_path($main->resume))) {
            unlink(public_path($main->resume));
        }
        
        $main->delete();
        
        return redirect()->route('admin.main')->with('success', 'Main information deleted successfully.');
    }
}
