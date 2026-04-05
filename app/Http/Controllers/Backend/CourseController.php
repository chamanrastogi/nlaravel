<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\CourseDataTable;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(CourseDataTable $dataTable)
    {
        $data = Course::get();

        return $dataTable->render('backend.course.all_course');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.course.add_course');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Course::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Course Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        return view('backend.course.edit_course', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $course->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Course Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        $notification = [
            'message' => 'Course Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
