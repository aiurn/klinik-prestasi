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
                    <i class="fa-solid fa-user-plus"></i> {{ $page_title }}
                </h4>
            </div>

            <form action="{{ route('mentoring_requests.store_mentor', $mentoringRequest->mentoring_request_id) }}"
                method="post">
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col">

                            <div class="mb-3">
                                <label class="form-label">Mentoring Request ID</label>
                                <input type="text" class="form-control"
                                    value="{{ $mentoringRequest->mentoring_request_id }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="mentor_id" class="form-label">
                                    Select Mentor <span class="text-danger">*</span>
                                </label>

                                <select name="mentor_id" id="mentor_id"
                                    class="form-select @error('mentor_id') is-invalid @enderror">
                                    <option value="" selected disabled>Select Mentor</option>

                                    @foreach ($mentors as $mentor)
                                        <option value="{{ $mentor->mentor_id }}"
                                            {{ old('mentor_id') == $mentor->mentor_id ? 'selected' : '' }}>
                                            {{ $mentor->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('mentor_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('mentoring_requests.index') }}"
                        class="btn btn-sm btn-secondary me-2">
                        <i class="fa fa-arrow-left me-2"></i> Kembali
                    </a>

                    <button class="btn btn-sm btn-primary" type="submit">
                        <i class="fa fa-save me-2"></i> Assign Mentor
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection