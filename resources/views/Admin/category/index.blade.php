@extends('Admin.layouts.app')
@section('title','Categories')
@section('content')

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
    .custom-input-box {
        display: block;
        width: 100%;
        padding: 12px 16px !important;
        font-size: 0.95rem;
        font-weight: 400;
        line-height: 1.5;
        color: #181c32;
        background-color: #ffffff;
        background-clip: padding-box;
        border: 1px solid #e1e3ea !important;
        border-radius: 8px !important;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    /* Smooth focus effect */
    .custom-input-box:focus {
        color: #181c32;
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
                <h5 class="mb-0 fw-bold text-dark">Category List</h5>
                <button class="btn btn-primary btn-sm px-3" style="border-radius: 6px;" onclick="openModal()">
                    <i class="fa fa-plus me-1"></i> Add Category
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
                        placeholder="Search category...">
                </div>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle" style="border-color: #f1f1f4;">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Description</th>
                            <th width="120" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="categoryTableBody"></tbody>
                </table>
            </div>

            {{-- PAGINATION RIGHT --}}
            <div class="d-flex justify-content-end mt-3">
                <div id="pagination"></div>
            </div>

        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content custom-modal-card">

            <div class="modal-header border-0 pb-0 pt-4 px-4 position-relative">
                <h5 id="modalTitle" class="modal-title fs-5 fw-bold text-dark w-100 text-center">Add Category</h5>
                <button type="button" class="btn-close m-0 visual-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="categoryForm" onsubmit="return false;" novalidate>
                <div class="modal-body p-4">

                    <input type="hidden" id="category_id" name="id">

                    <div class="mb-4">
                        <label class="custom-form-label" for="name">Category Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control custom-input-box" placeholder="e.g., Development, Design">
                    </div>

                    <div class="mb-2">
                        <label class="custom-form-label" for="description">Description</label>
                        <textarea id="description" name="description" class="form-control custom-input-box" rows="3" placeholder="Enter category description (optional)"></textarea>
                    </div>

                </div>

                <div class="modal-footer border-0 pt-0 pb-4 px-4 justify-content-center">
                    <button type="submit" class="btn custom-primary-btn w-10 py-2" onclick="saveCategory()">
                        <i class="fa fa-save me-1"></i> Save Category
                    </button>
                </div>
            </form>
            </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
let validator;
$(document).ready(function() {
    loadCategories();
    $('#search').on('keyup', function () {
        loadCategories(1);
    });
    validator = $("#categoryForm").validate({
        rules: {
            name: {
                required: true,
                minlength: 3
            }
        },
        messages: {
            name: {
                required: "Please enter the category name.",
                minlength: "Category name must be at least 3 characters long."
            }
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

    $('#categoryModal').on('hidden.bs.modal', function () {
        $('#categoryForm')[0].reset();
        if (validator) {
            validator.resetForm();
        }
        $('.custom-input-box').removeClass('is-invalid');
    });
});


/* LOAD DATA */
function loadCategories(page = 1)
{
    $.ajax({
        url: "{{ route('categories.fetch') }}",
        type: "GET",
        data: {
            search: $('#search').val(),
            page: page
        },
        success: function (response) {

            let rows = '';

            if (response.data.length === 0) {
                rows = `<tr><td colspan="4" class="text-center text-muted py-4">No categories found</td></tr>`;
            } else {

                $.each(response.data, function (i, category) {

                    rows += `
                        <tr>
                            <td><strong>${category.name}</strong></td>
                            <td>${category.slug ?? ''}</td>
                            <td>${category.description ?? ''}</td>
                            <td class="text-center">

                                <button class="btn btn-sm btn-info text-white me-1" style="border-radius: 4px;" 
                                        onclick="editCategory(${category.id})">
                                    <i class="fa fa-edit"></i>
                                </button>

                                <button class="btn btn-sm btn-danger" style="border-radius: 4px;" 
                                        onclick="deleteCategory(${category.id})">
                                    <i class="fa fa-trash"></i>
                                </button>

                            </td>
                        </tr>
                    `;
                });
            }

            $('#categoryTableBody').html(rows);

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
        html += `<button class="btn btn-sm btn-light me-1" style="border-radius: 4px;" onclick="loadCategories(${prevPage})"><i class="fa fa-angle-left"></i></button>`;
    }

    for (let i = 1; i <= response.last_page; i++) {
        html += `<button class="btn btn-sm ${i === response.current_page ? 'btn-primary' : 'btn-light'} me-1" style="border-radius: 4px;" onclick="loadCategories(${i})">${i}</button>`;
    }

    if (response.current_page < response.last_page) {
        html += `<button class="btn btn-sm btn-light" style="border-radius: 4px;" onclick="loadCategories(${nextPage})"><i class="fa fa-angle-right"></i></button>`;
    }

    $('#pagination').html(html);
}


/* OPEN MODAL */
function openModal()
{
    $('#category_id').val('');
    $('#categoryForm')[0].reset();
    $('#modalTitle').text('Add Category');
    $('#categoryModal').modal('show');
}


/* SAVE */
function saveCategory()
{
    if (!$("#categoryForm").valid()) {
        return false; 
    }

    let id = $('#category_id').val();
    let url = id ? "{{ route('categories.update') }}" : "{{ route('categories.store') }}";

    $.ajax({
        url: url,
        type: "POST",
        data: {
            id: id,
            name: $('#name').val(),
            description: $('#description').val(),
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (res) {
            $('#categoryModal').modal('hide');
            loadCategories();
            Swal.fire('Success', res.message, 'success');
        }
    });
}


/* EDIT */
function editCategory(id)
{
    $.post("{{ route('categories.edit') }}", {
        id: id,
        _token: $('meta[name="csrf-token"]').attr('content')
    }, function (category) {

        $('#category_id').val(category.id);
        $('#name').val(category.name);
        $('#description').val(category.description);

        $('#modalTitle').text('Edit Category');
        $('#categoryModal').modal('show');
    });
}


/* DELETE */
function deleteCategory(id)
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

            $.post("{{ route('categories.destroy') }}", {
                id: id,
                _token: $('meta[name="csrf-token"]').attr('content')
            }, function (res) {

                loadCategories();
                Swal.fire('Deleted!', res.message, 'success');
            });
        }
    });
}

</script>
@endpush