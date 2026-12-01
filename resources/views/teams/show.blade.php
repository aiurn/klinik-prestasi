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
                    <span class="text-secondary">#{{ $team->team_id }}</span>
                </h4>

                <div class="row">
                    {{-- Team Information --}}
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header border-transparent bg-info">
                                <h3 class="card-title fw-bold">
                                    Team Information
                                </h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool"
                                        data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                {{-- <div class="text-sm mb-3"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Team ID">
                                    <i class="fa-solid fa-users me-2"></i>
                                    {{ $team->team_id }}
                                </div> --}}

                                <div class="text-sm"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Competition">
                                    <i class="fa-solid fa-trophy me-2"></i>
                                    {{ $team->competition->competition_name ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Post Information --}}
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header border-transparent bg-info">
                                <h3 class="card-title fw-bold">
                                    Post Information
                                </h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool"
                                        data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                @if ($team->post)
                                    <div class="text-sm mb-3"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="left"
                                        title="Post ID">
                                        <i class="fa-solid fa-file-lines me-2"></i>
                                        {{ $team->post->post_id }}
                                    </div>

                                    <div class="text-sm mb-3"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="left"
                                        title="Student">
                                        <i class="fa-solid fa-user me-2"></i>
                                        {{ $team->post->profile->user?->name ?? '-' }}
                                    </div>

                                    <div class="text-sm mb-3"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="left"
                                        title="Competition">
                                        <i class="fa-solid fa-trophy me-2"></i>
                                        {{ $team->post->competition->competition_name ?? '-' }}
                                    </div>

                                    <div class="text-sm mb-3"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="left"
                                        title="Quota">
                                        <i class="fa-solid fa-users me-2"></i>
                                        {{ $team->post->quota }} orang
                                    </div>

                                    <div class="text-sm mb-3"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="left"
                                        title="Filled Quota">
                                        <i class="fa-solid fa-user-check me-2"></i>
                                        {{ $team->post->filled_quota }} dari {{ $team->post->quota }} orang
                                    </div>

                                    <div class="text-sm mb-3"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="left"
                                        title="Deadline">
                                        <i class="fa-solid fa-calendar-xmark me-2"></i>
                                        {{ $team->post->deadline }}
                                    </div>

                                    <div class="text-sm mb-3"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="left"
                                        title="Post Date">
                                        <i class="fa-solid fa-calendar-days me-2"></i>
                                        {{ $team->post->post_date }}
                                    </div>

                                    <div class="text-sm"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="left"
                                        title="Description">
                                        <i class="fa-solid fa-align-left me-2"></i>
                                        {{ $team->post->description }}
                                    </div>
                                @else
                                    <p class="text-secondary text-sm mb-0">
                                        No post associated with this team.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Team Members --}}
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header border-transparent bg-info">
                                <h3 class="card-title fw-bold">
                                    Team Members
                                </h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool"
                                        data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                @forelse ($team->teamMembers as $member)
                                    <div class="border rounded p-3 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            Member {{ $loop->iteration }}
                                        </h6>

                                        <div class="text-sm mb-3"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="left"
                                            title="Student">
                                            <i class="fa-solid fa-user me-2"></i>
                                            {{ $member->profile->user->name ?? '-' }}
                                        </div>

                                        <div class="text-sm mb-3"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="left"
                                            title="Team Role">
                                            <i class="fa-solid fa-user-tag me-2"></i>
                                            {{ $member->team_role ?? '-' }}
                                        </div>

                                        <div class="text-sm mb-3"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="left"
                                            title="Status">
                                            <i class="fa-solid fa-circle-check me-2"></i>
                                            {{ $member->status }}
                                        </div>

                                        <div class="text-sm"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="left"
                                            title="Joined At">
                                            <i class="fa-solid fa-calendar-days me-2"></i>
                                            {{ $member->joined_at ?? '-' }}
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-secondary text-sm mb-0">
                                        No team members found.
                                    </p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <a href="{{ route('teams.index') }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fa fa-arrow-left me-2"></i> Back
                </a>

                <a href="{{ route('teams.edit', $team->team_id) }}"
                    class="btn btn-sm btn-warning me-2">
                    <i class="fa fa-edit me-2"></i> Edit
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush
