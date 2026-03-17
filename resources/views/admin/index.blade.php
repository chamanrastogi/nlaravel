<x-dashboard-layout>
     @section('style')
    <link href="{{ asset('backend/assets/src/assets/css/light/dashboard/dash_1.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('backend/assets/src/assets/css/dark/dashboard/dash_1.css') }}" rel="stylesheet"
        type="text/css" />
    @stop
    @section('title', 'Dashboard')


    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six">
            <div class="widget-heading">
                <h6 class="">Welcome Screen</h6>

            </div>
            <div class="display-2 text-center">
                <img src="{{ asset($template->logo) }}" alt="{{ $template->site_title }}">
                {{ $template->site_title }}</div>

        </div>

    </div>



</x-dashboard-layout>
