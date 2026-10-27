<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{


    // Create quiz + load categories model for select options.
    public function create()
    {
        $categories = Category::all();

        return view('quizzes.create', ['categories' => $categories]);
    }

    public function store(Request $request)
    {

        // Validate before submitting.
        $validated = $request->validate([
            // $creator_id = Auth::user()->id,
            'title' => 'required|max:255',
            'difficulity' => 'required',
        ]);
  
        Quiz::create($validated);
    }


}
