@extends('Admin.layouts.app')
@section('title','Users')

@section('content')

<style>
.custom-modal-card {
    border: 1px solid #f1f1f4 !important;
    border-radius: 16px !important;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important;
    background: #fff;
}

.custom-form-label {
    font-size: 0.88rem;
    font-weight: 500;
    color: #7e8299;
    margin-bottom: 6px;
    display: inline-block;
}

.custom-input-box {
    border-radius: 8px !important;
    padding: 12px 16px !important;
    border: 1px solid #e1e3ea !important;
}

.custom-input-box:focus {
    border-color: #5551E8 !important;
    box-shadow: 0 0 0 3px rgba(85,81,232,0.1) !important;
}

/* VALIDATION STYLE */
.invalid-feedback {
    color: #f1416c !important;
    font-size: 12px;
    margin-top: 5px;
    display: block !important;
}

.is-invalid {
    border-color: #f1416c !important;
    box-shadow: 0 0 0 3px rgba(241,65,108,0.15) !important;
}

.custom-primary-btn {
    background: #5551E8 !important;
    color: #fff !important;
    border-radius: 8px !important;
    font-weight: 600;
}
</style>

<div class="container mt-3">

    <div class="card shadow-sm border-0">

        {{-- HEADER --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">User List</h5>

            <button class="btn btn-primary btn-sm px-3" onclick="openModal()">
                <i class="fa fa-plus me-1"></i> Add User
            </button>
        </div>

        {{-- SEARCH --}}
        <div class="p-3 text-end">
            <input type="text" id="search"
                   class="form-control d-inline-block"
                   style="width: 250px; border-radius: 6px;"
                   placeholder="Search user...">
        </div>

        {{-- TABLE --}}
        <div class="table-responsive px-3">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody id="userTableBody"></tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-end p-3">
            <div id="pagination"></div>
        </div>

    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-card">

            <div class="modal-header border-0 pt-4 px-4 position-relative">
                <h5 id="modalTitle" class="w-100 text-center fw-bold">Add User</h5>
                <button class="btn-close position-absolute end-0 top-0 m-3"
                        data-bs-dismiss="modal"></button>
            </div>

            {{-- FORM START --}}
            <form id="userForm" onsubmit="return false;">
            <div class="modal-body p-4">

                <input type="hidden" id="user_id">

                <div class="mb-3">
                    <label class="custom-form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control custom-input-box">
                </div>

                <div class="mb-3">
                    <label class="custom-form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control custom-input-box">
                </div>

                <div class="mb-3">
                    <label class="custom-form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control custom-input-box"
                           placeholder="Leave blank for update">
                </div>

                <div class="mb-3">
                    <label class="custom-form-label">Role</label>
                    <select id="role_id" name="role_id" class="form-control custom-input-box">
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn custom-primary-btn w-100 py-2" onclick="saveUser()">
                    <i class="fa fa-save me-1"></i> Save User
                </button>
            </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<script>

let validator;

$(document).ready(function () {

    loadUsers();

    $('#search').on('keyup', function () {
        loadUsers(1);
    });

    initValidation();

    $('#userModal').on('hidden.bs.modal', function () {
        resetForm();
        validator.resetForm();
        $(".form-control").removeClass("is-invalid");
    });
});

/* ================= VALIDATION ================= */
function initValidation()
{
    validator = $("#userForm").validate({
        rules: {
            name: {
                required: true,
                minlength: 3
            },
            email: {
                required: true,
                email: true
            },
            role_id: {
                required: true
            },
            password: {
                minlength: 6
            }
        },
        messages: {
            name: {
                required: "Name is required",
                minlength: "Minimum 3 characters required"
            },
            email: {
                required: "Email is required",
                email: "Enter valid email"
            },
            role_id: {
                required: "Role is required"
            },
            password: {
                minlength: "Minimum 6 characters required"
            }
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        highlight: function (element) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function (element) {
            $(element).removeClass("is-invalid");
        },
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        }
    });
}

/* ================= RESET ================= */
function resetForm()
{
    $('#user_id').val('');
    $('#userForm')[0].reset();
}

/* ================= LOAD USERS ================= */
function loadUsers(page = 1)
{
    $.ajax({
        url: "{{ route('users.fetch') }}",
        type: "GET",
        data: {
            search: $('#search').val(),
            page: page
        },
        success: function (res) {

            let rows = '';
            let users = res.data ?? [];

            if (users.length === 0) {
                rows = `<tr><td colspan="4" class="text-center text-muted py-3">No users found</td></tr>`;
            } else {

                $.each(users, function (i, user) {

                    rows += `
                        <tr>
                            <td>${user.name}</td>
                            <td>${user.email}</td>
                            <td>${user.role ? user.role.role_name : '-'}</td>
                            <td>
                                <button class="btn btn-info btn-sm text-white" onclick="editUser(${user.id})">
                                    <i class="fa fa-edit"></i>
                                </button>

                                <button class="btn btn-danger btn-sm" onclick="deleteUser(${user.id})">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#userTableBody').html(rows);
            renderPagination(res);
        }
    });
}

/* ================= PAGINATION ================= */
function renderPagination(res)
{
    let html = '';
    for (let i = 1; i <= res.last_page; i++) {
        html += `<button class="btn btn-sm btn-light me-1" onclick="loadUsers(${i})">${i}</button>`;
    }
    $('#pagination').html(html);
}

/* ================= OPEN MODAL ================= */
function openModal()
{
    resetForm();
    validator.resetForm();
    $(".form-control").removeClass("is-invalid");

    $('#modalTitle').text('Add User');
    $('#userModal').modal('show');
}

/* ================= SAVE ================= */
function saveUser()
{
    if (!$("#userForm").valid()) return;

    let id = $('#user_id').val();
    let url = id ? "{{ route('users.update') }}" : "{{ route('users.store') }}";

    $.post(url, {
        id: id,
        name: $('#name').val(),
        email: $('#email').val(),
        password: $('#password').val(),
        role_id: $('#role_id').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    }, function (res) {

        $('#userModal').modal('hide');
        loadUsers();

        Swal.fire('Success', res.message, 'success');
    });
}

/* ================= EDIT ================= */
function editUser(id)
{
    $.post("{{ route('users.edit') }}", {
        id: id,
        _token: $('meta[name="csrf-token"]').attr('content')
    }, function (res) {

        let user = res.data;

        $('#user_id').val(user.id);
        $('#name').val(user.name);
        $('#email').val(user.email);
        $('#role_id').val(user.role_id);

        $('#modalTitle').text('Edit User');
        $('#userModal').modal('show');
    });
}

/* ================= DELETE ================= */
function deleteUser(id)
{
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true
    }).then((result) => {

        if (result.isConfirmed) {

            $.post("{{ route('users.destroy') }}", {
                id: id,
                _token: $('meta[name="csrf-token"]').attr('content')
            }, function (res) {

                loadUsers();
                Swal.fire('Deleted', res.message, 'success');
            });
        }
    });
}

</script>

@endpush