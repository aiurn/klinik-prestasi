@extends('layouts.main')

@push('styles')
@endpush

@section('container')
    <div class="container-fluid">
        @include('alert.alert-message')

        <div class="card">
            <div class="card-body">
                <h4 class="fw-bold mb-3">
                    {{ $page_title }}
                    <span class="text-secondary">#{{ $major->major_id }}</span>
                </h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header border-transparent bg-info">
                                <h3 class="card-title fw-bold">
                                    Major Information
                                </h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Faculty">
                                    <i class="fa-solid fa-building-columns me-2"></i>
                                    {{ $major->faculty->name ?? '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Major Code">
                                    <i class="fa-solid fa-hashtag me-2"></i>
                                    {{ $major->code }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Major Name">
                                    <i class="fa-solid fa-graduation-cap me-2"></i>
                                    {{ $major->name }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <a href="{{ route('majors.index') }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fa fa-arrow-left me-2"></i> Back
                </a>

                <a href="{{ route('majors.edit', $major->major_id) }}"
                    class="btn btn-sm btn-warning me-2">
                    <i class="fa fa-edit me-2"></i> Edit
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush