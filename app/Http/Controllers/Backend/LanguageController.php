<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\LanguageDataTable;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(LanguageDataTable $dataTable)
    {
        $data = Language::get();

        return $dataTable->render('backend.language.all_language');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.language.add_language');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Language::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Language Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Language $language)
    {
        return view('backend.language.edit_language', compact('language'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Language $language)
    {
        $language->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Language Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Language $language)
    {
        $language->delete();

        $notification = [
            'message' => 'Language Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
