<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\UserAnswerDataTable;
use App\Http\Controllers\Controller;
use App\Models\UserAnswer;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class UserAnswerController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(UserAnswerDataTable $dataTable)
    {
        $data = UserAnswer::get();

        return $dataTable->render('backend.user_answer.all_user_answer');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.user_answer.add_user_answer');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        UserAnswer::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'UserAnswer Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserAnswer $user_answer)
    {
        return view('backend.user_answer.edit_user_answer', compact('user_answer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UserAnswer $user_answer)
    {
        $user_answer->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'UserAnswer Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserAnswer $user_answer)
    {
        $user_answer->delete();

        $notification = [
            'message' => 'UserAnswer Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
