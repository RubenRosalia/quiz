<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;

class QuestionController extends Controller
{
    // Show form.
    public function create(Quiz $quiz) {
        return view('question.create', ['quiz' => $quiz]);
    }

    // Save the question + answers.
    public function store(Request $request, Quiz $quiz) {
        $validated = $request-> validate( [
            'question' => 'required|max:255',
            'option'=> 'required|array|size:4',
            'option.*' => 'required|max:255',
            'correct' => 'required|in:0,1,2,3',
        ]);
        
        // Create the question for this quiz.
        $question = $quiz->questions()->create([
            'question' => $validated['question'],
        ]);

        // Create the 4 answer options for this question.
        foreach($validated['options'] as $index => $option) {
            $question->answers()->create([
                'option' => $option,
                'is_correct' => $index == $validated['correct'],
            ]);

            return redirect()->route('questions.create', $quiz)->with('status', 'Question added!');
            
        }
    }
}
