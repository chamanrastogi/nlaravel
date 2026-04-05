<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\SeriesDataTable;
use App\Http\Controllers\Controller;
use App\Models\Series;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class SeriesController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(SeriesDataTable $dataTable)
    {
        $data = Series::get();

        return $dataTable->render('backend.series.all_series');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.series.add_series');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Series::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Series Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Series $series)
    {
        return view('backend.series.edit_series', compact('series'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Series $series)
    {
        $series->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Series Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Series $series)
    {
        $series->delete();

        $notification = [
            'message' => 'Series Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
