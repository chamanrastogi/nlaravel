<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ImagePresetDataTable;
use App\Http\Controllers\Controller;
use App\Models\ImagePreset;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class ImagePresetController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(ImagePresetDataTable $dataTable)
    {
        return $dataTable->render('backend.image_preset.all_image_pre');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.image_preset.add_image_pre');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:image_presets|max:200',
            'width' => 'required',
            'height' => 'required',
        ]);

        ImagePreset::insert([
            'name' => $request->name,
            'width' => $request->width,
            'height' => $request->height,
            'status' => 1,
        ]);
        $notification = [
            'message' => 'Image Preset Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(ImagePreset $imagePreset)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ImagePreset $imagePreset)
    {
        $image_preset = $imagePreset;

        return view('backend.image_preset.edit_image_pre', compact('image_preset'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ImagePreset $imagePreset)
    {
        // dd($request);
        $validated = $request->validate([
            'name' => 'required|max:200|unique:image_presets,name,'.$imagePreset->id.',id',
            'width' => 'required',
            'height' => 'required',
        ]);

        $imagePreset->update([
            'name' => $request->name,
            'width' => $request->width,
            'height' => $request->height,
        ]);
        $notification = [
            'message' => 'Image Preset Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
