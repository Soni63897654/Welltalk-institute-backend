@extends('Admin.layouts.app')

@section('title','Courses')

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

    /* Spacious & Rounded Input Boxes (Matching Your Login Style) */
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

    select.custom-input-box option {
        color: #181c32 !important;
        font-weight: 500;
        background-color: #ffffff;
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
        display: none;
    }
    .is-invalid {
        border-color: #f1416c !important;
    }
    .is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(241, 65, 108, 0.1) !important;
    }
</style>

<div class="container mt-3">

    <div class="card shadow-sm border-0" style="border-radius: 12px;">

        {{-- HEADER --}}
        <div class="card-header bg-white py-3" style="border-bottom: 1px solid #f1f1f4;">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">Course List</h5>
                <button class="btn btn-primary btn-sm px-3" style="border-radius: 6px;" onclick="openModal()">
                    <i class="fa fa-plus me-1"></i> Add Course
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
                        placeholder="Search title, instructor...">
                </div>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle" style="border-color: #f1f1f4;">
                    <thead class="table-light">
                        <tr>
                            <th width="70" class="text-center">Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Instructor</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th width="120" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="courseTableBody"></tbody>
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
<div class="modal fade" id="courseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal-card">

            <div class="modal-header border-0 pb-0 pt-4 px-4 position-relative">
                <h5 id="modalTitle" class="modal-title fs-5 fw-bold text-dark w-100 text-center">Add Course</h5>
                <button type="button" class="btn-close m-0 visual-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="courseForm" onsubmit="return false;" enctype="multipart/form-data" novalidate>
                <div class="modal-body p-4">
                    <input type="hidden" id="course_id" name="id">

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="custom-form-label" for="category_id">Category <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id" class="form-select custom-input-box">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="custom-form-label" for="title">Course Title <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control custom-input-box" placeholder="e.g., English Grammar Masterclass">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="custom-form-label" for="instructor_name">Instructor Name <span class="text-danger">*</span></label>
                            <input type="text" id="instructor_name" name="instructor_name" class="form-control custom-input-box" placeholder="e.g., John Doe">
                        </div>

                        <div class="col-md-3 mb-4">
                            <label class="custom-form-label" for="price">Price <span class="text-danger">*</span></label>
                            <input type="number" id="price" name="price" class="form-control custom-input-box" placeholder="0.00" min="0" step="0.01">
                        </div>

                        <div class="col-md-3 mb-4">
                            <label class="custom-form-label" for="duration">Duration <span class="text-danger">*</span></label>
                            <input type="text" id="duration" name="duration" class="form-control custom-input-box" placeholder="e.g., 10 Hours">
                        </div>
                    </div>

                    <div class="row align-items-center mb-4">
                        <div class="col-md-9">
                            <label class="custom-form-label" for="image">Course Thumbnail / Banner</label>
                            <input type="file" id="image" name="image" class="form-control custom-input-box" accept="image/*">
                        </div>
                        <div class="col-md-3 text-center pt-3">
                            <div id="image_preview_container" style="display: none;">
                                <img id="image_preview" src="" alt="Preview" style="max-width: 100%; max-height: 75px; border-radius: 6px; border: 1px solid #e1e3ea;">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="custom-form-label" for="description">Description</label>
                        <textarea id="description" name="description" class="form-control custom-input-box" rows="3" placeholder="Enter course description (optional)"></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="custom-form-label" for="is_published">Status <span class="text-danger">*</span></label>
                        <select id="is_published" name="is_published" class="form-select custom-input-box">
                            <option value="1">Publish</option>
                            <option value="0">Draft</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0 pb-4 px-4 justify-content-center">
                    <button type="submit" class="btn custom-primary-btn w-10 py-2" onclick="saveCourse()">
                        <i class="fa fa-save me-1"></i> Save Course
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
    loadCourses();

    /* SEARCH */
    $('#search').on('keyup', function () {
        loadCourses(1);
    });

    /* LIVE PREVIEW ON FILE CHOOSE */
    $('#image').on('change', function() {
        let file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#image_preview').attr('src', e.target.result);
                $('#image_preview_container').show();
            }
            reader.readAsDataURL(file);
        }
    });

    /* JQUERY VALIDATION CONFIGURATION */
    validator = $("#courseForm").validate({
        rules: {
            category_id: { required: true },
            title: { required: true, minlength: 3 },
            instructor_name: { required: true },
            price: { required: true, number: true, min: 0 },
            duration: { required: true },
            is_published: { required: true }
        },
        messages: {
            category_id: { required: "Please select a category." },
            title: { 
                required: "Please enter the course title.",
                minlength: "Title must be at least 3 characters long."
            },
            instructor_name: { required: "Please enter the instructor name." },
            price: { 
                required: "Please enter the price.",
                number: "Please enter a valid amount.",
                min: "Price cannot be negative."
            },
            duration: { required: "Please enter the duration." },
            is_published: { required: "Please select the status." }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        }
    });

    /* RESET MODAL ON CLOSE */
    $('#courseModal').on('hidden.bs.modal', function () {
        $('#courseForm')[0].reset();
        if (validator) {
            validator.resetForm();
        }
        $('.custom-input-box').removeClass('is-invalid');
        $('#image_preview').attr('src', '');
        $('#image_preview_container').hide();
    });
});

