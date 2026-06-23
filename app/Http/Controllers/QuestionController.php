<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Contracts\View\View;

class QuestionController extends Controller
{
    public function display(): View
    {
        $questions = Question::with('category')->get();

        return view('home', ['questions' => $questions]);
    }
}
