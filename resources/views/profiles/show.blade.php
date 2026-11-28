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
                    <span class="text-secondary">#{{ $profile->profile_id }}</span>
                </h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header border-transparent bg-info">
                                <h3 class="card-title fw-bold">
                                    Student Profile Information
                                </h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool"
                                        data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">

                                {{-- Informasi akun --}}
                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Student Name">
                                    <i class="fa-solid fa-user me-2"></i>
                                    {{ $profile->user?->name ?? '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Username">
                                    <i class="fa-solid fa-at me-2"></i>
                                    {{ $profile->user?->username ?? '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Email">
                                    <i class="fa-solid fa-envelope me-2"></i>
                                    {{ $profile->user?->email ?? '-' }}
                                </div>

                                <hr>

                                {{-- Informasi akademik --}}
                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Student Code">
                                    <i class="fa-solid fa-hashtag me-2"></i>
                                    {{ $profile->code }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="NIM">
                                    <i class="fa-solid fa-id-card me-2"></i>
                                    {{ $profile->nim }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Batch">
                                    <i class="fa-solid fa-calendar-days me-2"></i>
                                    {{ $profile->batch?->year ?? '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Faculty">
                                    <i class="fa-solid fa-building-columns me-2"></i>
                                    {{ $profile->faculty?->name ?? '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Major">
                                    <i class="fa-solid fa-graduation-cap me-2"></i>
                                    {{ $profile->major?->name ?? '-' }}
                                </div>

                                <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Portfolio">
                                    <i class="fa-solid fa-link me-2"></i>

                                    @if ($profile->portfolio)
                                        <a href="{{ $profile->portfolio }}"
                                            target="_blank"
                                            rel="noopener noreferrer">
                                            {{ $profile->portfolio }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <a href="{{ route('profiles.index') }}"
                    class="btn btn-sm btn-secondary me-2">
                    <i class="fa fa-arrow-left me-2"></i> Back
                </a>

                <a href="{{ route('profiles.edit', $profile->profile_id) }}"
                    class="btn btn-sm btn-warning me-2">
                    <i class="fa fa-edit me-2"></i> Edit
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush
