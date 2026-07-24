<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\CategoryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ImagePresets;
use App\Traits\CommonTrait;
use App\Traits\ImageGenTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    use CommonTrait, ImageGenTrait;

    public string $path = 'upload/category/thumbnail/';

    public $image_preset;

    public $image_preset_main;

    public function __construct()
    {
        $this->image_preset = ImagePresets::whereIn('id', [4, 12])->get();
        $this->image_preset_main = ImagePresets::find(14);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(CategoryDataTable $dataTable)
    {
        return $this->executeWithNotification(
            function () use ($dataTable) {
                return $dataTable->render('backend.category.all_category');
            },
            '',
            'Failed to load categories.'
        );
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
        $request->validate([
            'name' => 'required|unique:categories,name|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:5048',
        ]);

        return $this->executeWithNotification(
            function () use ($request) {

                $save_url = '';

                if ($request->hasFile('image')) {
                    $save_url = $this->imageGenrator(
                        $request->file('image'),
                        $this->image_preset_main,
                        $this->image_preset,
                        $this->path
                    );
                }

                Category::create([
                    'name' => $request->name,
                    'slug' => $this->generateUniqueSlug($request->name),
                    'image' => $save_url,
                ]);
            },
            'Category Added Successfully',
            'Failed to add category.'
        );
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
        $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id . '|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:5048',
        ]);

        return $this->executeWithNotification(
            function () use ($request, $category) {

                $save_url = $category->image;

                if ($request->hasFile('image')) {

                    // Delete old images
                    $this->deleteCategoryImages($category->image);

                    $save_url = $this->imageGenrator(
                        $request->file('image'),
                        $this->image_preset_main,
                        $this->image_preset,
                        $this->path
                    );
                }

                $category->update([
                    'name' => $request->name,
                    'slug' => $this->generateUniqueSlug(
                        $request->name,
                        $category->id
                    ),
                    'image' => $save_url,
                ]);
            },
            'Category Updated Successfully',
            'Failed to update category.'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        return $this->executeWithNotification(
            function () use ($category) {

                $this->deleteCategoryImages($category->image);

                $category->delete();
            },
            'Category Deleted Successfully',
            'Failed to delete category.'
        );
    }

    /**
     * Delete category images.
     */
    protected function deleteCategoryImages($imagePath): void
    {
        if (! $imagePath) {
            return;
        }

        $extension = pathinfo($imagePath, PATHINFO_EXTENSION);
        $filename = pathinfo($imagePath, PATHINFO_FILENAME);

        $presets = $this->image_preset;

        $paths = [
            public_path($imagePath),
            public_path($filename . '_' . ($presets[0]->name ?? '') . '.' . $extension),
            public_path($filename . '_' . ($presets[1]->name ?? '') . '.' . $extension),
            public_path($filename . '_thumb.' . $extension),
        ];

        foreach ($paths as $path) {
            if ($path && file_exists($path)) {
                @unlink($path);
            }
        }
    }

    /**
     * Generate unique slug.
     */
    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);

        $originalSlug = $slug;

        $count = 1;

        while (
            Category::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
}
