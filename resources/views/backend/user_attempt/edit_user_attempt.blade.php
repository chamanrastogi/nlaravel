<x-main-layout>
    @section('title', breadcrumb())

    @php
        // Dynamic model name injected during generation
        $name = 'user_attempt';
        $routeName = 'user_attempts';
        $title = Str::headline($name);
    @endphp

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route($routeName . '.index') }}">
            <h4 class="">Show {{ $title }}</h4>
        </a>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">Edit {{ $title }}</h6>
                        {{-- Located at: resources/views/components/backend/backend_component/user_attempt-form.blade.php --}}
                        <x-backend.backend_component.user_attempt-form :$user_attempt :isEdit="true" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')

    @stop
</x-main-layout>
