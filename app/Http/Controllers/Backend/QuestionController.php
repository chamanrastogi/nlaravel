<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\QuestionDataTable;
use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(QuestionDataTable $dataTable)
    {
        $data = Question::get();

        return $dataTable->render('backend.question.all_question');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.question.add_question');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Question::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Question Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        return view('backend.question.edit_question', compact('question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question)
    {
        $question->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Question Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        $question->delete();

        $notification = [
            'message' => 'Question Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
