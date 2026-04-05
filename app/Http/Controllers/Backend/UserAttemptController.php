<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\UserAttemptDataTable;
use App\Http\Controllers\Controller;
use App\Models\UserAttempt;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class UserAttemptController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(UserAttemptDataTable $dataTable)
    {
        $data = UserAttempt::get();

        return $dataTable->render('backend.user_attempt.all_user_attempt');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.user_attempt.add_user_attempt');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        UserAttempt::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'UserAttempt Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserAttempt $user_attempt)
    {
        return view('backend.user_attempt.edit_user_attempt', compact('user_attempt'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UserAttempt $user_attempt)
    {
        $user_attempt->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'UserAttempt Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserAttempt $user_attempt)
    {
        $user_attempt->delete();

        $notification = [
            'message' => 'UserAttempt Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
