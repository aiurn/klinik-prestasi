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
                    <span class="text-secondary">#{{ $role_requirement->role_requirement_id }}</span>
                </h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header border-transparent bg-info">
                                <h3 class="card-title fw-bold">
                                    Role Requirement Information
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
                                    title="Post">
                                    <i class="fa-solid fa-bullhorn me-2"></i>
                                    {{ $role_requirement->post->post_id ?? '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Required Role">
                                    <i class="fa-solid fa-user-tag me-2"></i>
                                    {{ $role_requirement->required_role }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Required Skill">
                                    <i class="fa-solid fa-lightbulb me-2"></i>
                                    {{ $role_requirement->required_skill }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Slot Status">
                                    <i class="fa-solid fa-door-open me-2"></i>
                                    {{ $role_requirement->slot_status }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Portfolio Requirement">
                                    <i class="fa-solid fa-file-lines me-2"></i>
                                    {{ $role_requirement->portfolio_requirement ? 'Required' : 'Not Required' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <a href="{{ route('role_requirements.index') }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fa fa-arrow-left me-2"></i> Back
                </a>

                <a href="{{ route('role_requirements.edit', $role_requirement->role_requirement_id) }}"
                    class="btn btn-sm btn-warning me-2">
                    <i class="fa fa-edit me-2"></i> Edit
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush
