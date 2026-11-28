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
                    <i class="fa-solid fa-envelope"></i> {{ $page_title }}
                </h4>
            </div>

            <form action="{{ route('responses.update', $response->response_id) }}" method="post">
                @method('patch')
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label for="profile_id" class="form-label">
                                    Student <span class="text-danger">*</span>
                                </label>
                                <select name="profile_id" id="profile_id"
                                    class="form-select @error('profile_id') is-invalid @enderror">
                                    <option value="" selected>Select Student</option>
                                    @foreach ($profiles as $profile)
                                        <option value="{{ $profile->profile_id }}"
                                            {{ $profile->profile_id == old('profile_id', $response->profile_id) ? 'selected' : '' }}>
                                            {{ $profile->user->name }} ({{ $profile->nim }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('profile_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="post_id" class="form-label">
                                    Post <span class="text-danger">*</span>
                                </label>
                                <select name="post_id" id="post_id"
                                    class="form-select @error('post_id') is-invalid @enderror">
                                    <option value="" selected>Select Post</option>
                                    @foreach ($posts as $post)
                                        <option value="{{ $post->post_id }}"
                                            {{ $post->post_id == old('post_id', $response->post_id) ? 'selected' : '' }}>
                                            Post #{{ $post->post_id }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('post_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="role_requirement_id" class="form-label">
                                    Required Role
                                </label>
                                <select name="role_requirement_id" id="role_requirement_id"
                                    class="form-select @error('role_requirement_id') is-invalid @enderror">
                                    <option value="" selected>Select Required Role</option>
                                    @foreach ($role_requirements as $role_requirement)
                                        <option value="{{ $role_requirement->role_requirement_id }}"
                                            {{ $role_requirement->role_requirement_id == old('role_requirement_id', $response->role_requirement_id) ? 'selected' : '' }}>
                                            {{ $role_requirement->required_role }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role_requirement_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="response_date" class="form-label">
                                    Response Date <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                    class="form-control @error('response_date') is-invalid @enderror"
                                    id="response_date"
                                    name="response_date"
                                    value="{{ old('response_date', $response->response_date) }}">
                                @error('response_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" id="status"
                                    class="form-select @error('status') is-invalid @enderror">
                                    <option value="" selected disabled>Select Status</option>
                                    <option value="Pending"
                                        {{ old('status', $response->status) == 'Pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="Accepted"
                                        {{ old('status', $response->status) == 'Accepted' ? 'selected' : '' }}>
                                        Accepted
                                    </option>
                                    <option value="Rejected"
                                        {{ old('status', $response->status) == 'Rejected' ? 'selected' : '' }}>
                                        Rejected
                                    </option>
                                </select>
                                @error('status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('responses.index') }}" class="btn btn-sm btn-secondary me-2">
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
