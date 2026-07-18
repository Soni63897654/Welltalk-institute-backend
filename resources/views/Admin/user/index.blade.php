@extends('Admin.layouts.app')

@section('title','Core Modules')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* Modal Card Styling */
    .custom-modal-card {
        border: 1px solid #f1f1f4 !important;
        border-radius: 16px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        background-color: #ffffff;
    }

    /* Labels Styling */
    .custom-form-label {
        font-size: 0.88rem;
        font-weight: 500;
        color: #7e8299;
        margin-bottom: 6px;
        display: inline-block;
    }

    /* Spacious & Rounded Input Boxes */
    .custom-input-box {
        display: block;
        width: 100%;
        padding: 12px 16px !important;
        font-size: 0.95rem;
        font-weight: 500;
        line-height: 1.5;
        color: #181c32 !important;
        background-color: #ffffff;
        background-clip: padding-box;
        border: 1px solid #e1e3ea !important;
        border-radius: 8px !important;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    /* Smooth focus effect */
    .custom-input-box:focus {
        color: #181c32 !important;
        background-color: #ffffff;
        border-color: #5551E8 !important;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(85, 81, 232, 0.1) !important;
    }

    /* Premium Full-Width Save Button */
    .custom-primary-btn {
        background-color: #5551E8 !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        font-weight: 600;
        border: none;
        transition: background-color 0.2s ease;
    }
    .custom-primary-btn:hover {
        background-color: #4440c4 !important;
    }

    /* Precise Close Button Layout */
    .visual-close-btn {
        position: absolute;
        top: 24px;
        right: 24px;
        z-index: 2;
    }

    /* Clean Error Messaging Layout */
    .invalid-feedback {
        color: #f1416c !important;
        font-size: 0.825rem;
        margin-top: 5px;
        font-weight: 500;
        display: block; /* jQuery Validate और AJAX एरर्स दोनों के लिए ब्लॉक */
    }
    .is-invalid {
        border-color: #f1416c !important;
    }
</style>

<div class="container mt-3">
    <div class="card shadow-sm border-0" style="border-radius: 12px;">

        {{-- HEADER --}}
        <div class="card-header bg-white py-3" style="border-bottom: 1px solid #f1f1f4;">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">Core Modules (Specializations)</h5>
                <button class="btn btn-primary btn-sm px-3" style="border-radius: 6px;" onclick="openModal()">
                    <i class="fa fa-plus me-1"></i> Add Module
                </button>
            </div>
        </div>

        {{-- BODY --}}
        <div class="card-body">

            {{-- SEARCH --}}
            <div class="d-flex justify-content-end mb-3">
                <div style="width: 300px;">
                    <input type="text"
                        id="search"
                        class="form-control form-control-sm px-3 py-2"
                        style="border-radius: 6px; border: 1px solid #e1e3ea;"
                        placeholder="Search title...">
                </div>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle" style="border-color: #f1f1f4;">
                    <thead class="table-light">
                        <tr>
                            <th width="70" class="text-center">Image</th>
                            <th>Title</th>
                            <th width="120" class="text-center">Icon</th>
                            <th>Description</th>
                            <th width="120" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="specializationTableBody"></tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-end mt-3">
                <div id="pagination"></div>
            </div>

        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="specializationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal-card">

            <div class="modal-header border-0 pb-0 pt-4 px-4 position-relative">
                <h5 id="modalTitle" class="modal-title fs-5 fw-bold text-dark w-100 text-center">Add Module</h5>
                <button type="button" class="btn-close m-0 visual-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="specializationForm" onsubmit="return false;" enctype="multipart/form-data" novalidate>
                <div class="modal-body p-4">
                    <input type="hidden" id="specialization_id" name="id">

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="custom-form-label" for="title">Module Title <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control custom-input-box" placeholder="e.g., Stage Fear Removal">
                            <div class="invalid-feedback" id="error-title"></div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="custom-form-label" for="icon_class">Icon Class <span class="text-danger">*</span></label>
                            <input type="text" id="icon_class" name="icon_class" class="form-control custom-input-box" placeholder="e.g., fa-bolt, fa-microphone-lines">
                            <div class="invalid-feedback" id="error-icon_class"></div>
                        </div>
                    </div>

                    <div class="row align-items-center mb-4">
                        <div class="col-md-9">
                            <label class="custom-form-label" for="image">Module Cover Image <span class="text-danger">*</span></label>
                            <input type="file" id="image" name="image" class="form-control custom-input-box" accept="image/*">
                            <div class="invalid-feedback" id="error-image"></div>
                        </div>
                        <div class="col-md-3 text-center pt-3">
                            <div id="image_preview_container" style="display: none;">
                                <img id="image_preview" src="" alt="Preview" style="max-width: 100%; max-height: 75px; border-radius: 6px; border: 1px solid #e1e3ea;">
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="custom-form-label" for="description">Description <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" class="form-control custom-input-box" rows="4" placeholder="Enter core features..."></textarea>
                        <div class="invalid-feedback" id="error-description"></div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0 pb-4 px-4 justify-content-center">
                    <button type="submit" class="btn custom-primary-btn w-10 py-2" onclick="saveSpecialization()">
                        <i class="fa fa-save me-1"></i> Save Module
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>

<script>
let validator;

$(document).ready(function() {
    loadSpecializations();

    /* SEARCH */
    $('#search').on('keyup', function () {
        loadSpecializations(1);
    });

    /* LIVE PREVIEW */
    $('#image').on('change', function() {
        let file = this.files[0];
        if (file) {
            // फ़ाइल चुनते ही पुराना पुराना एरर छुपा दें
            $('#image').removeClass('is-invalid');
            $('#error-image').text('').hide();

            let reader = new FileReader();
            reader.onload = function(e) {
                $('#image_preview').attr('src', e.target.result);
                $('#image_preview_container').show();
            }
            reader.readAsDataURL(file);
        }
    });

    /* JQUERY VALIDATION CONFIGURATION */
    validator = $("#specializationForm").validate({
        rules: {
            title: { required: true, minlength: 3 },
            icon_class: { required: true },
            description: { required: true, minlength: 10 },
            image: {
                required: function() {
                    return $('#specialization_id').val() === '';
                }
            }
        },
        messages: {
            title: { required: "Please enter the title." },
            icon_class: { required: "Please enter a font-awesome class name." },
            description: { required: "Please enter description." },
            image: { required: "Please upload a cover image." }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        },
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        }
    });

    /* RESET MODAL ON CLOSE */
    $('#specializationModal').on('hidden.bs.modal', function () {
        $('#specializationForm')[0].reset();
        $('.invalid-feedback').text('').hide(); // सारे एरर टेक्स्ट साफ़ करें
        $('.custom-input-box').removeClass('is-invalid');
        $('#image_preview').attr('src', '');
        $('#image_preview_container').hide();
    });
});

