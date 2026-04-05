<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\TopicTranslationDataTable;
use App\Http\Controllers\Controller;
use App\Models\TopicTranslation;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class TopicTranslationController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(TopicTranslationDataTable $dataTable)
    {
        $data = TopicTranslation::get();

        return $dataTable->render('backend.topic_translation.all_topic_translation');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.topic_translation.add_topic_translation');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        TopicTranslation::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'TopicTranslation Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TopicTranslation $topic_translation)
    {
        return view('backend.topic_translation.edit_topic_translation', compact('topic_translation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TopicTranslation $topic_translation)
    {
        $topic_translation->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'TopicTranslation Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TopicTranslation $topic_translation)
    {
        $topic_translation->delete();

        $notification = [
            'message' => 'TopicTranslation Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
