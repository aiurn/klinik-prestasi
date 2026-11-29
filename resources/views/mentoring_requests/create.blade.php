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

            <form action="{{ route('mentoring_requests.store') }}" method="post">
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col">

                            <div class="mb-3">
                                <label for="team_id" class="form-label">
                                    Team  <span class="text-danger">*</span>
                                </label>
                                <select name="team_id" id="team_id"
                                    class="form-select @error('team_id') is-invalid @enderror">
                                    <option value="" selected disabled>Select Team</option>
                                    @foreach ($teams as $team)
                                        <option value="{{ $team->team_id }}"
                                            {{ $team->team_id == old('team_id') ? 'selected' : '' }}>
                                            Team #{{ $team->team_id }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('team_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div id="team-information" class="card mb-3" style="display: none;">
                                <div class="card-header bg-info text-white">
                                    <h5 class="fw-bold mb-0">
                                        <i class="fa-solid fa-users me-2"></i> Team Information
                                    </h5>
                                </div>

                                <div class="card-body">
                                    <h6 class="fw-bold mb-3 d-flex align-items-center">
                                        <i class="fa-solid fa-user-group me-2"></i>
                                        Team Members
                                        <div id="team-info-competition" class="ms-2">-</div>
                                    </h6>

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
                                            <tbody id="team-members-list">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="mentor_id" class="form-label">
                                    Mentor
                                </label>
                                <select name="mentor_id" id="mentor_id"
                                    class="form-select @error('mentor_id') is-invalid @enderror">
                                    <option value="" selected disabled>Select Mentor</option>
                                    @foreach ($mentors as $mentor)
                                        <option value="{{ $mentor->mentor_id }}"
                                            {{ $mentor->mentor_id == old('mentor_id') ? 'selected' : '' }}>
                                            {{ $mentor->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('mentor_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="batch_year" class="form-label">
                                    Batch <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="batch_year"
                                    class="form-control"
                                    value="{{ $batches->first()->year ?? '' }}"
                                    readonly>

                                <input type="hidden" name="batch_id"
                                    value="{{ $batches->first()->batch_id ?? '' }}">

                                @error('batch_id')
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
                                    value="{{ old('deadline') }}"
                                    min="{{ $batches->first()->schedule_open ?? '' }}"
                                    max="{{ $batches->first()->schedule_close ?? '' }}">

                                <small class="text-muted">
                                    Deadline must be within the Batch schedule:
                                    {{ $batches->first()->schedule_open ?? '-' }}
                                    until
                                    {{ $batches->first()->schedule_close ?? '-' }}.
                                </small>

                                @error('deadline')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="competition_stage" class="form-label">
                                    Competition Stage <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('competition_stage') is-invalid @enderror"
                                    id="competition_stage"
                                    name="competition_stage"
                                    value="{{ old('competition_stage') }}"
                                    placeholder="Enter Competition Stage">
                                @error('competition_stage')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="mentoring_status" class="form-label">
                                    Mentoring Status <span class="text-danger">*</span>
                                </label>
                                <select name="mentoring_status" id="mentoring_status"
                                    class="form-select @error('mentoring_status') is-invalid @enderror">
                                    <option value="" selected disabled>Select Mentoring Status</option>
                                    <option value="Diajukan"
                                        {{ old('mentoring_status', 'Diajukan') == 'Diajukan' ? 'selected' : '' }}>
                                        Diajukan
                                    </option>
                                    <option value="Sedang dicarikan mentor"
                                        {{ old('mentoring_status') == 'Sedang dicarikan mentor' ? 'selected' : '' }}>
                                        Sedang dicarikan mentor
                                    </option>
                                    <option value="Closed"
                                        {{ old('mentoring_status') == 'Closed' ? 'selected' : '' }}>
                                        Closed
                                    </option>
                                </select>
                                @error('mentoring_status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="mentoring_type" class="form-label">
                                    Mentoring Type <span class="text-danger">*</span>
                                </label>
                                <select name="mentoring_type" id="mentoring_type"
                                    class="form-select @error('mentoring_type') is-invalid @enderror">
                                    <option value="" selected disabled>Select Mentoring Type</option>
                                    <option value="Work Review"
                                        {{ old('mentoring_type') == 'Work Review' ? 'selected' : '' }}>
                                        Work Review
                                    </option>
                                    <option value="Brainstorming"
                                        {{ old('mentoring_type') == 'Brainstorming' ? 'selected' : '' }}>
                                        Brainstorming
                                    </option>
                                </select>
                                @error('mentoring_type')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3" id="work-review-field" style="display: none;">
                                <label for="work_link" class="form-label">
                                    Work Link <span class="text-danger">*</span>
                                </label>
                                <input type="url"
                                    class="form-control @error('work_link') is-invalid @enderror"
                                    id="work_link"
                                    name="work_link"
                                    value="{{ old('work_link') }}"
                                    placeholder="Enter Work Link">
                                @error('work_link')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3" id="brainstorming-field" style="display: none;">
                                <label for="topics" class="form-label">
                                    Topics <span class="text-danger">*</span>
                                </label>
                                <textarea name="topics" id="topics"
                                    class="form-control @error('topics') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Enter Brainstorming Topics">{{ old('topics') }}</textarea>
                                @error('topics')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">
                                    Notes
                                </label>
                                <textarea name="notes" id="notes"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Enter Notes">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('mentoring_requests.index') }}" class="btn btn-sm btn-secondary me-2">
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
    <script>
        
        $(document).ready(function() {
            let teams = @json($teams);

            function showTeamInformation() {
                let teamId = $('#team_id').val();

                let team = teams.find(item => item.team_id == teamId);

                if (!team) {
                    $('#team-information').hide();
                    return;
                }

                $('#team-information').show();

                // Team Information
                $('#team-info-id').text('Team #' + team.team_id);

                $('#team-info-competition').text(
                    team.competition
                        ? team.competition.competition_name
                        : '-'
                );

                $('#team-info-post').text(
                    team.post
                        ? 'Post #' + team.post.post_id
                        : '-'
                );

                // Team Members
                let membersHtml = '';

                if (team.team_members && team.team_members.length > 0) {
                    team.team_members.forEach(function(member, index) {
                        membersHtml += `
                            <tr class="text-center">
                                <td>${index + 1}</td>
                                <td>${member.profile.user ? member.profile.user.name : '-'}</td>
                                <td>${member.team_role ?? '-'}</td>
                                <td>
                                    <span class="badge ${
                                        member.status == 'Active'
                                            ? 'bg-success'
                                            : 'bg-secondary'
                                    }">
                                        ${member.status ?? '-'}
                                    </span>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    membersHtml = `
                        <tr>
                            <td colspan="4" class="text-center">
                                No team members found.
                            </td>
                        </tr>
                    `;
                }

                $('#team-members-list').html(membersHtml);
            }

            $('#team_id').on('change', function() {
                showTeamInformation();
            });

            // Menampilkan informasi jika ada pilihan lama setelah validasi gagal
            showTeamInformation();

            // Menampilkan input berdasarkan Mentoring Type
            function toggleMentoringType() {
                let mentoringType = $('#mentoring_type').val();

                $('#work-review-field').hide();
                $('#brainstorming-field').hide();

                if (mentoringType == 'Work Review') {
                    $('#work-review-field').show();
                } else if (mentoringType == 'Brainstorming') {
                    $('#brainstorming-field').show();
                }
            }

            $('#mentoring_type').on('change', function() {
                toggleMentoringType();
            });

            // Menampilkan input jika ada pilihan lama setelah validasi gagal
            toggleMentoringType();
        });
    </script>
@endpush
