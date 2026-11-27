<!-- jQuery -->
<script src="{{ asset('assets/admin_lte/plugins/jquery/jquery.min.js') }}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('assets/admin_lte/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/admin_lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- ChartJS -->
<script src="{{ asset('assets/admin_lte/plugins/chart.js/Chart.min.js') }}"></script>
<!-- Sparkline -->
<script src="{{ asset('assets/admin_lte/plugins/sparklines/sparkline.js') }}"></script>
<!-- JQVMap -->
{{-- <script src="{{ asset("assets/admin_lte/plugins/jqvmap/jquery.vmap.min.js") }}"></script> --}}
{{-- <script src="{{ asset("assets/admin_lte/plugins/jqvmap/maps/jquery.vmap.usa.js") }}"></script> --}}
<!-- jQuery Knob Chart -->
<script src="{{ asset('assets/admin_lte/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<!-- daterangepicker -->
<script src="{{ asset('assets/admin_lte/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/admin_lte/plugins/daterangepicker/daterangepicker.js') }}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{ asset('assets/admin_lte/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}">
</script>
<!-- Summernote -->
<script src="{{ asset('assets/admin_lte/plugins/summernote/summernote-bs4.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('assets/admin_lte/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('assets/admin_lte/dist/js/adminlte.js') }}"></script>

{{-- Demo dan Dashboard JS tidak dimuat secara global --}}

<!-- Bootstrap Js -->
<script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
{{-- jQuery --}}
{{-- <script src="{{ asset('assets/jquery/jquery-3.7.1.min.js') }}"></script> --}}
{{-- datatable --}}
{{-- <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script> --}}
<!-- DataTables Core -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<!-- DataTables Bootstrap 5 -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
{{-- axios --}}
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
{{-- sweetalert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- select2 --}}
{{-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.0/dist/jquery.slim.min.js"></script> --}}
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- jquery confirm --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
{{-- jquery mask --}}
{{-- <script src="{{ asset('assets/jqery_mask/dist/jquery.mask.min.js') }}"></script> --}}
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script> --}}
<!-- Tambahkan pdf.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js"></script>
{{-- fullcalendar --}}
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.15/index.global.min.js'></script>
{{-- popper bootstrap (hanya karena pake file bootstrap 4 versi min.js) --}}
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>


