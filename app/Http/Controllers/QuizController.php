<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function create() {
        $categories = Category::all();

        return view('quizzes.create', ['categories' => $categories]);
    
    }

    public function store(Request $request) {
        dump($request->all());
    }
}
