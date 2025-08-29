<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('Blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('Blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('blogs.index')
                         ->with('success', 'Blog created successfully.');
    }

    public function edit(Blog $blog)
        {
        return view('Blogs.edit', compact('blog'));
        }

    public function update(Request $request, Blog $blog)
    {
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'link' => 'nullable|url'
    ]);

    $data = $request->all();

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('blogs', 'public');
    }

    $blog->update($data);

    return redirect()->route('blogs.index')
                     ->with('success', 'Blog updated successfully.');
}
    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect()->route('blogs.index')
                         ->with('success', 'Blog deleted successfully.');
    }

    public function show($id)
    {
    $blog = Blog::findOrFail($id);
    return view('blogs.show', compact('blog'));
    }
}
