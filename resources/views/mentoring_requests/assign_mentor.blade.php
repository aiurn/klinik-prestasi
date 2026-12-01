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

                            {{-- General Information --}}
                            <h5 class="fw-bold mb-3">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Mentoring Request Information
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Mentoring Request ID</label>
                                    <p class="mb-0">#{{ $mentoringRequest->mentoring_request_id }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Team ID</label>
                                    <p class="mb-0">
                                        {{ $mentoringRequest->team
                                            ? 'Team #' . $mentoringRequest->team->team_id
                                            : '-' }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Competition</label>
                                    <p class="mb-0">
                                        {{ $mentoringRequest->team?->competition?->competition_name ?? '-' }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Post ID</label>
                                    <p class="mb-0">
                                        {{ $mentoringRequest->team?->post
                                            ? 'Post #' . $mentoringRequest->team->post->post_id
                                            : '-' }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Batch</label>
                                    <p class="mb-0">{{ $mentoringRequest->batch->year ?? '-' }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Deadline</label>
                                    <p class="mb-0">{{ $mentoringRequest->deadline }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Competition Stage</label>
                                    <p class="mb-0">{{ $mentoringRequest->competition_stage }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Mentoring Status</label>
                                    <p class="mb-0">{{ $mentoringRequest->mentoring_status }}</p>
                                </div>
                            </div>

                            <hr>

                            {{-- Team Members --}}
                            <h5 class="fw-bold mb-3">
                                <i class="fa-solid fa-users me-2"></i>
                                Team Members
                            </h5>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-primary">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Student</th>
                                            <th>Team Role</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($mentoringRequest->team?->teamMembers ?? [] as $index => $member)
                                            <tr class="text-center">
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $member->profile->user->name ?? '-' }}</td>
                                                <td>{{ $member->team_role ?? '-' }}</td>
                                                <td>
                                                    @if ($member->status == 'Active')
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            {{ $member->status ?? '-' }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">
                                                    No team members found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <hr>

                            {{-- Mentoring Details --}}
                            <h5 class="fw-bold mb-3">
                                <i class="fa-solid fa-comments me-2"></i>
                                Mentoring Details
                            </h5>

                            @if ($mentoringRequest->workReview)
                                <div class="mb-3">
                                    <label class="fw-bold">Mentoring Type</label>
                                    <p class="mb-2">Work Review</p>

                                    <label class="fw-bold">Work Link</label>
                                    <p class="mb-0">
                                        <a href="{{ $mentoringRequest->workReview->work_link }}" target="_blank">
                                            View Work
                                        </a>
                                    </p>
                                </div>
                            @elseif ($mentoringRequest->brainstorming)
                                <div class="mb-3">
                                    <label class="fw-bold">Mentoring Type</label>
                                    <p class="mb-2">Brainstorming</p>

                                    <label class="fw-bold">Topics</label>
                                    <p class="mb-0">{{ $mentoringRequest->brainstorming->topics }}</p>
                                </div>
                            @endif

                            <hr>

                            {{-- Notes --}}
                            <h5 class="fw-bold mb-2">Notes</h5>
                            <p class="mb-4">{{ $mentoringRequest->notes ?? '-' }}</p>

                            <hr>

                            {{-- Assign Mentor --}}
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