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

            <form action="{{ route('users.update', $user->user_id) }}" method="post">
                @method('patch')
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label for="code" class="form-label">
                                    Student Code <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control"
                                    id="code"
                                    name="code"
                                    value="{{ old('code', $user->code) }}"
                                    placeholder="Select Batch to generate Student Code..."
                                    readonly>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Student Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    placeholder="Input Student Name...">
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    Username <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('username') is-invalid @enderror"
                                    id="username"
                                    name="username"
                                    value="{{ old('username', $user->username) }}"
                                    placeholder="Input Username...">
                                @error('username')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="Input Email...">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nim" class="form-label">
                                    NIM <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('nim') is-invalid @enderror"
                                    id="nim"
                                    name="nim"
                                    value="{{ old('nim', $user->nim) }}"
                                    placeholder="Input NIM...">
                                @error('nim')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="batch_id" class="form-label">
                                    Batch <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('batch_id') is-invalid @enderror"
                                    id="batch_id"
                                    name="batch_id">
                                    <option value="" selected disabled>Select Batch</option>
                                    @foreach ($batches as $batch)
                                        <option value="{{ $batch->batch_id }}"
                                            {{ $batch->batch_id == old('batch_id', $user->batch_id) ? 'selected' : '' }}>
                                            {{ $batch->year }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('batch_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="faculty_id" class="form-label">
                                    Faculty <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('faculty_id') is-invalid @enderror"
                                    id="faculty_id"
                                    name="faculty_id">
                                    <option value="" selected disabled>Select Faculty</option>
                                    @foreach ($faculties as $faculty)
                                        <option value="{{ $faculty->faculty_id }}"
                                            {{ $faculty->faculty_id == old('faculty_id', $user->faculty_id) ? 'selected' : '' }}>
                                            {{ $faculty->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('faculty_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="major_id" class="form-label">
                                    Major <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('major_id') is-invalid @enderror"
                                    id="major_id"
                                    name="major_id"
                                    disabled>
                                    <option value="" selected disabled>Select Major</option>
                                </select>
                                @error('major_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    Password
                                </label>
                                <input type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    placeholder="Leave blank if you don't want to change password...">
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3" id="password-confirmation-group" style="display: none;">
                                <label for="password_confirmation" class="form-label">
                                    Confirm Password
                                </label>
                                <input type="password"
                                    class="form-control"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Confirm New Password...">
                                @error('password_confirmation')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="portfolio" class="form-label">
                                    Portfolio
                                </label>
                                <input type="text"
                                    class="form-control @error('portfolio') is-invalid @enderror"
                                    id="portfolio"
                                    name="portfolio"
                                    value="{{ old('portfolio', $user->portfolio) }}"
                                    placeholder="Input Portfolio Link...">
                                @error('portfolio')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-secondary me-2">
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
        $(document).ready(function () {
            const facultySelect = $('#faculty_id');
            const majorSelect = $('#major_id');

            const oldMajorId = @json(old('major_id', $user->major_id));
            const currentBatchId = @json($user->batch_id);

            // Load Major based on selected Faculty
            function loadMajors(facultyId, selectedMajorId = null) {
                majorSelect.empty();
                majorSelect.append('<option value="" selected disabled>Select Major</option>');

                if (!facultyId) {
                    majorSelect.prop('disabled', true);
                    return;
                }

                majorSelect.prop('disabled', true);

                $.ajax({
                    url: "{{ route('users.majors', ':faculty_id') }}".replace(':faculty_id', facultyId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (majors) {
                        $.each(majors, function (key, major) {
                            const selected = major.major_id == selectedMajorId ? 'selected' : '';

                            majorSelect.append(
                                `<option value="${major.major_id}" ${selected}>${$('<div>').text(major.name).html()}</option>`
                            );
                        });

                        majorSelect.prop('disabled', false);
                    },
                    error: function () {
                        majorSelect.prop('disabled', true);
                        alert('Failed to load majors. Please try again.');
                    }
                });
            }

            facultySelect.on('change', function () {
                const facultyId = $(this).val();
                loadMajors(facultyId);
            });

            // Restore the selected Major when the Edit page is opened
            if (facultySelect.val()) {
                loadMajors(facultySelect.val(), oldMajorId);
            }

            // Show Confirm Password only when Password is filled
            $('#password').on('input', function () {
                if ($(this).val().length > 0) {
                    $('#password-confirmation-group').slideDown();
                } else {
                    $('#password-confirmation-group').slideUp();
                    $('#password_confirmation').val('');
                }
            });

            // Generate a new Student Code if Batch is changed
            $('#batch_id').on('change', function () {
                const batchId = $(this).val();
                const codeInput = $('#code');

                // Keep the existing code if the Batch has not changed
                if (batchId == currentBatchId) {
                    codeInput.val(@json($user->code));
                    return;
                }

                codeInput.val('Generating...');

                $.ajax({
                    url: "{{ route('users.next-code', ':batch_id') }}".replace(':batch_id', batchId),
                    type: 'GET',
                    data: {
                        exclude_user_id: {{ $user->user_id }}
                    },
                    dataType: 'json',
                    success: function (response) {
                        codeInput.val(response.code);
                    },
                    error: function () {
                        codeInput.val('');
                        alert('Failed to generate Student Code. Please try again.');
                    }
                });
            });
        });
    </script>
@endpush