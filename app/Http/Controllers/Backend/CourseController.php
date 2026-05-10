<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\CourseDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\ImagePresets;
use App\Traits\CommonTrait;
use App\Traits\ImageGenTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    use CommonTrait, ImageGenTrait;
    public $path = 'upload/courses/thumbnail/';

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
        $categoies_list = Category::where('status', true)->pluck('name', 'id');
        return view('backend.course.add_course', compact('categoies_list'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'mimes:jpeg,jpg,png|max:5048',

        ]);
        $save_url = '';
        if ($request->hasFile('image')) {
            $save_url = $this->imageGenrator(
                $request->file('image'),
                $this->image_preset_main,
                $this->image_preset,
                $this->path
            );
        }

        Course::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'slug' => Str::slug($request->name),
            'image' => $save_url,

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
        $categoies_list = Category::where('status', true)->pluck('name', 'id');
        return view('backend.course.edit_course', compact('course', 'categoies_list'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {

        $validated = $request->validate([
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'mimes:jpeg,jpg,png|max:5048',

        ]);
        if ($request->hasFile('image')) {
            $this->deleteCourseImages($course->image);
            $save_url = $this->imageGenrator(
                $request->file('image'),
                $this->image_preset_main,
                $this->image_preset,
                $this->path
            );
        } else {
            $save_url = $course->image;
        }
        $course->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'image' => $save_url,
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
        $this->deleteCourseImages($course->image);

        $notification = [
            'message' => 'Course Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    protected function deleteCourseImages($imagePath)
    {
        if (! $imagePath) {
            return;
        }
        $img = explode('.', $imagePath);
        if (count($img) < 2) {
            return;
        }
        $presets = $this->image_preset;
        $paths = [
            public_path($imagePath),
            public_path($img[0] . '_' . $presets[0]->name . '.' . $img[1] ?? ''),
            public_path($img[0] . '_' . $presets[1]->name . '.' . $img[1] ?? ''),
            public_path($img[0] . '_thumb.' . $img[1] ?? ''),
            public_path($img[0] . '_course_image_front.' . $img[1] ?? ''),
            public_path($img[0] . '_course_image_large.' . $img[1] ?? ''),
        ];
        foreach ($paths as $path) {
            if ($path && file_exists($path)) {
                @unlink($path);
            }
        }
    }
}
