<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\SeriesTranslationDataTable;
use App\Http\Controllers\Controller;
use App\Models\SeriesTranslation;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class SeriesTranslationController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(SeriesTranslationDataTable $dataTable)
    {
        $data = SeriesTranslation::get();

        return $dataTable->render('backend.series_translation.all_series_translation');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.series_translation.add_series_translation');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        SeriesTranslation::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'SeriesTranslation Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SeriesTranslation $series_translation)
    {
        return view('backend.series_translation.edit_series_translation', compact('series_translation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SeriesTranslation $series_translation)
    {
        $series_translation->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'SeriesTranslation Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SeriesTranslation $series_translation)
    {
        $series_translation->delete();

        $notification = [
            'message' => 'SeriesTranslation Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
