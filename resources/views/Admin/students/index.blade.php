@extends('Admin.layouts.app')
@section('title','Students')

@section('content')

<style>
.custom-modal-card {
    border: 1px solid #f1f1f4;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.custom-input-box {
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #e1e3ea;
}

.invalid-feedback {
    color: red;
    font-size: 12px;
    display: block;
}

.is-invalid {
    border-color: red !important;
}
</style>

<div class="container mt-3">

    <div class="card">

        <div class="card-header d-flex justify-content-between">
            <h5>Student List</h5>

            <button class="btn btn-primary btn-sm" onclick="openModal()">
                Add Student
            </button>
        </div>

        <div class="table-responsive p-3">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="studentTableBody"></tbody>
            </table>
        </div>

    </div>

</div>

{{-- MODAL --}}
<div class="modal fade" id="studentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-card">

            <div class="modal-header">
                <h5 id="modalTitle">Add Student</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="studentForm">

                <div class="modal-body">

                    <input type="hidden" id="student_id">

                    <div class="mb-2">
                        <label>User</label>
                        <select id="user_id" class="form-control custom-input-box">
                            <option value="">Select User</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-2">
                        <input type="text" id="phone" class="form-control custom-input-box" placeholder="Phone">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-2">
                        <input type="text" id="city" class="form-control custom-input-box" placeholder="City">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-2">
                        <input type="text" id="state" class="form-control custom-input-box" placeholder="State">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-2">
                        <textarea id="address" class="form-control custom-input-box" placeholder="Address"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary w-100" onclick="saveStudent()">
                        Save Student
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
let modalInstance;

$(document).ready(function () {
    modalInstance = new bootstrap.Modal(document.getElementById('studentModal'));
    loadStudents();

    // realtime error remove
    $(document).on("input change", ".form-control", function () {
        $(this).removeClass("is-invalid");
        $(this).next(".invalid-feedback").text("");
    });
});

/* ================= LOAD ================= */
function loadStudents()
{
    $.get("{{ route('students.fetch') }}", function(res){

        let rows = "";

        res.data.forEach(s => {

            rows += `
            <tr>
                <td>${s.user.name}</td>
                <td>${s.user.email}</td>
                <td>${s.phone ?? '-'}</td>
                <td>${s.city ?? '-'}</td>
                <td>${statusBadge(s.status)}</td>
                <td>

                    <button class="btn btn-info btn-sm" onclick="editStudent(${s.id})">
                        <i class="fa fa-edit"></i>
                    </button>

                    <button class="btn btn-success btn-sm" onclick="changeStatus(1,${s.id})">
                        <i class="fa fa-check"></i>
                    </button>

                    <button class="btn btn-danger btn-sm" onclick="deleteStudent(${s.id})">
                        <i class="fa fa-trash"></i>
                    </button>

                </td>
            </tr>`;
        });

        $("#studentTableBody").html(rows);
    });
}

/* ================= STATUS ================= */
function statusBadge(status)
{
    if(status == 0) return `<span class="badge bg-warning">Pending</span>`;
    if(status == 1) return `<span class="badge bg-success">Active</span>`;
    if(status == 2) return `<span class="badge bg-danger">Blocked</span>`;
}

/* ================= OPEN MODAL ================= */
function openModal()
{
    resetForm();
    $("#modalTitle").text("Add Student");
    modalInstance.show();
}

/* ================= VALIDATION ================= */
function validateForm()
{
    let valid = true;
    $(".form-control").removeClass("is-invalid");
    $(".invalid-feedback").text("");

    if($("#user_id").val() === "") {
        setError("user_id", "User is required");
        valid = false;
    }

    if($("#phone").val() === "") {
        setError("phone", "Phone is required");
        valid = false;
    }

    if($("#city").val() === "") {
        setError("city", "City is required");
        valid = false;
    }

    return valid;
}

function setError(id, msg)
{
    $("#" + id).addClass("is-invalid");
    $("#" + id).next(".invalid-feedback").text(msg);
}

/* ================= SAVE (FULL FIXED) ================= */
function saveStudent()
{
    if(!validateForm()) return;

    let id = $("#student_id").val();

    let url = id
        ? "{{ route('students.update') }}"
        : "{{ route('students.store') }}";

    $.ajax({
        url: url,
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: id,
            user_id: $("#user_id").val(),
            phone: $("#phone").val(),
            city: $("#city").val(),
            state: $("#state").val(),
            address: $("#address").val()
        },

        success: function(res)
        {
            if(res.status === true)
            {
                Swal.fire("Success", res.message, "success");

                modalInstance.hide();
                loadStudents();
                resetForm();
            }
            else
            {
                Swal.fire("Error", res.message, "error");
            }
        },

        error: function(xhr)
        {
            let msg = "Server error";

            if(xhr.responseJSON && xhr.responseJSON.message){
                msg = xhr.responseJSON.message;
            }

            Swal.fire("Error", msg, "error");
        }
    });
}

/* ================= EDIT ================= */
function editStudent(id)
{
    $.post("{{ route('students.edit') }}", {
        _token: "{{ csrf_token() }}",
        id: id
    }, function(res){

        let s = res.data;

        $("#student_id").val(s.id);
        $("#user_id").val(s.user_id);
        $("#phone").val(s.phone);
        $("#city").val(s.city);
        $("#state").val(s.state);
        $("#address").val(s.address);

        $("#modalTitle").text("Update Student");

        modalInstance.show();
    });
}

/* ================= DELETE ================= */
function deleteStudent(id)
{
    Swal.fire({
        title: "Are you sure?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes delete"
    }).then((result) => {

        if(result.isConfirmed){

            $.post("{{ route('students.destroy') }}", {
                _token: "{{ csrf_token() }}",
                id: id
            }, function(res){

                loadStudents();

                Swal.fire(res.status ? "Deleted" : "Error", res.message, res.status ? "success" : "error");
            });
        }
    });
}

/* ================= STATUS ================= */
function changeStatus(status,id)
{
    $.post("{{ route('students.status') }}", {
        _token: "{{ csrf_token() }}",
        id: id,
        status: status
    }, function(res){

        loadStudents();

        Swal.fire(res.status ? "Updated" : "Error", res.message, res.status ? "success" : "error");
    });
}

/* ================= RESET ================= */
function resetForm()
{
    $("#student_id").val('');
    $("#studentForm")[0].reset();
    $(".form-control").removeClass("is-invalid");
    $(".invalid-feedback").text("");
}

</script>

@endpush