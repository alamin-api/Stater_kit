@extends('backend.layouts.app')
@section('title')
    || Dynamic Pages
@endsection

@section('content')
    <div class="content-wrapper">
        <x-breadcrumbs title="Dynamic Pages Info" :breadcrumbs="[['text' => 'Dynamic Pages', 'url' => route('dynamic_page.index')]]" />

        {{-- Main Content --}}
        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title d-inline-block table-title">Page Details</h4>
                        {{-- <a href="{{ route('dynamic_page.create') }}" class="btn btn-primary btn-sm mb-3" style="float: right">
                            Add New Page
                        </a> --}}
                        <p class="card-description" style="float: right">Customize Dynamic Page status </p>
                        <hr />
                        <div class="table-responsive w-100">
                            <table class="table reloadDynamicPageTable table-hover" id="data-table">
                                <thead align="middle">
                                    <tr>
                                        <th>#</th>
                                        <th>Page Title</th>
                                        <th>Page Content</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('modal')
    <x-status-modal />
@endsection

@section('script')
    @include('backend.layouts.settings.dynamic_page.partials._dynamicPageJS')
@endsection