/* LOAD DATA */
function loadSpecializations(page = 1)
{
    $.ajax({
        url: "{{ route('specializations.fetch') }}",
        type: "GET",
        data: { search: $('#search').val(), page: page },
        success: function (response) {
            let rows = '';
            if (response.data.length === 0) {
                rows = `<tr><td colspan="5" class="text-center text-muted py-4">No modules found</td></tr>`;
            } else {
                $.each(response.data, function (i, spec) {
                    let specImageHtml = `<img src="${spec.image_url}" style="width: 50px; height: 35px; object-fit: cover; border-radius: 4px; border: 1px solid #e1e3ea;">`;
                    
                    // 🎯 [FA FA ICON RENDER]: यहाँ डेटाबेस का आइकॉन लाइव स्क्रीन पर चमकेगा
                    let iconHtml = `<div class="text-center text-primary fs-5"><i class="${spec.icon_class}"></i><br><small class="text-muted d-block" style="font-size:0.72rem">${spec.icon_class}</small></div>`;

                    rows += `
                        <tr>
                            <td class="text-center">${specImageHtml}</td>
                            <td><strong>${spec.title}</strong></td>
                            <td>${iconHtml}</td>
                            <td><p class="mb-0 text-muted small">${spec.description}</p></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info text-white me-1" onclick="editSpecialization(${spec.id})"><i class="fa fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger" onclick="deleteSpecialization(${spec.id})"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                    `;
                });
            }
            $('#specializationTableBody').html(rows);
            renderPagination(response);
        }
    });
}

