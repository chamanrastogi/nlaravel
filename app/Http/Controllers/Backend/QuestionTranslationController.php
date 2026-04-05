<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\QuestionTranslationDataTable;
use App\Http\Controllers\Controller;
use App\Models\QuestionTranslation;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class QuestionTranslationController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(QuestionTranslationDataTable $dataTable)
    {
        $data = QuestionTranslation::get();

        return $dataTable->render('backend.question_translation.all_question_translation');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.question_translation.add_question_translation');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        QuestionTranslation::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'QuestionTranslation Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(QuestionTranslation $question_translation)
    {
        return view('backend.question_translation.edit_question_translation', compact('question_translation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, QuestionTranslation $question_translation)
    {
        $question_translation->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'QuestionTranslation Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(QuestionTranslation $question_translation)
    {
        $question_translation->delete();

        $notification = [
            'message' => 'QuestionTranslation Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
