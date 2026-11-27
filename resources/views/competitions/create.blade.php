@extends('layouts.main')

@section('container')
    <div class="container-fluid">
        <div class="row">
            <div class="col">
                @include('alert.alert-message')
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-primary">
                <h4 class="fw-bold">
                    <i class="fa-solid fa-trophy"></i> {{ $page_title }}
                </h4>
            </div>

            <form action="{{ route('competitions.store') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label for="competition_name" class="form-label">
                                    Competition Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('competition_name') is-invalid @enderror"
                                    id="competition_name"
                                    name="competition_name"
                                    value="{{ old('competition_name') }}"
                                    placeholder="Input Competition Name...">
                                @error('competition_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="year" class="form-label">
                                    Year <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                    class="form-control @error('year') is-invalid @enderror"
                                    id="year"
                                    name="year"
                                    value="{{ old('year') }}"
                                    placeholder="Input Year...">
                                @error('year')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="organizing_institution" class="form-label">
                                    Organizing Institution <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('organizing_institution') is-invalid @enderror"
                                    id="organizing_institution"
                                    name="organizing_institution"
                                    value="{{ old('organizing_institution') }}"
                                    placeholder="Input Organizing Institution...">
                                @error('organizing_institution')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="cluster" class="form-label">
                                    Cluster <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('cluster') is-invalid @enderror"
                                    id="cluster"
                                    name="cluster"
                                    value="{{ old('cluster') }}"
                                    placeholder="Input Cluster...">
                                @error('cluster')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="guidebook_link" class="form-label">Guidebook Link</label>
                                <input type="url"
                                    class="form-control @error('guidebook_link') is-invalid @enderror"
                                    id="guidebook_link"
                                    name="guidebook_link"
                                    value="{{ old('guidebook_link') }}"
                                    placeholder="Input Guidebook Link...">
                                @error('guidebook_link')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('competitions.index') }}" class="btn btn-sm btn-secondary me-2">
                        <i class="fa fa-arrow-left me-2"></i> Kembali
                    </a>

                    <button class="btn btn-sm btn-primary" type="submit">
                        <i class="fa fa-paper-plane me-2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
@endpush