/* PAGINATION ENGINE */
function renderPagination(response) {
    let html = '';
    if (response.current_page > 1) {
        html += `<button class="btn btn-sm btn-light me-1" onclick="loadSpecializations(${response.current_page - 1})"><i class="fa fa-angle-left"></i></button>`;
    }
    for (let i = 1; i <= response.last_page; i++) {
        html += `<button class="btn btn-sm ${i === response.current_page ? 'btn-primary' : 'btn-light'} me-1" onclick="loadSpecializations(${i})">${i}</button>`;
    }
    if (response.current_page < response.last_page) {
        html += `<button class="btn btn-sm btn-light" onclick="loadSpecializations(${response.current_page + 1})"><i class="fa fa-angle-right"></i></button>`;
    }
    $('#pagination').html(html);
}

function openModal() {
    $('#specialization_id').val('');
    $('#specializationForm')[0].reset();
    $('#modalTitle').text('Add Module');
    $('#specializationModal').modal('show');
}

/* 🎯 STORE & UPDATE ENGINE (WITH AUTOMATIC IMAGE ERROR HANDLING) */
function saveSpecialization()
{
    if (!$("#specializationForm").valid()) {
        return false; 
    }

    // पुराने सर्वर एरर्स को साफ़ करें
    $('.invalid-feedback').text('').hide();
    $('.custom-input-box').removeClass('is-invalid');

    let id = $('#specialization_id').val();
    let url = id ? "{{ route('specializations.update') }}" : "{{ route('specializations.store') }}";

    let formData = new FormData($('#specializationForm')[0]);
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            $('#specializationModal').modal('hide');
            loadSpecializations();
            Swal.fire('Success', res.message, 'success');
        },
        error: function (xhr) {
            // 🎯 [BACKEND/IMAGE ERROR CATCHER]: अगर इमेज का साइज 2MB से बड़ा हुआ या फ़ॉर्मेट गलत हुआ
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                $.each(errors, function (key, messages) {
                    // इनपुट बॉक्स को लाल करें
                    $(`#${key}`).addClass('is-invalid');
                    // एरर मैसेज को सम्बंधित डिब में दिखाएँ
                    $(`#error-${key}`).text(messages[0]).show();
                });
            } else {
                Swal.fire('Error', 'Something went wrong on the server.', 'error');
            }
        }
    });
}

/* EDIT */
function editSpecialization(id)
{
    $.post("{{ route('specializations.edit') }}", {
        id: id,
        _token: $('meta[name="csrf-token"]').attr('content')
    }, function (spec) {
        $('#specialization_id').val(spec.id);
        $('#title').val(spec.title);
        $('#icon_class').val(spec.icon_class);
        $('#description').val(spec.description);

        let previewSrc = spec.image 
            ? '/uploads/specializations/' + spec.image 
            : '/assets/images/course-placeholder/default.png';

        $('#image_preview').attr('src', previewSrc);
        $('#image_preview_container').show();

        $('#modalTitle').text('Edit Module');
        $('#specializationModal').modal('show');
    });
}

/* DELETE */
function deleteSpecialization(id)
{
    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("{{ route('specializations.destroy') }}", {
                id: id,
                _token: $('meta[name="csrf-token"]').attr('content')
            }, function (res) {
                loadSpecializations();
                Swal.fire('Deleted!', res.message, 'success');
            });
        }
    });
}
</script>
@endpush