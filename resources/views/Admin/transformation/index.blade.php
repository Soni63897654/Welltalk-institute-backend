@extends('Admin.layouts.app')

@section('title','Transformation Stages')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* Modern Card Styling */
.custom-card {
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

/* Modern Input Styling */
.custom-input {
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    padding: 10px 15px;
    font-size: 14px;
    color: #4b5563;
    transition: all 0.2s;
}
.custom-input:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    outline: none;
}
.custom-input::placeholder {
    color: #9ca3af;
}

/* Typography & Labels */
.form-label {
    font-size: 13px;
    font-weight: 500;
    color: #6b7280;
    margin-bottom: 6px;
}
.text-danger {
    color: #ef4444 !important;
}

/* Custom Button */
.btn-purple {
    background-color: #5a5ce6;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 10px 30px;
    font-weight: 500;
    font-size: 15px;
    transition: 0.3s;
}
.btn-purple:hover {
    background-color: #4a4cd6;
    color: #fff;
}

/* Modal Styling */
.modal-content {
    border-radius: 16px;
    border: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.modal-header {
    border-bottom: none;
    padding: 20px 20px 0 20px;
}
.modal-footer {
    border-top: none;
    padding: 0 20px 20px 20px;
    justify-content: center;
}

/* Custom File Upload Styling */
.file-upload-wrapper {
    display: flex;
    align-items: center;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    background-color: #fff;
}
.file-upload-btn {
    background-color: #f9fafb;
    border-right: 1px solid #e5e7eb;
    padding: 10px 15px;
    font-size: 14px;
    color: #374151;
    font-weight: 500;
}
.file-upload-text {
    padding: 10px 15px;
    font-size: 14px;
    color: #9ca3af;
    flex-grow: 1;
}
.preview-box {
    width: 80px;
    height: 80px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f9fafb;
    text-align: center;
    overflow: hidden;
}
.preview-box span {
    font-size: 10px;
    color: #9ca3af;
    font-weight: 600;
}
.preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
</style>

<div class="container mt-4">

    {{-- CARD --}}
    <div class="card custom-card">

        {{-- HEADER --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold text-dark">Transformation Stages</h5>
            <button class="btn btn-purple btn-sm" onclick="openModal()">
                <i class="fa fa-plus me-1"></i> Add Stage
            </button>
        </div>

        {{-- BODY --}}
        <div class="card-body">

            {{-- SEARCH --}}
            <div class="text-end mb-4">
                <input type="text" id="search" class="form-control custom-input d-inline-block shadow-sm" style="width:300px;" placeholder="Search...">
            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table align-middle text-nowrap">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th class="fw-medium">Image</th>
                            <th class="fw-medium">Title</th>
                            <th class="fw-medium">Slug</th>
                            <th class="fw-medium">Order</th>
                            <th class="fw-medium">Status</th>
                            <th class="fw-medium text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody id="stageTable" class="border-top-0"></tbody>
                </table>
            </div>

            <div class="text-end mt-4" id="pagination"></div>

        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="stageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form id="stageForm" enctype="multipart/form-data" class="w-100">
            @csrf

            <div class="modal-content">

                {{-- HEADER --}}
                <div class="modal-header position-relative">
                    <h5 class="modal-title w-100 text-center fw-bold" id="modalTitle">Add Stage</h5>
                    <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal"></button>
                </div>

                {{-- BODY --}}
                <div class="modal-body p-4">

                    <input type="hidden" id="stage_id" name="stage_id">

                    <div class="row g-4">

                        {{-- Title --}}
                        <div class="col-md-6">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control custom-input" placeholder="e.g., Transformation Stage 1">
                        </div>

                        {{-- Icon --}}
                        <div class="col-md-6">
                            <label class="form-label">Icon Class</label>
                            <input type="text" name="icon_class" id="icon_class" class="form-control custom-input" placeholder="e.g., fa fa-book">
                        </div>

                        {{-- Video URL --}}
                        <div class="col-md-6">
                            <label class="form-label">Video URL</label>
                            <input type="url" name="video_url" id="video_url" class="form-control custom-input" placeholder="https://example.com/video">
                        </div>

                        {{-- Sort Order --}}
                        <div class="col-md-6">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control custom-input" placeholder="e.g., 1">
                        </div>

                        {{-- Custom File Upload --}}
                        <div class="col-md-12">
                            <label class="form-label">Stage Thumbnail / Banner</label>
                            <div class="d-flex align-items-center gap-3">
                                {{-- Clickable Wrapper --}}
                                <div class="file-upload-wrapper w-100" onclick="document.getElementById('image').click()">
                                    <div class="file-upload-btn">Choose File</div>
                                    <div class="file-upload-text" id="fileNameText">No file chosen</div>
                                </div>
                                {{-- Hidden Input --}}
                                <input type="file" name="image" id="image" class="d-none" accept="image/*">
                                
                                {{-- Preview Box --}}
                                <div class="preview-box">
                                    <span id="previewText">PREVIEW</span>
                                    <img id="preview" src="" style="display:none;">
                                </div>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control custom-input" rows="3" placeholder="Enter stage description (optional)"></textarea>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-12">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select custom-input">
                                <option value="1">Publish</option>
                                <option value="0">Draft</option>
                            </select>
                        </div>

                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="modal-footer pb-4">
                    <button type="button" class="btn btn-purple" onclick="saveStage()">
                        <i class="fa fa-save me-1"></i> Save Stage
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<script>
let validator;

$(document).ready(function () {
    loadData();

    $('#search').on('keyup', function () {
        loadData(1);
    });

    /* IMAGE UPLOAD PREVIEW LOGIC */
    $('#image').on('change', function () {
        let file = this.files[0];
        if (file) {
            $('#fileNameText').text(file.name);
            let reader = new FileReader();
            reader.onload = function (e) {
                $('#preview').attr('src', e.target.result).show();
                $('#previewText').hide();
            };
            reader.readAsDataURL(file);
        } else {
            $('#fileNameText').text('No file chosen');
            $('#preview').hide();
            $('#previewText').show();
        }
    });

    /* VALIDATION */
    validator = $("#stageForm").validate({
        rules: {
            title: { required: true, minlength: 3 },
            status: { required: true },
            sort_order: { number: true },
            video_url: { url: true }
        },
        messages: {
            title: "Enter valid title (at least 3 characters)",
            status: "Select status",
            sort_order: "Enter a valid sort order number",
            video_url: "Please enter a valid URL layout"
        },
        errorClass: "text-danger text-sm mt-1 d-block",
        errorElement: "span"
    });
});

/* LOAD DATA */
function loadData(page = 1) {
    $.ajax({
        url: "{{ route('transformationStages.fetch') }}",
        type: "GET",
        data: {
            search: $('#search').val(),
            page: page
        },
        success: function (res) {
            let rows = '';
            $.each(res.data, function (i, item) {
                let img = item.image 
                    ? '/uploads/transformation/' + item.image 
                    : '/assets/images/default.png';

                let status = item.status == 1 
                    ? '<span class="badge bg-success rounded-pill px-3 py-2">Publish</span>' 
                    : '<span class="badge bg-secondary rounded-pill px-3 py-2">Draft</span>';

                rows += `
                    <tr>
                        <td><img src="${img}" width="40" height="40" class="rounded object-fit-cover"></td>
                        <td class="fw-medium text-dark">${item.title}</td>
                        <td class="text-muted">${item.slug}</td>
                        <td class="text-muted">${item.sort_order}</td>
                        <td>${status}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light text-primary me-1" onclick="editStage(${item.id})">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-light text-danger" onclick="deleteStage(${item.id})">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            $('#stageTable').html(rows);
            renderPagination(res);
        }
    });
}

/* PAGINATION */
function renderPagination(res) {
    let html = '';
    if (res.last_page > 1) {
        for (let i = 1; i <= res.last_page; i++) {
            html += `<button class="btn btn-sm m-1 ${i == res.current_page ? 'btn-purple' : 'btn-light text-secondary'}" onclick="loadData(${i})">${i}</button>`;
        }
    }
    $('#pagination').html(html);
}

/* OPEN MODAL */
function openModal() {
    $("#stageForm")[0].reset();
    validator.resetForm();
    $('#stage_id').val('');
    
    // Reset file UI
    $('#fileNameText').text('No file chosen');
    $('#preview').hide();
    $('#previewText').show();

    $('#modalTitle').text('Add Stage');
    $('#stageModal').modal('show');
}

/* SAVE */
function saveStage() {
    if (!$("#stageForm").valid()) return;

    let id = $('#stage_id').val();
    let formData = new FormData();
    
    formData.append('_token', '{{ csrf_token() }}');
    if(id) {
        formData.append('id', id);
    }
    
    formData.append('title', $('#title').val());
    formData.append('icon_class', $('#icon_class').val());
    formData.append('video_url', $('#video_url').val());
    formData.append('sort_order', $('#sort_order').val());
    formData.append('description', $('#description').val());
    formData.append('status', $('#status').val());

    if ($('#image')[0].files[0]) {
        formData.append('image', $('#image')[0].files[0]);
    }

    // Fix: Dynamically switch route based on whether it is a Create or Update
    let url = id ? "{{ route('transformationStages.update') }}" : "{{ route('transformationStages.store') }}"; 

    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            $('#stageModal').modal('hide');
            loadData();
            Swal.fire('Saved!', res.message, 'success');
        },
        error: function(err) {
            Swal.fire('Error', 'Something went wrong processing your request.', 'error');
        }
    });
}

/* EDIT */
function editStage(id) {
    validator.resetForm();
    $.post("{{ route('transformationStages.edit') }}", {
        _token: "{{ csrf_token() }}",
        id: id
    }, function (data) {
        $('#stage_id').val(data.id);
        $('#title').val(data.title);
        $('#icon_class').val(data.icon_class);
        $('#video_url').val(data.video_url);
        $('#sort_order').val(data.sort_order);
        $('#description').val(data.description);
        $('#status').val(data.status);

        if (data.image) {
            $('#fileNameText').text('Image already uploaded');
            $('#preview').attr('src', '/uploads/transformation/' + data.image).show();
            $('#previewText').hide();
        } else {
            $('#fileNameText').text('No file chosen');
            $('#preview').hide();
            $('#previewText').show();
        }

        $('#modalTitle').text('Edit Stage');
        $('#stageModal').modal('show');
    });
}

/* DELETE */
function deleteStage(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This process cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("{{ route('transformationStages.destroy') }}", {
                _token: "{{ csrf_token() }}",
                id: id
            }, function (res) {
                loadData();
                Swal.fire('Deleted!', res.message, 'success');
            });
        }
    });
}
</script>
@endpush