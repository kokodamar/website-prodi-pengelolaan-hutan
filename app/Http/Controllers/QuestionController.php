<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ProfanityFilter;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::where('status', 'approved')->latest()->paginate(10);
        return view('forum.index', compact('questions'));
    }

    public function create()
    {
        return view('forum.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'question' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Filter kata kasar
        if (ProfanityFilter::containsProfanity($request->question)) {
            return back()->withErrors(['question' => 'Pertanyaan mengandung kata yang tidak pantas.'])->withInput();
        }

        Question::create([
            'name' => $request->name,
            'email' => $request->email,
            'question' => $request->question,
            'status' => 'pending',
        ]);

        return redirect()->route('forum.index')->with('success', 'Pertanyaan berhasil dikirim dan menunggu konfirmasi admin.');
    }

    public function show(Question $question)
    {
        if ($question->status !== 'approved') {
            abort(404);
        }
        return view('forum.show', compact('question'));
    }


}
