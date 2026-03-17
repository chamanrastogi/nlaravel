<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\UpdateSiteSettingRequest;
use App\Http\Requests\Backend\UpdateSmtpSettingRequest;
use App\Models\SiteSetting;
use App\Models\SmtpSetting;
use App\Services\ImagePresetService;
use App\Services\SettingsService;
use App\Traits\ImageGenTrait;

class SettingController extends Controller
{
    public $path = 'upload/template/thumbnail/';

    use ImageGenTrait;

    public function __construct(
        private readonly ImagePresetService $imagePresetService,
        private readonly SettingsService $settingsService,
    ) {}

    protected function imageSizes()
    {
        return $this->imagePresetService->sizes([1]);
    }

    protected function mainImagePreset()
    {
        return $this->imagePresetService->main(14);
    }

    public function SmtpSetting()
    {
        $setting = SmtpSetting::find(1);

        return view('backend.setting.smpt_update', compact('setting'));
    }

    // End Method
    public function UpdateSmtpSetting(UpdateSmtpSettingRequest $request, $id)
    {
        SmtpSetting::query()->findOrFail($id)->update($request->validated());
        $this->settingsService->forget();

        $notification = [
            'message' => 'Smtp Setting Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    // End Method
    public function SiteSetting()
    {

        $sitesetting = SiteSetting::find(1);

        return view('backend.setting.site_update', compact('sitesetting'));
    }

    // End Method
    public function UpdateSiteSetting(UpdateSiteSettingRequest $request, $id)
    {
        $siteSetting = SiteSetting::query()->findOrFail($id);
        $validated = $request->validated();
        $imageSizes = $this->imageSizes();
        $mainImagePreset = $this->mainImagePreset();

        $logo = $siteSetting->logo;
        if ($request->hasFile('logo') && $mainImagePreset) {
            $this->imageRemove($siteSetting->logo, $imageSizes);
            $logo = $this->imageGenrator($request->file('logo'), $mainImagePreset, $imageSizes, $this->path);
        }

        $favicon = $siteSetting->favicon;
        if ($request->hasFile('favicon') && $mainImagePreset) {
            $this->imageRemove($siteSetting->favicon, $imageSizes);
            $favicon = $this->imageGenrator($request->file('favicon'), $mainImagePreset, $imageSizes, $this->path);
        }

        $siteSetting->update([
            'site_title' => $validated['site_title'],
            'phone' => $validated['support_phone'] ?? null,
            'app_name' => $validated['app_name'],
            'email' => $validated['email'] ?? null,
            'logo' => $logo,
            'favicon' => $favicon,
        ]);

        $this->settingsService->forget();

        $notification = [
            'message' => 'SiteSetting Updated  Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    } // End Method
}
