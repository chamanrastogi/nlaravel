<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\CategoryTranslationDataTable;
use App\Http\Controllers\Controller;
use App\Models\CategoryTranslation;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class CategoryTranslationController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(CategoryTranslationDataTable $dataTable)
    {
        $data = CategoryTranslation::get();

        return $dataTable->render('backend.category_translation.all_category_translation');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.category_translation.add_category_translation');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        CategoryTranslation::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'CategoryTranslation Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CategoryTranslation $category_translation)
    {
        return view('backend.category_translation.edit_category_translation', compact('category_translation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategoryTranslation $category_translation)
    {
        $category_translation->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'CategoryTranslation Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategoryTranslation $category_translation)
    {
        $category_translation->delete();

        $notification = [
            'message' => 'CategoryTranslation Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
