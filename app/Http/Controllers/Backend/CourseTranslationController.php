<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\CourseTranslationDataTable;
use App\Http\Controllers\Controller;
use App\Models\CourseTranslation;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class CourseTranslationController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(CourseTranslationDataTable $dataTable)
    {
        $data = CourseTranslation::get();

        return $dataTable->render('backend.course_translation.all_course_translation');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.course_translation.add_course_translation');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        CourseTranslation::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'CourseTranslation Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CourseTranslation $course_translation)
    {
        return view('backend.course_translation.edit_course_translation', compact('course_translation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CourseTranslation $course_translation)
    {
        $course_translation->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'CourseTranslation Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CourseTranslation $course_translation)
    {
        $course_translation->delete();

        $notification = [
            'message' => 'CourseTranslation Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
