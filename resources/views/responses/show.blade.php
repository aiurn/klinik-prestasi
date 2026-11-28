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
                    <span class="text-secondary">#{{ $response->response_id }}</span>
                </h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header border-transparent bg-info">
                                <h3 class="card-title fw-bold">
                                    Response Information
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
                                    title="Student">
                                    <i class="fa-solid fa-user me-2"></i>
                                    {{ $response->profile->user->name ?? '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Post">
                                    <i class="fa-solid fa-file-lines me-2"></i>
                                    {{ $response->post ? 'Post #' . $response->post->post_id : '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Required Role">
                                    <i class="fa-solid fa-user-tag me-2"></i>
                                    {{ $response->roleRequirement->required_role ?? '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Response Date">
                                    <i class="fa-solid fa-calendar-days me-2"></i>
                                    {{ $response->response_date }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Status">
                                    <i class="fa-solid fa-circle-info me-2"></i>
                                    <span class="badge
                                        {{ $response->status == 'Rejected' ? 'bg-danger' : '' }}
                                        {{ $response->status == 'Accepted' ? 'bg-success' : '' }}
                                        {{ $response->status == 'Pending' ? 'bg-warning text-dark' : '' }}">
                                        {{ $response->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <a href="{{ route('responses.index') }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fa fa-arrow-left me-2"></i> Back
                </a>

                <a href="{{ route('responses.edit', $response->response_id) }}"
                    class="btn btn-sm btn-warning me-2">
                    <i class="fa fa-edit me-2"></i> Edit
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush
