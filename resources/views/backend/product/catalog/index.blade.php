@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{ translate('Meta Product Catalog') }}</h5>
        </div>
        <div class="card-body">
            <div class="alert" style="color: #004085;background-color: #cce5ff;border-color: #b8daff;">
                <strong>{{ translate('Export your product catalog for Facebook/Instagram Commerce') }}</strong>
                <p class="mb-0">{{ translate('Use CSV or XML feed in Commerce Manager. Public feed URLs include only approved and published products.') }}</p>
            </div>

            <div class="row mt-3">
                <div class="col-md-6 mb-2">
                    <a class="btn btn-primary" href="{{ route('meta_catalog.download', ['format' => 'csv']) }}">
                        {{ translate('Download CSV (Admin)') }}
                    </a>
                    <a class="btn btn-soft-primary" href="{{ route('meta_catalog.download', ['format' => 'xml']) }}">
                        {{ translate('Download XML (Admin)') }}
                    </a>
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label">{{ translate('Public CSV Feed URL') }}</label>
                <input type="text" class="form-control" readonly value="{{ route('meta_catalog.public', ['format' => 'csv']) }}">
            </div>

            <div class="mt-3">
                <label class="form-label">{{ translate('Public XML Feed URL') }}</label>
                <input type="text" class="form-control" readonly value="{{ route('meta_catalog.public', ['format' => 'xml']) }}">
            </div>
        </div>
    </div>
@endsection
