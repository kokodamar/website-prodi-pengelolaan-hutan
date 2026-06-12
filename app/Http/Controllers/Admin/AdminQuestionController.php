<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class AdminQuestionController extends Controller
{
    public function index()
    {
        $questions = Question::latest()->paginate(20);
        return view('admin.forum.index', compact('questions'));
    }

    public function approve(Question $question)
    {
        $question->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Pertanyaan berhasil disetujui.');
    }

    public function reject(Question $question)
    {
        $question->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Pertanyaan berhasil ditolak.');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return redirect()->back()->with('success', 'Pertanyaan berhasil dihapus.');
    }

    public function answer(Request $request, Question $question)
    {
        $request->validate([
            'answer' => 'required|string|max:1000',
        ]);

        // Simpan jawaban sebagai komentar admin
        $question->update([
            'answer' => $request->answer,
            'answered_by' => auth()->user()->name,
            'answered_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Jawaban berhasil dikirim.');
    }
}
