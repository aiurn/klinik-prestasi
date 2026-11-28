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
                    <i class="fa-solid fa-users"></i> {{ $page_title }}
                </h4>
            </div>

            <form action="{{ route('role_requirements.update', $role_requirement->role_requirement_id) }}" method="post">
                @method('patch')
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label for="post_id" class="form-label">
                                    Post <span class="text-danger">*</span>
                                </label>
                                <select name="post_id" id="post_id"
                                    class="form-select @error('post_id') is-invalid @enderror">
                                    <option value="" selected>Select Post</option>
                                    @foreach ($posts as $post)
                                        <option value="{{ $post->post_id }}"
                                            {{ $post->post_id == old('post_id', $role_requirement->post_id) ? 'selected' : '' }}>
                                            Post #{{ $post->post_id }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('post_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="required_role" class="form-label">
                                    Required Role <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('required_role') is-invalid @enderror"
                                    id="required_role"
                                    name="required_role"
                                    value="{{ old('required_role', $role_requirement->required_role) }}"
                                    placeholder="Input Required Role...">
                                @error('required_role')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="required_skill" class="form-label">
                                    Required Skill <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('required_skill') is-invalid @enderror"
                                    id="required_skill"
                                    name="required_skill"
                                    value="{{ old('required_skill', $role_requirement->required_skill) }}"
                                    placeholder="Input Required Skill...">
                                @error('required_skill')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="slot_status" class="form-label">
                                    Slot Status <span class="text-danger">*</span>
                                </label>
                                <select name="slot_status" id="slot_status"
                                    class="form-select @error('slot_status') is-invalid @enderror">
                                    <option value="" selected disabled>Select Slot Status</option>
                                    <option value="Open"
                                        {{ old('slot_status', $role_requirement->slot_status) == 'Open' ? 'selected' : '' }}>
                                        Open
                                    </option>
                                    <option value="Filled"
                                        {{ old('slot_status', $role_requirement->slot_status) == 'Filled' ? 'selected' : '' }}>
                                        Filled
                                    </option>
                                    <option value="Closed"
                                        {{ old('slot_status', $role_requirement->slot_status) == 'Closed' ? 'selected' : '' }}>
                                        Closed
                                    </option>
                                </select>
                                @error('slot_status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="portfolio_requirement" class="form-label">
                                    Portfolio Requirement <span class="text-danger">*</span>
                                </label>
                                <select name="portfolio_requirement" id="portfolio_requirement"
                                    class="form-select @error('portfolio_requirement') is-invalid @enderror">
                                    <option value="" selected disabled>Select Portfolio Requirement</option>
                                    <option value="1"
                                        {{ old('portfolio_requirement', $role_requirement->portfolio_requirement) == '1' ? 'selected' : '' }}>
                                        Required
                                    </option>
                                    <option value="0"
                                        {{ old('portfolio_requirement', $role_requirement->portfolio_requirement) == '0' ? 'selected' : '' }}>
                                        Not Required
                                    </option>
                                </select>
                                @error('portfolio_requirement')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('role_requirements.index') }}"
                        class="btn btn-sm btn-secondary me-2">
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