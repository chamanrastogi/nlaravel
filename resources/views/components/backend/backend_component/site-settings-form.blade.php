{{-- resources/views/components/backend/backend_component/site-settings-form.blade.php --}}

<x-form.form :route="route('update.site.setting', $sitesetting->id)" method="patch" class="forms-sample needs-validation" novalidate="novalidate" files="true">

    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="row">
                @php
                    $small_img = $sitesetting->logo ?? '';
                    $wsize = $small_img ? 10 : 12;
                @endphp
                <div class="col-sm-{{ $wsize }}">
                    <x-form.input-label for="logo" value="Logo" />
                    <x-form.file-input name="logo" :value="$small_img" placeholder="Main Thumbnail" onchange="mainThamUrl(this)" />
                    <x-form.input-error :messages="$errors->get('logo')" class="pt-3" />
                    <div class="mt-3">
                        <img src="" id="mainThmb" class="img-responsive border border-1">
                    </div>
                </div>
                @if ($small_img)
                    <div class="mt-3 col-sm-2">
                        <img src="{{ asset($small_img) }}" class="img-thumbnail img-fluid img-responsive w-10">
                    </div>
                @endif
            </div>
        </div>

        <div class="col-sm-6">
            <div class="row">
                @php
                    $small_img = $sitesetting->favicon ?? '';
                    $wsize = $small_img ? 10 : 12;
                @endphp
                <div class="col-sm-{{ $wsize }}">
                    <x-form.input-label for="favicon" value="Favicon" />
                    <x-form.file-input name="favicon" :value="$small_img" placeholder="Main Thumbnail" onchange="mainThamUrl(this)" />
                    <x-form.input-error :messages="$errors->get('favicon')" class="pt-3" />
                    <div class="mt-3">
                        <img src="" id="mainThmb" class="img-responsive border border-1">
                    </div>
                </div>
                @if ($small_img)
                    <div class="mt-3 col-sm-2">
                        <img src="{{ asset($small_img) }}" class="img-thumbnail img-fluid img-responsive w-10">
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-6">
            <x-form.input-label for="app_name" value="App Name" />
            <x-form.text-input name="app_name" :value="$sitesetting->app_name" placeholder="App Name" required="true" />
            <x-form.input-error :messages="$errors->get('app_name')" class="pt-3" />
        </div>

        <div class="col-sm-6">
            <x-form.input-label for="site_title" value="Site Title" />
            <x-form.text-input name="site_title" :value="$sitesetting->site_title" placeholder="Site Title" required="true" />
            <x-form.input-error :messages="$errors->get('site_title')" class="pt-3" />
        </div>
    </div>

  


    <div class="row mb-3">
      

        <div class="col-sm-6">
            <x-form.input-label for="email" value="Email" />
            <x-form.text-input name="email" :value="$sitesetting->email" placeholder="Email" />
        </div>

        <div class="col-sm-6">
            <x-form.input-label for="phone" value="Phone" />
            <x-form.text-input name="phone" :value="$sitesetting->phone" placeholder="Phone" />
        </div>
    </div>


    <x-form.button>Submit</x-form.button>

</x-form.form>
