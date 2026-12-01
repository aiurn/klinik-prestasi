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

            <form action="{{ route('teams.update', $team->team_id) }}" method="post">
                @csrf
                @method('PUT')

                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label for="competition_id" class="form-label">
                                    Competition <span class="text-danger">*</span>
                                </label>

                                <select name="competition_id" id="competition_id"
                                    class="form-select @error('competition_id') is-invalid @enderror">
                                    <option value="" disabled>-- Select Competition --</option>

                                    @foreach ($competitions as $competition)
                                        <option value="{{ $competition->competition_id }}"
                                            {{ old('competition_id', $team->competition_id) == $competition->competition_id ? 'selected' : '' }}>
                                            {{ $competition->competition_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('competition_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="post_id" class="form-label">
                                    Post
                                </label>

                                <select name="post_id" id="post_id"
                                    class="form-select @error('post_id') is-invalid @enderror">
                                    <option value="">-- Select Post --</option>

                                    @foreach ($posts as $post)
                                        <option value="{{ $post->post_id }}"
                                            {{ old('post_id', $team->post_id) == $post->post_id ? 'selected' : '' }}>
                                            Post #{{ $post->post_id }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('post_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0">Team Members</h5>

                                <button type="button" class="btn btn-sm btn-success" id="add-member">
                                    <i class="fa fa-plus me-1"></i> Add Member
                                </button>
                            </div>

                             @php
                                $oldMembers = old('members', $team->teamMembers->map(function ($member) {
                                    return [
                                        'team_member_id' => $member->team_member_id,
                                        'profile_id' => $member->profile_id,
                                        'team_role' => $member->team_role,
                                        'status' => $member->status,
                                        'joined_at' => $member->joined_at
                                            ? $member->joined_at->format('Y-m-d\TH:i')
                                            : '',
                                    ];
                                })->toArray());

                                if (empty($oldMembers)) {
                                    $oldMembers = [
                                        [
                                            'team_member_id' => '',
                                            'profile_id' => '',
                                            'team_role' => '',
                                            'status' => 'Active',
                                            'joined_at' => '',
                                        ],
                                    ];
                                }
                            @endphp

                            <div id="members-container">
                                @foreach ($oldMembers as $index => $member)
                                    <div class="card mb-3 member-item">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h6 class="fw-bold mb-0 member-title">
                                                Member {{ $loop->iteration }}
                                            </h6>

                                            <button type="button"
                                                class="btn btn-sm btn-danger remove-member ms-auto">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>

                                        <div class="card-body">
                                            <div class="row">
                                                <input type="hidden" name="members[{{ $index }}][team_member_id]" value="{{ $member['team_member_id'] ?? '' }}">
                                                
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">
                                                        User <span class="text-danger">*</span>
                                                    </label>

                                                    <select name="members[{{ $index }}][profile_id]"
                                                        class="form-select @error('members.' . $index . '.profile_id') is-invalid @enderror">
                                                        <option value="" disabled>-- Select Student --</option>

                                                        @foreach ($profiles as $profile)
                                                            <option value="{{ $profile->profile_id }}"
                                                                {{ ($member['profile_id'] ?? '') == $profile->profile_id ? 'selected' : '' }}>
                                                                {{ $profile->user->name }} - {{ $profile->nim }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    @error('members.' . $index . '.profile_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Team Role</label>

                                                    <input type="text"
                                                        name="members[{{ $index }}][team_role]"
                                                        class="form-control"
                                                        value="{{ $member['team_role'] ?? '' }}"
                                                        placeholder="Enter team role">
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">
                                                        Status <span class="text-danger">*</span>
                                                    </label>

                                                    <select name="members[{{ $index }}][status]"
                                                        class="form-select">
                                                        <option value="Active"
                                                            {{ ($member['status'] ?? 'Active') == 'Active' ? 'selected' : '' }}>
                                                            Active
                                                        </option>

                                                        <option value="Exited"
                                                            {{ ($member['status'] ?? '') == 'Exited' ? 'selected' : '' }}>
                                                            Exited
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Joined At</label>

                                                    <input type="datetime-local"
                                                        name="members[{{ $index }}][joined_at]"
                                                        class="form-control"
                                                        value="{{ $member['joined_at'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @error('members')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                            @error('members.*')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <template id="member-template">
                                <div class="card mb-3 member-item">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="fw-bold mb-0 member-title"></h6>

                                        <button type="button"
                                            class="btn btn-sm btn-danger remove-member ms-auto">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>

                                    <div class="card-body">
                                        <div class="row">
                                            <input type="hidden" name="members[__INDEX__][team_member_id]" value="">

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    User <span class="text-danger">*</span>
                                                </label>

                                                <select name="members[__INDEX__][profile_id]"
                                                    class="form-select">
                                                    <option value="" selected disabled>-- Select Student --</option>

                                                    @foreach ($profiles as $profile)
                                                        <option value="{{ $profile->profile_id }}">
                                                            {{ $profile->user->name }} - {{ $profile->nim }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Team Role</label>

                                                <input type="text"
                                                    name="members[__INDEX__][team_role]"
                                                    class="form-control"
                                                    placeholder="Enter team role">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    Status <span class="text-danger">*</span>
                                                </label>

                                                <select name="members[__INDEX__][status]"
                                                    class="form-select">
                                                    <option value="Active" selected>Active</option>
                                                    <option value="Exited">Exited</option>
                                                </select>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Joined At</label>

                                                <input type="datetime-local"
                                                    name="members[__INDEX__][joined_at]"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('teams.index') }}" class="btn btn-sm btn-secondary me-2">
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
            let memberIndex = {{ count($oldMembers) }};

            function updateMemberTitles() {
                $('#members-container .member-item').each(function(index) {
                    $(this).find('.member-title').text('Member ' + (index + 1));
                });
            }

            $('#add-member').on('click', function() {
                let template = $('#member-template').html();
                template = template.replace(/__INDEX__/g, memberIndex);

                $('#members-container').append(template);

                memberIndex++;

                updateMemberTitles();
            });

            $('#members-container').on('click', '.remove-member', function() {
                if ($('#members-container .member-item').length > 1) {
                    $(this).closest('.member-item').remove();
                    updateMemberTitles();
                } else {
                    alert('At least one team member is required.');
                }
            });

            updateMemberTitles();
        });
    </script>
@endpush
