<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\SeriesDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Series;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SeriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(SeriesDataTable $dataTable)
    {
        return $dataTable->render('backend.series.all_series');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status', true)->pluck('name', 'id');

        $courses = Course::where('status', true)->pluck('name', 'id');

        return view('backend.series.add_series', compact('categories', 'courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'course_id' => 'required',
            'name' => 'required|unique:series|max:200',
            'price' => 'required|numeric|min:0',
            'starts_at' => 'required',
            'ends_at' => 'required',
        ]);

        Series::create([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'course_id'  => $request->course_id,
            'price'      => $request->price ?? 0,
            'sale_price' => $request->sale_price ?? 0,
            'is_free'    => $request->is_free ?? 0,
            'status'     => $request->status ?? 1,
            'starts_at'  => $request->starts_at,
            'ends_at'    => $request->ends_at,
        ]);

        return redirect()->back()->with([
            'message' => 'Series Added Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Series $series)
    {
        $categories = Category::where('status', true)->pluck('name', 'id');

        $courses = Course::where('status', true)->pluck('name', 'id');

        return view('backend.series.edit_series', compact('series', 'categories', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Series $series)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'price' => 'required|numeric|min:0',
            'starts_at' => 'required',
            'ends_at' => 'required',
        ]);

        $series->update([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'course_id'  => $request->course_id,
            'price'      => $request->price ?? 0,
            'sale_price' => $request->sale_price ?? 0,
            'is_free'    => $request->is_free ?? 0,
            'status'     => $request->status ?? 1,
            'starts_at'  => $request->starts_at,
            'ends_at'    => $request->ends_at,
        ]);

        return redirect()->back()->with([
            'message' => 'Series Updated Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Series $series)
    {
        $series->delete();

        return redirect()->back()->with([
            'message' => 'Series Deleted Successfully',
            'alert-type' => 'success',
        ]);
    }
     public function ajaxCourses(Request $request)
    {
        $option = '';
        $category_id = $request->category_id;
        $courses = Course::where('status', true)->where('category_id', $category_id)->get();
        $option .= '<option value="">-Select Courses-</option>';
        foreach ($courses as $cor) {
            $option .= '<option value="' . $cor->id . '">' . $cor->name . '</option>';
        }
        return $option;
    }
}
