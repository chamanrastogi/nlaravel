<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\QuestionImportLogDataTable;
use App\Http\Controllers\Controller;
use App\Models\QuestionImportLog;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class QuestionImportLogController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(QuestionImportLogDataTable $dataTable)
    {
        $data = QuestionImportLog::get();

        return $dataTable->render('backend.question_import_log.all_question_import_log');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.question_import_log.add_question_import_log');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        QuestionImportLog::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'QuestionImportLog Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(QuestionImportLog $question_import_log)
    {
        return view('backend.question_import_log.edit_question_import_log', compact('question_import_log'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, QuestionImportLog $question_import_log)
    {
        $question_import_log->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'QuestionImportLog Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(QuestionImportLog $question_import_log)
    {
        $question_import_log->delete();

        $notification = [
            'message' => 'QuestionImportLog Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
