<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\TopicDataTable;
use App\Http\Controllers\Controller;
use App\Models\Topic;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(TopicDataTable $dataTable)
    {
        $data = Topic::get();

        return $dataTable->render('backend.topic.all_topic');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.topic.add_topic');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Topic::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Topic Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Topic $topic)
    {
        return view('backend.topic.edit_topic', compact('topic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Topic $topic)
    {
        $topic->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Topic Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Topic $topic)
    {
        $topic->delete();

        $notification = [
            'message' => 'Topic Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
