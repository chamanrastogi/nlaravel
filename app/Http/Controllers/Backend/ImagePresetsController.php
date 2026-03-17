<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ImagePresetsDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreImagePresetRequest;
use App\Http\Requests\Backend\UpdateImagePresetRequest;
use App\Models\ImagePresets;
use App\Services\ImagePresetService;
use App\Traits\CommonTrait;

class ImagePresetsController extends Controller
{
    use CommonTrait;

    public function __construct(private readonly ImagePresetService $imagePresetService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(ImagePresetsDataTable $dataTable)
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
    public function store(StoreImagePresetRequest $request)
    {
        ImagePresets::query()->create([
            ...$request->validated(),
            'status' => 1,
        ]);

        $this->imagePresetService->forget();

        $notification = [
            'message' => 'Image Preset Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(ImagePresets $imagePreset)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ImagePresets $imagePreset)
    {
        $image_preset = $imagePreset;

        return view('backend.image_preset.edit_image_pre', compact('image_preset'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateImagePresetRequest $request, ImagePresets $imagePreset)
    {
        $imagePreset->update($request->validated());
        $this->imagePresetService->forget();

        $notification = [
            'message' => 'Image Preset Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
