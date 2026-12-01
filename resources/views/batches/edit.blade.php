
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
                    <i class="fa-solid fa-calendar-days"></i> {{ $page_title }}
                </h4>
            </div>

            <form action="{{ route('batches.update', $batch->batch_id) }}" method="post">
                @method('patch')
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            {{-- <div class="mb-3">
                                <label for="year" class="form-label">Batch Year <span class="text-danger">*</span></label>
                                <input type="number"
                                    class="form-control @error('year') is-invalid @enderror"
                                    id="year"
                                    name="year"
                                    value="{{ old('year', $batch->year) }}"
                                    placeholder="Input Batch Year...">
                                @error('year')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div> --}}

                            <div class="mb-3">
                                <label for="cabinet" class="form-label">Cabinet <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control @error('cabinet') is-invalid @enderror"
                                    id="cabinet"
                                    name="cabinet"
                                    value="{{ old('cabinet', $batch->cabinet) }}"
                                    placeholder="Input Cabinet Name...">
                                @error('cabinet')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="schedule_open" class="form-label">Schedule Open <span class="text-danger">*</span></label>
                                <input type="date"
                                    class="form-control @error('schedule_open') is-invalid @enderror"
                                    id="schedule_open"
                                    name="schedule_open"
                                    value="{{ old('schedule_open', $batch->schedule_open) }}">
                                @error('schedule_open')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="schedule_close" class="form-label">Schedule Close <span class="text-danger">*</span></label>
                                <input type="date"
                                    class="form-control @error('schedule_close') is-invalid @enderror"
                                    id="schedule_close"
                                    name="schedule_close"
                                    value="{{ old('schedule_close', $batch->schedule_close) }}">
                                @error('schedule_close')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('batches.index') }}" class="btn btn-sm btn-secondary me-2">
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
