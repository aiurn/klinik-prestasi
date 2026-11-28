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
                    <i class="fa-solid fa-bullhorn"></i> {{ $page_title }}
                </h4>
            </div>

            <form action="{{ route('posts.update', $post->post_id) }}" method="post">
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
                                            {{ $profile->profile_id == old('profile_id', $post->profile_id) ? 'selected' : '' }}>
                                            {{ $profile->user->name }} ({{ $profile->nim }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('profile_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="competition_id" class="form-label">
                                    Competition <span class="text-danger">*</span>
                                </label>
                                <select name="competition_id" id="competition_id"
                                    class="form-select @error('competition_id') is-invalid @enderror">
                                    <option value="" selected>Select Competition</option>
                                    @foreach ($competitions as $competition)
                                        <option value="{{ $competition->competition_id }}"
                                            {{ $competition->competition_id == old('competition_id', $post->competition_id) ? 'selected' : '' }}>
                                            {{ $competition->competition_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('competition_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="quota" class="form-label">
                                    Quota <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                    class="form-control @error('quota') is-invalid @enderror"
                                    id="quota"
                                    name="quota"
                                    value="{{ old('quota', $post->quota) }}"
                                    placeholder="Input Quota...">
                                @error('quota')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="filled_quota" class="form-label">
                                    Filled Quota <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                    class="form-control @error('filled_quota') is-invalid @enderror"
                                    id="filled_quota"
                                    name="filled_quota"
                                    value="{{ old('filled_quota', $post->filled_quota) }}"
                                    placeholder="Input Filled Quota...">
                                @error('filled_quota')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="deadline" class="form-label">
                                    Deadline <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                    class="form-control @error('deadline') is-invalid @enderror"
                                    id="deadline"
                                    name="deadline"
                                    value="{{ old('deadline', $post->deadline) }}">
                                @error('deadline')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="post_date" class="form-label">
                                    Post Date <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                    class="form-control @error('post_date') is-invalid @enderror"
                                    id="post_date"
                                    name="post_date"
                                    value="{{ old('post_date', $post->post_date) }}"
                                    readonly
                                    >
                                @error('post_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    Description
                                </label>
                                <textarea
                                    class="form-control @error('description') is-invalid @enderror"
                                    id="description"
                                    name="description"
                                    rows="4"
                                    placeholder="Input Description...">{{ old('description', $post->description) }}</textarea>
                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('posts.index') }}" class="btn btn-sm btn-secondary me-2">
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