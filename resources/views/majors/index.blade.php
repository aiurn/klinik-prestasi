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
                            <i class="fa-solid fa-graduation-cap"></i> {{ $page_title }}
                        </h4>
                    </div>

                    <div class="bd-highlight">
                        <a href="{{ route('majors.create') }}" class="btn btn-warning">
                            <i class="fa fa-plus me-2"></i> Add Major
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="content-header">
                    <div class="table-responsive">
                        <table id="table-major" class="table table-striped table-hover">
                            <thead class="table-primary">
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Major Code</th>
                                    <th>Major Name</th>
                                    <th>Faculty</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($majors as $major)
                                    <tr class="text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $major->code }}</td>
                                        <td>{{ $major->name }}</td>
                                        <td>{{ $major->faculty->name }}</td>

                                        <td>
                                            <a href="{{ route('majors.show', $major->major_id) }}"
                                                class="btn btn-sm btn-success"
                                                data-bs-toggle="tooltip"
                                                title="Show Major">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('majors.edit', $major->major_id) }}"
                                                class="btn btn-sm btn-warning"
                                                data-bs-toggle="tooltip"
                                                title="Edit Major">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button class="btn btn-sm btn-danger"
                                                data-bs-toggle="tooltip"
                                                title="Delete Major"
                                                onclick="hapus('{{ route('majors.destroy', $major->major_id) }}', 'Major')">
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
            new DataTable("#table-major", {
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
