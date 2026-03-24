<x-dashboard-layout>
    @section('title', breadcrumb())
     @php
        $name = 'permission';
        $tableName = 'permission';
    @endphp
    <div class="seperator-header layout-top-spacing">
        <a href="{{ route($name . '.create') }}">
            <h4 class="">Add Permission</h4>
        </a>
        &nbsp;
        <a href="{{ route('import.'.$name) }}" class="">
            <h4 class="bg-success text-white"><i data-feather="share"></i> Import</h4>
        </a>
        &nbsp;
        <a href="{{ route('export') }}" class="">
            <h4 class="bg-primary text-white"> <i data-feather="download"></i> Export</h4>
        </a>
    </div>
    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">All Permission</h6>
                        <button type="button" class="btn btn-danger btn-sm mb-3" onclick="deleteAllFunction('{{ $tableName }}')">
                            Delete Selected
                        </button>

                        <div class="table-responsive">
                            {{ $dataTable->table() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @section('script')
        {!! $dataTable->scripts() !!}
        <x-scripts.common-table-actions :delete-route="route($name . '.delete')" />
    @stop
</x-dashboard-layout>