<script>
    document.addEventListener("DOMContentLoaded", () => {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
});


    // Fungsi untuk merender PDF ke dalam canvas
    function renderPDF(url) {
        let canvas = $('#pdf-preview')[0]
        let context = canvas.getContext('2d')

        pdfjsLib.getDocument(url).promise.then(function(pdf) {
            // Render halaman pertama
            pdf.getPage(1).then(function(page) {
                const viewport = page.getViewport({
                    scale: 1.5
                })
                canvas.width = viewport.width
                canvas.height = viewport.height

                const renderContext = {
                    canvasContext: context,
                    viewport: viewport,
                }
                page.render(renderContext)
            })
        }).catch(function(error) {
            console.error('Error saat memuat PDF:', error)
        })
    }

    function previewPDF(e) {
        const file = event.target.files[0]
        let canvas = $('#pdf-preview')[0]
        let context = canvas.getContext('2d')
        if (file && file.type === 'application/pdf') {
            const fileReader = new FileReader()

            fileReader.onload = function() {
                const typedArray = new Uint8Array(this.result)
                pdfjsLib.getDocument(typedArray).promise.then(function(pdf) {
                    pdf.getPage(1).then(function(page) {
                        const viewport = page.getViewport({
                            scale: 1.5
                        })
                        canvas.width = viewport.width
                        canvas.height = viewport.height

                        const renderContext = {
                            canvasContext: context,
                            viewport: viewport,
                        }
                        page.render(renderContext)
                    })
                })
            }

            fileReader.readAsArrayBuffer(file)
        } else {
            alert('Silakan unggah file PDF yang valid.')
        }
    }

    function hapus(url, name) {
        Swal.fire({
            title: `Are You Sure?`,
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
                            swalTimerSuccess("Deleted!", `This ${name} will be deleted.`,
                                "success")
                        } else {
                            swalTimerError("Eror", `Failed delete this ${name}.`, "error")
                        }
                    },
                    error: function() {
                        swalTimerError("Eror", error, "error")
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

    // SWALL WITH TIMER ERROR
    function swalTimerError(title, text) {
        Swal.fire({
            title: title,
            text: text,
            icon: "error",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        })
    }

    // modal show corrective maintenance
    function showModalMaintenance(icon, title, url, pdfUrl) {
        $.confirm({
            icon: icon,
            title: `Info ${title}`,
            content: `url:${url}`,
            columnClass: 'col-6',
            closeIcon: true,
            buttons: {
                download_pdf: {
                    text: '<i class="fa-solid fa-file-pdf"></i> Download PDF',
                    btnClass: 'btn-danger',
                    action: function() {
                        window.open(pdfUrl, '_blank');
                    },
                },
            },

        })
    }

    // modal technician
    function modalAddTechnician() {
        $.confirm({
            icon: 'fa-solid fa-helmet-safety',
            title: 'Add Technician',
            content: 'url:/modal-technician',
            columnClass: 'col-md-6',
            buttons: {
                cancel: {
                    btnClass: 'btn-secondary',
                },
                save: {
                    btnClass: 'btn-blue',
                    action: function() {
                        let formTechnician = this.$content.find('form')
                        let dataTechnician = new FormData(formTechnician[0])

                        if (!formTechnician.length) {
                            $.alert('Form not found')
                            return false // jangan tutup modal
                        }

                        axios.post(formTechnician.attr('action'), dataTechnician)
                            .then(function(response) {
                                $.alert('Technician successfully added!');
                                $('#technician').append(new Option(response.data.name, response
                                    .data.id
                                )); // menambahkan data yg baru ditambahkan ke dalam dropdown
                                $('.jconfirm').remove() // tutup modal secara paksa
                            })
                            .catch(function(error) {
                                // tampilkan error dari server
                                if (error.response && error.response.status === 422) {
                                    let errors = error.response.data.errors;
                                    let errorMessage = '';
                                    for (let key in errors) {
                                        errorMessage += `${errors[key].join(', ')}\n`;
                                    }
                                    $.alert(errorMessage);
                                } else {
                                    $.alert('Failed to add technician.');
                                }
                            });

                        return false // jangan tutup modal
                    }
                },
            }
        })
    }

    // modal task
    function modalAddTask() {
        $.confirm({
            icon: 'fa-solid fa-list-check',
            title: 'Add Task',
            content: 'url:/modal-task',
            columnClass: 'col-md-6',
            buttons: {
                cancel: {
                    btnClass: 'btn-secondary',
                },
                save: {
                    btnClass: 'btn-blue',
                    action: function() {
                        let formTask = this.$content.find('form')
                        let dataTask = new FormData(formTask[0])

                        if (!formTask.length) {
                            $.alert('Form not found')
                            return false // jangan tutup modal
                        }

                        axios.post(formTask.attr('action'), dataTask).then(function(response) {
                            $.alert('Task successfully added!')
                            $('#task').append(new Option(response.data.name, response.data
                                .id))
                            $('.jconfirm').remove() // tutup modal scr paksa
                        }).catch(function(error) {
                            if (error.response && error.response.status == 422) {
                                let errors = error.response.data.errors
                                let errorMessage = ''
                                for (let key in errors) {
                                    errorMessage += `${errors[key].join(', ')}\n`
                                }
                                $.alert(errorMessage)
                            } else {
                                $.alert('Failed to add task')
                            }
                        })

                        return false // jangan tutup modal
                    }
                }
            },
        })
    }

    // modal tool
    function modalAddTool() {
        $.confirm({
            icon: 'fa-solid fa-toolbox',
            title: 'Add Tool',
            content: 'url:/modal-tool',
            columnClass: 'col-md-6',
            buttons: {
                cancel: {
                    btnClass: 'btn-secondary',
                },
                save: {
                    btnClass: 'btn-blue',
                    action: function() {
                        let formTool = this.$content.find('form')
                        let dataTool = new FormData(formTool[0])

                        if (!formTool.length) {
                            $.alert('Form not found')
                            return false // jangan tutup modal
                        }

                        axios.post(formTool.attr('action'), dataTool).then(function(response) {
                            $.alert('Tool successfully added!')
                            $('#tool').append(new Option(response.data.name, response.data
                                .id))
                            $('.jconfirm').remove() // tutup modal scr paksa
                        }).catch(function(error) {
                            if (error.response && error.response.status == 422) {
                                let errors = error.response.data.errors
                                let errorMessage = ''
                                for (let key in errors) {
                                    errorMessage += `${errors[key].join(', ')}\n`
                                }
                                $.alert(errorMessage)
                            } else {
                                $.alert('Failed to add tool')
                            }
                        })

                        return false // jangan tutup modal
                    }
                }
            }
        })
    }

    // validasi yg dihide pada maintenances
    function validateEndDate() {
        if ($('input[name="end_date"]').hasClass('is-invalid')) {
            $('#ends-on').show();
        }
    }

    let floorIndex = $('.floor').length
    $(document).on('click', '.addFloor', function() {
        floorIndex++
        // layout untuk tambahan field floor
        let layoutFloor = `
                <div class="row floor" data-index="${floorIndex}">
                    <div class="col-5">
                        <div class="row mb-3">
                            <div class="col-4">
                                <input type="text" class="form-control" name="floor_code[${floorIndex}]" placeholder="Floor Code...">
                            </div>
                            <div class="col-6">
                                <input type="text" class="form-control" name="floor_name[${floorIndex}]" placeholder="Floor Name...">
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn rmv-floor btn-danger mx-1 text-center"
                                    title="Delete Floor"><i class="fa-solid fa-trash-can"></i></button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-warning mb-3 ms-auto d-block addRoom">
                            <i class="fa fa-plus me-2"></i>Room
                        </button>
                    </div>
                    <div class="col-7 newRoom">
                            <div class="row room mb-3">
                                <div class="col-3">
                                    <input type="text" class="form-control" name="room_code[${floorIndex}][]" placeholder="Room Code...">
                                </div>
                                <div class="col-7">
                                    <input type="text" class="form-control" name="room_name[${floorIndex}][]" placeholder="Room Name...">
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-remove-row btn-danger mx-2 text-center rmv-room"
                                        title="Delete Room"><i class="fa-solid fa-trash-can"></i></button>
                                </div>
                            </div>
                    </div>
                </div>
            `
        // penambahan field layout floor yang baru
        $('#floor').append(layoutFloor)
    })

    // penambahan field layout room yang baru
    $(document).on('click', '.addRoom', function() {
        const index = $(this).closest('.floor').data('index')
        console.log(index)

        // layout untuk tambahan field room
        let layoutRoom = `
                <div class="row room mb-3">
                    <div class="col-3">
                        <input type="text" class="form-control" name="room_code[${index}][]" placeholder="Room Code...">
                    </div>
                    <div class="col-7">
                        <input type="text" class="form-control" name="room_name[${index}][]" placeholder="Room Name...">
                    </div>
                    <div class="col-2">
                        <button type="button" class="btn btn-remove-row btn-danger mx-2 text-center rmv-room"
                            title="Delete Room"><i class="fa-solid fa-trash-can"></i></button>
                    </div>
                </div>
        `
        $(this).parent().siblings('.newRoom').append(layoutRoom)
    })

    // menghapus baris floor
    $(document).on('click', '.rmv-floor', function() {
        $(this).closest('.floor').remove()
    })

    // menghapus baris room
    $(document).on('click', '.rmv-room', function() {
        $(this).closest('.room').remove()
    })

    // swal delete dalam edit location
    function swalDelete(title, name, url) {
        Swal.fire({
            title: 'Are You Sure?',
            text: `You will delete ${name} from ${title} and you will not be able to recover this`,
            icon: 'warning',
            allowOutsideClick: false,
            timerProgressBar: true,
            timer: 8000,
            showCancelButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#d33',
        }).then((result) => {
            if (result.isConfirmed) {
                axios.delete(url).then(function(response) {
                    if (response.data.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: `${name} from ${title} will be deleted.`,
                            icon: 'success',
                            showConfirmButton: false,
                            timerProgressBar: true,
                            timer: 3000
                        }).then(function() {
                            location.reload()
                        })
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: `Error while deleteing ${name} from ${title}`,
                            icon: 'error',
                        })
                    }
                })
            }
        }).catch(function(error) {
            let errors = error.response.data.errors;
            let errorMessage = '';
            for (let key in errors) {
                errorMessage += `${errors[key].join(', ')}\n`;
            }

            Swal.fire({
                title: 'Error!',
                text: errorMessage,
                icon: 'error'
            })
        })
    }

    function findTaskInTaskGroup() {
        let groupId = $('#taskgroup').val()
        let tasks = $('#task')

        axios.get(`/taskgroup/${groupId}`).then(response => {
            let findTasks = response.data
            let selectedTasks = []

            findTasks.forEach(function(task) {
                selectedTasks.push(task.id)
            })

            tasks.val(selectedTasks).trigger('change')
        }).catch(error => {
            console.log('Error fetching data:', error)
            Swal.fire({
                title: 'Error Fetching Data Floor',
                icon: 'error',
                text: error,
                timerProgressBar: true,
                timer: 8000,
            })
        })
    }

    function assetPreventive() {
        let countAssetSelected = $('#master_asset_id').find('option:selected').length
        $('#name_number_asset').empty()

        for (let i = 0; i < countAssetSelected; i++) {
            let nameNumberAsset = `
                    <div class="col-6 mb-2">
                                            {{-- ASSET NAME --}}
                                            <label for="asset_name" class="form-label">Asset Name</label>
                                            <input type="text" class="form-control asset_name" name="asset_name"
                                                placeholder="Choose Asset First..." readonly>
                                        </div>
                                        <div class="col-6 mb-2">
                                            {{-- ASSET CODE --}}
                                            <label for="asset_code" class="form-label">Asset Code</label>
                                            <input type="text" class="form-control asset_code" name="asset_code"
                                                placeholder="Choose Asset First..."readonly>
                                        </div>
                `

            $('#name_number_asset').append(nameNumberAsset)
        }

        $('#master_asset_id').find('option:selected').each(function(i, asset) {
            let assetText = $(asset).text()
            let split = assetText.split('-')
            $('.asset_name').eq(i).val(split[0])
            $('.asset_code').eq(i).val(split[1])
        })
    }

    function approveMaintenance(title, url, name) {
        Swal.fire({
            title: title,
            text: 'Are you sure want to approve this?',
            icon: 'question',
            allowOutsideClick: false,
            showCancelButton: true,
            confirmButtonText: `Approve <i class="fa-solid fa-thumbs-up ms-2"></i>`,
            confirmButtonColor: '#0dcaf0',
        }).then((result) => {
            if (result.isConfirmed) {
                axios.post(url).then((resp) => {
                    if (resp.data.success) {
                        swalTimerSuccess('Successfully Approved!',
                            `Action completed: ${name} was approved.`).then(() => {
                            location.reload()
                        })
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Can not approve this maintenance.',
                            icon: 'error'
                        })
                    }
                })
            }
        }).catch((error) => {
            let errors = error.response.data.errors
            let errorMessage = ''
            for (let key in errors) {
                errorMessage += `${errors[key].join(', ')}\n`
            }

            swalTimerError('Error!', errorMessage)
        })
    }

    function rejectMaintenance(title, url, name) {
        Swal.fire({
            title: title,
            icon: 'question',
            input: "textarea",
            inputPlaceholder: "Please provide the reason(s) for rejection...",
            allowOutsideClick: false,
            showCancelButton: true,
            confirmButtonText: `Reject <i class="fa-solid fa-thumbs-down ms-2"></i>`,
            confirmButtonColor: '#dc3545',
            showLoaderOnConfirm: true,
            preConfirm: async (value) => {
                if (!value) {
                    Swal.showValidationMessage("You need to input reasons!")
                    return false
                }
                try {
                    const response = await axios.post(url, {
                        reasons: value
                    })
                    if (response.data.success) {
                        swalTimerSuccess('Successfully Rejected!',
                            `Action completed: ${name} was rejected.`)
                    } else {
                        Swal.showValidationMessage("Rejection failed. Please try again.")
                    }
                } catch (error) {
                    if (error.response && error.response.data.errors) {
                        let errors = error.response.data.errors
                        let errorMessage = ''
                        for (let key in errors) {
                            errorMessage += `${errors[key].join(', ')}\n`
                        }
                        swalTimerError('Error!', errorMessage)
                    } else {
                        Swal.showValidationMessage(`Request failed: ${error.message}`)
                    }
                }
            },
        });
    }
</script>
@stack('scripts')
