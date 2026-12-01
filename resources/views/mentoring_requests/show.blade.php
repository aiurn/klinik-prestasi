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
                    <i class="fa-solid fa-eye"></i> {{ $page_title }}
                </h4>
            </div>

            <div class="card-body">
                {{-- General Information --}}
                <h5 class="fw-bold mb-3">
                    <i class="fa-solid fa-circle-info me-2"></i>
                    Mentoring Request Information
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Mentoring Request ID</label>
                        <p class="mb-0">
                            #{{ $mentoringRequest->mentoring_request_id }}
                        </p>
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
                        <p class="mb-0">
                            {{ $mentoringRequest->batch->year ?? '-' }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Deadline</label>
                        <p class="mb-0">
                            {{ $mentoringRequest->deadline }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Competition Stage</label>
                        <p class="mb-0">
                            {{ $mentoringRequest->competition_stage }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Mentoring Status</label>
                        <p class="mb-0">
                            @if ($mentoringRequest->mentoring_status == 'Diajukan')
                                <span class="badge bg-warning text-dark">
                                    {{ $mentoringRequest->mentoring_status }}
                                </span>
                            @elseif ($mentoringRequest->mentoring_status == 'Sedang dicarikan mentor')
                                <span class="badge bg-info">
                                    {{ $mentoringRequest->mentoring_status }}
                                </span>
                            @elseif ($mentoringRequest->mentoring_status == 'Closed')
                                <span class="badge bg-success">
                                    {{ $mentoringRequest->mentoring_status }}
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ $mentoringRequest->mentoring_status }}
                                </span>
                            @endif
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Assigned Mentor</label>
                        <p class="mb-0">
                            {{ $mentoringRequest->mentor->name ?? '-' }}
                        </p>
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
                                <th>Email</th>
                                <th>Team Role</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($mentoringRequest->team?->teamMembers ?? [] as $index => $member)
                                <tr class="text-center">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $member->profile->user->name ?? '-' }}</td>
                                    <td>{{ $member->profile->user->email ?? '-' }}</td>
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
                            <a href="{{ $mentoringRequest->workReview->work_link }}"
                                target="_blank">
                                View Work
                            </a>
                        </p>
                    </div>
                @elseif ($mentoringRequest->brainstorming)
                    <div class="mb-3">
                        <label class="fw-bold">Mentoring Type</label>
                        <p class="mb-2">Brainstorming</p>

                        <label class="fw-bold">Topics</label>
                        <p class="mb-0">
                            {{ $mentoringRequest->brainstorming->topics }}
                        </p>
                    </div>
                @else
                    <p class="text-muted mb-0">No mentoring details found.</p>
                @endif

                <hr>

                {{-- Notes --}}
                <h5 class="fw-bold mb-2">Notes</h5>
                <p class="mb-0">
                    {{ $mentoringRequest->notes ?? '-' }}
                </p>
            </div>

            
            <div class="card-footer">
                <a href="{{ route('mentoring_requests.index') }}"
                    class="btn btn-sm btn-secondary me-2">
                    <i class="fa fa-arrow-left me-2"></i> Kembali
                </a>

                @if (!$mentoringRequest->mentor_id)
                    <a href="{{ route('mentoring_requests.assign_mentor', $mentoringRequest->mentoring_request_id) }}"
                        class="btn btn-sm btn-info">
                        <i class="fas fa-user-plus me-2"></i> Assign Mentor
                    </a>
                @else
                    <form action="{{ route('mentoring_requests.send_email', $mentoringRequest->mentoring_request_id) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Are you sure you want to send the notification email to all team members?')">
                        @csrf

                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="fas fa-envelope me-2"></i> Notify Team via Email
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </div>
@endsection
