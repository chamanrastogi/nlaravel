<?php

namespace App\Traits;

use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

trait CommonTrait
{
    protected $image_preset = [];

    public function StatusUpdate(Request $request)
    {
        $modelName = Str::studly(Str::singular($request->table));
        $modelClass = 'App\\Models\\' . (($modelName));
        $table = $modelClass::find($request->id);
        $table->update([
            'status' => ($table->status == 1) ? 0 : 1,
        ]);

        return ($table->status == 0) ? 'active' : 'deactive';
    }

    public function delete(Request $request)
    {

        $modelName = Str::studly(Str::singular($request->table));
        $modelClass = 'App\\Models\\' . (($modelName));
        if (is_array($request->id)) {
            $table = $modelClass::whereIn('id', $request->id);
        } else {
            $table = $modelClass::find($request->id);
        }
        $table->delete();
        $notification = [
            'message' => '' . ucfirst($request->table) . ' Record Deleted successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function deletewithImage(Request $request)
    {
        $modelName = Str::studly(Str::singular($request->table));
        $modelClass = "App\\Models\\{$modelName}";

        if (!class_exists($modelClass)) {
            return back()->with([
                'message' => 'Invalid model.',
                'alert-type' => 'error',
            ]);
        }

        $ids = is_array($request->id) ? $request->id : [$request->id];

        $records = $modelClass::whereIn('id', $ids)->get();

        foreach ($records as $record) {

            // Delete image if exists
            if (!empty($record->image)) {

                $imagePath = public_path($record->image);

                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }
            }

            $record->delete();
        }

        return back()->with([
            'message' => ucfirst($request->table) . ' deleted successfully.',
            'alert-type' => 'success',
        ]);
    }


    public function deletewithPhoto(Request $request)
    {
        $modelName = Str::studly(Str::singular($request->table));
        $modelClass = "App\\Models\\{$modelName}";

        if (!class_exists($modelClass)) {
            return back()->with([
                'message' => 'Invalid model.',
                'alert-type' => 'error',
            ]);
        }

        $ids = is_array($request->id) ? $request->id : [$request->id];

        $records = $modelClass::whereIn('id', $ids)->get();

        foreach ($records as $record) {

            // Delete photo if exists
            if (!empty($record->photo)) {

                $photoPath = public_path($record->photo);

                if (File::exists($photoPath)) {
                    File::delete($photoPath);
                }
            }

            $record->delete();
        }

        return back()->with([
            'message' => ucfirst($request->table) . ' deleted successfully.',
            'alert-type' => 'success',
        ]);
    }

    public function executeWithNotification(callable $callback, $successMsg = '', $errorMsg = '', $redirectBack = true)
    {
        try {
            $result = $callback();

            if ($successMsg) {
                $notification = [
                    'message' => $successMsg,
                    'alert-type' => 'success',
                ];
                if ($redirectBack) {
                    return redirect()->back()->with($notification);
                }
            }

            return $result;
        } catch (QueryException | Exception $e) {
            $notification = [
                'message' => $errorMsg . ' ' . $e->getMessage(),
                'alert-type' => 'error',
            ];

            return redirect()->back()->with($notification);
        }
    }
}
