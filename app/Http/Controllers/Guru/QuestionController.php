<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreQuestionRequest;
use App\Http\Requests\Guru\UpdateQuestionRequest;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function create(Quiz $quiz): View
    {
        return view('guru.questions.create', compact('quiz'));
    }

    public function store(StoreQuestionRequest $request, Quiz $quiz): RedirectResponse
    {
        $quiz->questions()->create($request->validated());

        return redirect()->route('guru.quizzes.show', $quiz)
            ->with('success', 'Soal berhasil ditambahkan ke kuis.');
    }

    public function show(Quiz $quiz, Question $question): View
    {
        $this->ensureBelongsToQuiz($quiz, $question);

        return view('guru.questions.show', compact('quiz', 'question'));
    }

    public function edit(Quiz $quiz, Question $question): View
    {
        $this->ensureBelongsToQuiz($quiz, $question);

        return view('guru.questions.edit', compact('quiz', 'question'));
    }

    public function update(UpdateQuestionRequest $request, Quiz $quiz, Question $question): RedirectResponse
    {
        $this->ensureBelongsToQuiz($quiz, $question);
        $question->update($request->validated());

        return redirect()->route('guru.quizzes.show', $quiz)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz, Question $question): RedirectResponse
    {
        $this->ensureBelongsToQuiz($quiz, $question);
        $question->delete();

        return redirect()->route('guru.quizzes.show', $quiz)
            ->with('success', 'Soal berhasil dihapus.');
    }

    private function ensureBelongsToQuiz(Quiz $quiz, Question $question): void
    {
        if ((int) $question->quiz_id !== (int) $quiz->id) {
            abort(404);
        }
    }
}
