<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\CategoryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(CategoryDataTable $dataTable)
    {
        $data = Category::get();

        return $dataTable->render('backend.category.all_category');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.category.add_category');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|unique:categories,slug',
            'image' => 'nullable|string',
            'status' => 'boolean',
            'translations' => 'required|array',
            'translations.*.name' => 'required|string',
            'translations.*.description' => 'nullable|string',
        ]);

        $category = Category::create([
            'slug' => $request->slug,
            'image' => $request->image,
            'status' => $request->status ?? true,
        ]);

        // Save translations
        foreach ($request->translations as $locale => $translation) {
            $category->translations()->create([
                'locale' => $locale,
                'name' => $translation['name'],
                'description' => $translation['description'],
            ]);
        }

        $notification = [
            'message' => 'Category Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('backend.category.edit_category', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'slug' => 'required|unique:categories,slug,'.$category->id,
            'image' => 'nullable|string',
            'status' => 'boolean',
            'translations' => 'required|array',
            'translations.*.name' => 'required|string',
            'translations.*.description' => 'nullable|string',
        ]);

        $category->update([
            'slug' => $request->slug,
            'image' => $request->image,
            'status' => $request->status ?? true,
        ]);

        // Update translations
        foreach ($request->translations as $locale => $translation) {
            $category->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'name' => $translation['name'],
                    'description' => $translation['description'],
                ]
            );
        }

        $notification = [
            'message' => 'Category Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        $notification = [
            'message' => 'Category Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
