<x-dashboard-layout>
    @section('title', breadcrumb())
    @php
        $name = 'image_preset';
    @endphp
    <div class="seperator-header layout-top-spacing">
        <a href="{{ route($name . '.create') }}">
            <h4 class="">Add Image Preset</h4>
        </a>
    </div>
    <div class="page-content">


        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">All Image Preset</h6>

                        <div class="table-responsive">
                            {{ $dataTable->table() }}
                        </div>

                                <div class="ms-3">
                                    <button id="deleteall" onClick="deleteAllFunction('ImagePreset')"
                                        class="btn btn-danger mb-2 me-4">
                                        <span class="btn-text-inner">Delete Selected</span>
                                    </button>
                                </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    @section('script')
        {!! $dataTable->scripts() !!}
        <x-scripts.common-table-actions :delete-route="route($name . '.delete')" :status-route="route($name . '.status')" />
    @stop
</x-dashboard-layout>
