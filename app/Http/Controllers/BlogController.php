<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(){
        $data = Blog::get();
        return view('blog.index', compact('data'));
    }

    public function create()
    {   
        return view('blog.create');
    }

    public function store(Request $request)
    {   
        $us = new Blog;
        $us->title = $request->title;
        $us->description = $request->description;
        
        if ($request->hasfile('image')) {
            $extension       = $request->file('image')->getClientOriginalExtension();
            $fileNameToStore = time().".".$extension;
            $path            = public_path('uploads/blog');
            $request->file('image')->move($path, $fileNameToStore);

            $us->image = $fileNameToStore;
            $us->save();
            return response()->json(['success' => 'Blog added successfully.']);
        } else {
            $us->save();
            return response()->json(['success' => 'Blog added successfully.']);
        }
    }

    public function show($id)
    {
        $data = Blog::where('id', $id)->first();
        return view('blog.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $us = Blog::where('id', $id)->first();
        $us->title = $request->title;
        $us->description = $request->description;

        if ($request->hasfile('image')) {
            $extension       = $request->file('image')->getClientOriginalExtension();
            $fileNameToStore = time().".".$extension;
            $path            = public_path('uploads/blog');
            $request->file('image')->move($path, $fileNameToStore);

            $us->image = $fileNameToStore;
        }
        $us->save();
        return response()->json(['success' => 'Blog updated successfully.']);
    }

    public function destroy($id)
    {
        $data = Blog::where('id', $id)->delete();
        return redirect('blog')->with('success', 'Delete Data Success.!');
    }
}

