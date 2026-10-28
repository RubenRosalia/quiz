<?php

namespace App\Http\Controllers;

use App\Models\Category;
// use App\Models\Quiz;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function index () {
        $category = Category::all();
        return view('categories.index', ['categories' => $category]);
    }

    // Show the create category form.
    public function create()
    {
        return view('categories.create');
    }


    // Show data for requested category + the questions.
        public function show(Category $category)
    {
        return view('categories.show', ['category' => $category]);
    }

    public function store(Request $request)
    {

        // // Validate before submitting.
        $validated = $request->validate([
            'title' => 'required|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Save the image in storage/app/public/categories.
        $validated['thumbnail'] = $request->file('thumbnail')->store('categories', 'public');

        Category::create($validated);

        return redirect()->route('dashboard');
    }
}
