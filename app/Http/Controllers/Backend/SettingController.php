<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ImagePresets;
use App\Models\SiteSetting;
use App\Models\SmtpSetting;
use App\Traits\ImageGenTrait;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    //
    public $path = 'upload/template/thumbnail/';

    public $image_preset;

    public $image_preset_main;

    use ImageGenTrait;

    public function __construct()
    {
        $this->image_preset = ImagePresets::whereIn('id', ['69957efc3ac4291c600cdce2'])->get();
        $this->image_preset_main = ImagePresets::where('id', '69957efd3ac4291c600cdcef')->first();
    }

    public function SmtpSetting()
    {
        $setting = SmtpSetting::first();

        return view('backend.setting.smpt_update', compact('setting'));
    }

    // End Method
    public function UpdateSmtpSetting(Request $request, $id)
    {
        $id = (integer)$id;
        SmtpSetting::first()->update([
            'mailer' => $request->mailer,
            'host' => $request->host,
            'port' => $request->port,
            'username' => $request->username,
            'password' => $request->password,
            'encryption' => $request->encryption,
            'from_name' => $request->from_name,
            'from_address' => $request->from_address,
        ]);

        $notification = [
            'message' => 'Smtp Setting Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    // End Method
    public function SiteSetting()
    {

        $sitesetting = SiteSetting::first();
        return view('backend.setting.site_update', compact('sitesetting'));
    }

    // End Method
    public function UpdateSiteSetting(Request $request, $id)
    {

        $site_id = (integer)$id;

        $validated = $request->validate([
            'site_title' => 'required',
            'app_name' => 'required',
            'logo' => 'mimes:jpeg,jpg,png|max:2048',
            'favicon' => 'mimes:jpeg,jpg,png|max:1048',
        ]);
        if ($request->file('logo')) {
            $image = $request->file('logo');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $image = $request->file('logo');
            $save_url = $this->imageGenrator($image, $this->image_preset_main, $this->image_preset, $this->path);
        } else {

            $save_url = SiteSetting::first()->logo;
        }

        if ($request->file('favicon')) {
            $image = $request->file('favicon');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $image = $request->file('favicon');
            $save_url2 = $this->imageGenrator($image, $this->image_preset_main, $this->image_preset, $this->path);
        } else {
            $save_url2 = SiteSetting::first()->favicon;
        }

        if ($request->file('map')) {
            $image = $request->file('map');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $image = $request->file('map');
            $save_url_map = $this->imageGenrator($image, $this->image_preset_main, $this->image_preset, $this->path);
        } else {
            $save_url_map = SiteSetting::first()->map;
        }
        SiteSetting::first()->update([
            'site_title' => $request->site_title,
            'phone' => $request->support_phone,
            'app_name' => $request->app_name,
            'email' => $request->email,
            'logo' => $save_url,
            'favicon' => $save_url2,
        ]);

        $notification = [
            'message' => 'SiteSetting Updated  Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    } // End Method
}
