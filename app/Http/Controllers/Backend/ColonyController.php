<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Colony;
use Illuminate\Http\Request;

class ColonyController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $colony = Colony::all();

        return view('backend.colony.all_colony', compact('colony'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.colony.add_colony');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:200',
        ]);

        Colony::insert([
            'name' => $request->name,
            'status' => 0,
        ]);
        $notification = [
            'message' => 'Colony Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(Colony $colony)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Colony $colony)
    {
       return view('backend.colony.edit_colony', compact('colony'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Colony $colony)
    {
        $validated = $request->validate([
            'name' => 'required|max:200',
        ]);

        $colony->update([
            'name' => $request->name           
        ]);
        $notification = [
            'message' => 'Colony Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

   
}
