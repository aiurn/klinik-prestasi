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
                            <i class="fa-solid fa-users"></i> {{ $page_title }}
                        </h4>
                    </div>

                    <div class="bd-highlight">
                        <a href="{{ route('teams.create') }}" class="btn btn-warning">
                            <i class="fa fa-plus me-2"></i> Add Team
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="content-header">
                    <div class="table-responsive">
                        <table id="table-team" class="table table-striped table-hover">
                            <thead class="table-primary">
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Competition</th>
                                    <th>Post ID</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($teams as $team)
                                    <tr class="text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $team->competition->competition_name ?? '-' }}</td>
                                        <td>{{ $team->post ? 'Post #' . $team->post->post_id : '-' }}</td>

                                        <td>
                                            <a href="{{ route('teams.show', $team->team_id) }}"
                                                class="btn btn-sm btn-success"
                                                data-bs-toggle="tooltip"
                                                title="Show Team">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('teams.edit', $team->team_id) }}"
                                                class="btn btn-sm btn-warning"
                                                data-bs-toggle="tooltip"
                                                title="Edit Team">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button class="btn btn-sm btn-danger"
                                                data-bs-toggle="tooltip"
                                                title="Delete Team"
                                                onclick="hapus('{{ route('teams.destroy', $team->team_id) }}', 'Team')">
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
            new DataTable("#table-team", {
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