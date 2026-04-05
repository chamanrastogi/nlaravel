<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\EnrollmentDataTable;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(EnrollmentDataTable $dataTable)
    {
        $data = Enrollment::get();

        return $dataTable->render('backend.enrollment.all_enrollment');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.enrollment.add_enrollment');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Enrollment::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Enrollment Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enrollment $enrollment)
    {
        return view('backend.enrollment.edit_enrollment', compact('enrollment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        $enrollment->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Enrollment Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        $notification = [
            'message' => 'Enrollment Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
