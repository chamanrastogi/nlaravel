<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ImagePresetsDataTable;
use App\Http\Controllers\Controller;
use App\Models\ImagePresets;

use Illuminate\Http\Request;

class ImagePresetsController extends Controller
{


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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:image_presets|max:200',
            'width' => 'required',
            'height' => 'required',
        ]);

        ImagePresets::insert([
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
    public function update(Request $request, ImagePresets $imagePreset)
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

     public function StatusUpdate(Request $request)
    {
        $modelClass = ImagePresets::class;
        $table = $modelClass::find($request->id);
        $table->update([
            'status' => ($table->status == 1) ? 0 : 1,
        ]);

        return ($table->status == 0) ? 'active' : 'deactive';
    }

    public function delete(Request $request)
    {

        $modelClass = ImagePresets::class;
        if (is_array($request->id)) {
            $table = $modelClass::whereIn('id', $request->id);
        } else {
            $table = $modelClass::find($request->id);
        }
        $table->delete();
        $notification = [
            'message' => ''.ucfirst($request->table).' Record Deleted successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
