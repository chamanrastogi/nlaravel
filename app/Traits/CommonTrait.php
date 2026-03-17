<?php

namespace App\Traits;

use App\Models\ImagePresets;
use App\Models\User;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

trait CommonTrait
{
    protected function resolveModelClass(string $table): string
    {
        $modelMap = [
            'users' => User::class,
            'imagepresets' => ImagePresets::class,
            'image_presets' => ImagePresets::class,
        ];

        return $modelMap[$table] ?? abort(404);
    }

    public function StatusUpdate(Request $request)
    {
        $modelClass = $this->resolveModelClass((string) $request->string('table'));
        $table = $modelClass::find($request->id);
        $table->update([
            'status' => ($table->status == 1) ? 0 : 1,
        ]);

        return ($table->status == 0) ? 'active' : 'deactive';
    }

    public function delete(Request $request)
    {
        $modelClass = $this->resolveModelClass((string) $request->string('table'));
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

    /**
     * Remove the specified resource from storage.
     */
    public function deletewithImage(Request $request)
    {
        $modelClass = 'App\\Models\\'.(($request->table));
        if (is_array($request->id)) {
            $categories = $modelClass::whereIn('id', $request->id);
            foreach ($categories as $categorie) {
                if (file_exists($categorie->image)) {
                    $img = explode('.', $categorie->image);
                    $small_img = $img[0].'_'.$this->image_preset[0]->name.'.'.$img[1];
                    unlink($small_img);
                    unlink($categorie->image);
                }
            }
        } else {
            $categories = $modelClass::find($request->id);
            if (file_exists($categories->image)) {
                $img = explode('.', $categories->image);
                $small_img = $img[0].'_'.$this->image_preset[0]->name.'.'.$img[1];
                unlink($small_img);
                unlink($categories->image);
            }
        }

        $categories->delete();
        $cat = ($categories->type == 1) ? 'Category' : 'Service';
        $notification = [
            'message' => ''.$cat.' Deleted successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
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
        } catch (QueryException|Exception $e) {
            $notification = [
                'message' => $errorMsg.' '.$e->getMessage(),
                'alert-type' => 'error',
            ];

            return redirect()->back()->with($notification);
        }
    }
}