/* LOAD DATA */
function loadCourses(page = 1)
{
    $.ajax({
        url: "{{ route('courses.fetch') }}",
        type: "GET",
        data: {
            search: $('#search').val(),
            page: page
        },
        success: function (response) {
            let rows = '';

            if (response.data.length === 0) {
                rows = `<tr><td colspan="8" class="text-center text-muted py-4">No courses found</td></tr>`;
            } else {
                $.each(response.data, function (i, course) {
                    let statusBadge = course.is_published 
                        ? '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Published</span>' 
                        : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">Draft</span>';
                    
                    let categoryName = course.category ? course.category.name : 'N/A';
                    let courseImageHtml = `<img src="${course.image_url}" style="width: 50px; height: 35px; object-fit: cover; border-radius: 4px; border: 1px solid #e1e3ea;">`;

                    rows += `
                        <tr>
                            <td class="text-center">${courseImageHtml}</td>
                            <td><strong>${course.title}</strong><br><small class="text-muted">${course.slug}</small></td>
                            <td><span class="">${categoryName}</span></td>
                            <td>${course.instructor_name}</td>
                            <td>$${parseFloat(course.price).toFixed(2)}</td>
                            <td><i class="far fa-clock text-muted me-1"></i>${course.duration}</td>
                            <td>${statusBadge}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info text-white me-1" style="border-radius: 4px;" onclick="editCourse(${course.id})">
                                    <i class="fa fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" style="border-radius: 4px;" onclick="deleteCourse(${course.id})">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#courseTableBody').html(rows);
            renderPagination(response);
        }
    });
}

/* PAGINATION */
function renderPagination(response)
{
    let html = '';
    let prevPage = response.current_page - 1;
    let nextPage = response.current_page + 1;

    if (response.current_page > 1) {
        html += `<button class="btn btn-sm btn-light me-1" style="border-radius: 4px;" onclick="loadCourses(${prevPage})"><i class="fa fa-angle-left"></i></button>`;
    }

    for (let i = 1; i <= response.last_page; i++) {
        html += `<button class="btn btn-sm ${i === response.current_page ? 'btn-primary' : 'btn-light'} me-1" style="border-radius: 4px;" onclick="loadCourses(${i})">${i}</button>`;
    }

    if (response.current_page < response.last_page) {
        html += `<button class="btn btn-sm btn-light" style="border-radius: 4px;" onclick="loadCourses(${nextPage})"><i class="fa fa-angle-right"></i></button>`;
    }

    $('#pagination').html(html);
}

function openModal()
{
    $('#course_id').val('');
    $('#courseForm')[0].reset();
    $('#image_preview').attr('src', '/assets/images/course-placholder/default.png');
    $('#image_preview_container').show();
    $('#modalTitle').text('Add Course');
    $('#courseModal').modal('show');
}

function saveCourse()
{
    if (!$("#courseForm").valid()) {
        return false; 
    }

    let id = $('#course_id').val();
    let url = id ? "{{ route('courses.update') }}" : "{{ route('courses.store') }}";

    let formData = new FormData($('#courseForm')[0]);
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            $('#courseModal').modal('hide');
            loadCourses();
            Swal.fire('Success', res.message, 'success');
        }
    });
}

/* EDIT */
function editCourse(id)
{
    $.post("{{ route('courses.edit') }}", {
        id: id,
        _token: $('meta[name="csrf-token"]').attr('content')
    }, function (course) {
        $('#course_id').val(course.id);
        $('#category_id').val(course.category_id);
        $('#title').val(course.title);
        $('#description').val(course.description);
        $('#instructor_name').val(course.instructor_name);
        $('#price').val(course.price);
        $('#duration').val(course.duration);
        $('#is_published').val(course.is_published ? "1" : "0");
        let previewSrc = course.image 
            ? '/uploads/courses/' + course.image 
            : '/assets/images/course-placholder/default.png';

        $('#image_preview').attr('src', previewSrc);
        $('#image_preview_container').show();

        $('#modalTitle').text('Edit Course');
        $('#courseModal').modal('show');
    });
}

/* DELETE */
function deleteCourse(id)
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
            $.post("{{ route('courses.destroy') }}", {
                id: id,
                _token: $('meta[name="csrf-token"]').attr('content')
            }, function (res) {
                loadCourses();
                Swal.fire('Deleted!', res.message, 'success');
            });
        }
    });
}
</script>
@endpush