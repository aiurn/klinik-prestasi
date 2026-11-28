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
                <div class="d-flex">
                    <div class="me-auto bd-highlight">
                        <h4 class="fw-bold">
                            <i class="fa-solid fa-envelope"></i> {{ $page_title }}
                        </h4>
                    </div>

                    @if ($isBatchOpen)
                        <div class="bd-highlight">
                            <a href="{{ route('mentoring_requests.create') }}" class="btn btn-warning">
                                <i class="fa fa-plus me-2"></i> Add Mentoring Request
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <div class="content-header">
                    <div class="table-responsive">
                        <table id="table-mentoring-request" class="table table-striped table-hover">
                            <thead class="table-primary">
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Team</th>
                                    <th>Mentor</th>
                                    <th>Batch</th>
                                    <th>Deadline</th>
                                    <th>Competition Stage</th>
                                    <th>Mentoring Type</th>
                                    <th>Mentoring Detail</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($mentoringRequests as $mentoringRequest)
                                    <tr class="text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $mentoringRequest->team->team_id ?? '-' }}</td>
                                        <td>{{ $mentoringRequest->mentor->name ?? '-' }}</td>
                                        <td>{{ $mentoringRequest->batch->year ?? '-' }}</td>
                                        <td>{{ $mentoringRequest->deadline }}</td>
                                        <td>{{ $mentoringRequest->competition_stage }}</td>

                                        <td>
                                            @if ($mentoringRequest->workReview)
                                                <span class="badge bg-info-subtle text-info-emphasis">
                                                    Work Review
                                                </span>
                                            @elseif ($mentoringRequest->brainstorming)
                                                <span class="badge bg-primary-subtle text-primary-emphasis">
                                                    Brainstorming
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            @if ($mentoringRequest->workReview)
                                                <a href="{{ $mentoringRequest->workReview->work_link }}"
                                                    target="_blank"
                                                    class="btn btn-sm btn-info">
                                                    <i class="fas fa-link"></i> View Work
                                                </a>
                                            @elseif ($mentoringRequest->brainstorming)
                                                <span class="d-inline-block bg-primary-subtle text-primary-emphasis rounded p-2">
                                                    {{ $mentoringRequest->brainstorming->topics }}
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge
                                                {{ $mentoringRequest->mentoring_status == 'Diajukan' ? 'bg-warning text-dark' : '' }}
                                                {{ $mentoringRequest->mentoring_status == 'Sedang dicarikan mentor' ? 'bg-info' : '' }}
                                                {{ $mentoringRequest->mentoring_status == 'Closed' ? 'bg-success' : '' }}">
                                                {{ $mentoringRequest->mentoring_status }}
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('mentoring_requests.show', $mentoringRequest->mentoring_request_id) }}"
                                                class="btn btn-sm btn-success"
                                                data-bs-toggle="tooltip"
                                                title="Show Mentoring Request">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('mentoring_requests.edit', $mentoringRequest->mentoring_request_id) }}"
                                                class="btn btn-sm btn-warning"
                                                data-bs-toggle="tooltip"
                                                title="Edit Mentoring Request">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            @if (!$mentoringRequest->mentor_id)
                                                <a href="{{ route('mentoring_requests.assign_mentor', $mentoringRequest->mentoring_request_id) }}"
                                                    class="btn btn-sm btn-info"
                                                    data-bs-toggle="tooltip"
                                                    title="Assign Mentor">
                                                    <i class="fas fa-user-plus"></i>
                                                </a>
                                            @endif

                                            <button class="btn btn-sm btn-danger"
                                                data-bs-toggle="tooltip"
                                                title="Delete Mentoring Request"
                                                onclick="hapus('{{ route('mentoring_requests.destroy', $mentoringRequest->mentoring_request_id) }}', 'Mentoring Request')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            new DataTable("#table-mentoring-request", {
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                ordering: true,
                searching: true,
                paging: true
            });
        });

        function hapus(url, name) {
            Swal.fire({
                title: 'Are You Sure?',
                text: `You will not be able to recover this ${name} after deletion.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#aaa",
                confirmButtonText: "Delete"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                swalTimerSuccess(
                                    "Deleted!",
                                    `This ${name} has been deleted.`
                                );
                            } else {
                                swalTimerError(
                                    "Error",
                                    `Failed to delete this ${name}.`
                                );
                            }
                        },
                        error: function(xhr) {
                            swalTimerError(
                                "Error",
                                "An error occurred while deleting this data."
                            );
                        }
                    });
                }
            });
        }

        // SWAL WITH TIMER SUCCESS
        function swalTimerSuccess(title, text) {
            Swal.fire({
                title: title,
                text: text,
                icon: "success",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            }).then(() => {
                location.reload();
            });
        }

        // SWAL WITH TIMER ERROR
        function swalTimerError(title, text) {
            Swal.fire({
                title: title,
                text: text,
                icon: "error",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        }
    </script>
@endpush
