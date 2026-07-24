<x-main-layout>
    @section('title', breadcrumb())
@section('style')
        <link href="{{ asset('backend/assets/src/plugins/src/flatpickr/flatpickr.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('backend/assets/src/plugins/css/light/flatpickr/custom-flatpickr.css') }}" rel="stylesheet"
            type="text/css">
        <link href="{{ asset('backend/assets/src/plugins/css/dark/flatpickr/custom-flatpickr.css') }}" rel="stylesheet"
            type="text/css">
    @stop
    @php
        // Dynamic model name injected during generation
        $name = 'series';
        $routeName = 'series';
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
                        {{-- Located at: resources/views/components/backend/backend_component/series-form.blade.php --}}
                        <x-backend.backend_component.series-form :$categories :$courses  :$series :isEdit="true" />
                    </div>
                </div>
            </div>
        </div>
    </div>

     @section('script')
    <script src="{{ asset('backend/assets/src/plugins/src/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('backend/assets/src/plugins/src/flatpickr/custom-flatpickr.js') }}"></script>
    <script>
        $(document).ready(function() {
            var f1 = flatpickr(document.getElementById('datestart'), {
                dateFormat: "d-m-Y",
            });
            var f1 = flatpickr(document.getElementById('dateend'), {
                dateFormat: "d-m-Y",

            });
            $('#cats').on('change', function() {
                var category_id = this.value;
                var crf = '{{ csrf_token() }}';
                $.ajax({
                    url: "{{ route('series.ajax') }}",
                    type: "POST",
                    data: {
                        _token: crf,
                        category_id: category_id
                    },
                    cache: false,
                    success: function(result) {
                        $('#course').html(result);
                    }
                });
            });


        });
    </script>

@stop
</x-main-layout>
