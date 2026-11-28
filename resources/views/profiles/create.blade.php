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
                    <i class="fa-solid fa-id-card"></i> {{ $page_title }}
                </h4>
            </div>

            <form action="{{ route('profiles.store') }}" method="POST">
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col">

                            {{-- Pilih akun mahasiswa --}}
                            <div class="mb-3">
                                <label for="user_id" class="form-label">
                                    Student Account <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('user_id') is-invalid @enderror"
                                    id="user_id"
                                    name="user_id">
                                    <option value="" selected disabled>-- Select Student Account --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->user_id }}"
                                            {{ old('user_id') == $user->user_id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->username }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Student Code --}}
                            <div class="mb-3">
                                <label for="code" class="form-label">
                                    Student Code <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('code') is-invalid @enderror"
                                    id="code"
                                    name="code"
                                    value="{{ old('code') }}"
                                    placeholder="Select Batch to generate Student Code..."
                                    readonly>
                                @error('code')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- NIM --}}
                            <div class="mb-3">
                                <label for="nim" class="form-label">
                                    NIM <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control @error('nim') is-invalid @enderror"
                                    id="nim"
                                    name="nim"
                                    value="{{ old('nim') }}"
                                    placeholder="Input NIM...">
                                @error('nim')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Batch --}}
                            <div class="mb-3">
                                <label for="batch_id" class="form-label">
                                    Batch <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('batch_id') is-invalid @enderror"
                                    id="batch_id"
                                    name="batch_id">
                                    <option value="" selected disabled>-- Select Batch --</option>
                                    @foreach ($batches as $batch)
                                        <option value="{{ $batch->batch_id }}"
                                            {{ old('batch_id') == $batch->batch_id ? 'selected' : '' }}>
                                            {{ $batch->year }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('batch_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Faculty --}}
                            <div class="mb-3">
                                <label for="faculty_id" class="form-label">
                                    Faculty <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('faculty_id') is-invalid @enderror"
                                    id="faculty_id"
                                    name="faculty_id">
                                    <option value="" selected disabled>-- Select Faculty --</option>
                                    @foreach ($faculties as $faculty)
                                        <option value="{{ $faculty->faculty_id }}"
                                            {{ old('faculty_id') == $faculty->faculty_id ? 'selected' : '' }}>
                                            {{ $faculty->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('faculty_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Major --}}
                            <div class="mb-3">
                                <label for="major_id" class="form-label">Major</label>
                                <select class="form-select @error('major_id') is-invalid @enderror"
                                    id="major_id"
                                    name="major_id"
                                    disabled>
                                    <option value="" selected disabled>-- Select Major --</option>
                                </select>
                                @error('major_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Portfolio --}}
                            <div class="mb-3">
                                <label for="portfolio" class="form-label">Portfolio</label>
                                <input type="text"
                                    class="form-control @error('portfolio') is-invalid @enderror"
                                    id="portfolio"
                                    name="portfolio"
                                    value="{{ old('portfolio') }}"
                                    placeholder="Input Portfolio Link...">
                                @error('portfolio')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('profiles.index') }}" class="btn btn-sm btn-secondary me-2">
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

        const oldMajorId = @json(old('major_id'));

        function loadMajors(facultyId, selectedMajorId = null) {
            majorSelect.empty();
            majorSelect.append('<option value="" selected disabled>-- Select Major --</option>');

            if (!facultyId) {
                majorSelect.prop('disabled', true);
                return;
            }

            majorSelect.prop('disabled', true);

            $.ajax({
                url: "{{ route('profiles.getMajors', ':faculty_id') }}"
                    .replace(':faculty_id', facultyId),
                type: 'GET',
                dataType: 'json',
                success: function (majors) {
                    $.each(majors, function (key, major) {
                        const selected = major.major_id == selectedMajorId ? 'selected' : '';

                        majorSelect.append(
                            `<option value="${major.major_id}" ${selected}>
                                ${$('<div>').text(major.name).html()}
                            </option>`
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
            loadMajors($(this).val());
        });

        // Mengembalikan pilihan major jika validasi gagal.
        if (facultySelect.val()) {
            loadMajors(facultySelect.val(), oldMajorId);
        }

        // Membuat student code berdasarkan batch.
        $('#batch_id').on('change', function () {
            const batchId = $(this).val();
            const codeInput = $('#code');

            codeInput.val('Generating...');

            $.ajax({
                url: "{{ route('profiles.getNextCode', ':batch_id') }}"
                    .replace(':batch_id', batchId),
                type: 'GET',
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

        // Generate ulang code jika batch sudah terpilih setelah validasi gagal.
        if ($('#batch_id').val()) {
            $('#batch_id').trigger('change');
        }
    });
</script>
@endpush
