<x-main-layout>
    @section('title', breadcrumb())

    @php
        // Dynamic model name injected during generation
        $name = 'course';
        $routeName = 'courses';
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
                        {{-- Located at: resources/views/components/backend/backend_component/course-form.blade.php --}}
                        <x-backend.backend_component.course-form :$categoies_list :$course :isEdit="true" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')
 <script type="text/javascript">
            function mainThamUrl(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#mainThmb').attr('src', e.target.result).width(80).height(80);
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
    @stop
</x-main-layout>
