<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{

        public function index()
    {
        $quiz = Quiz::with('category')->get();
         return view('quizzes.index', ['quizzes' => $quiz]);
    }
       
    // Create quiz + load categories model for select options.
    public function create()
    {
        $categories = Category::all();

        return view('quizzes.create', ['categories' => $categories]);
    }

    public function store(Request $request)
    {

        // Validate before submitting (only what the user fills in).
        $validated = $request->validate([
            'title' => 'required|max:255',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'category_id' => 'required|exists:categories,id',
        ]);
  
        // Data the server knows and not from the form.
        $validated['creator_id'] = Auth::id();

        Quiz::create($validated);

        return redirect()->route('dashboard');
    }


}
