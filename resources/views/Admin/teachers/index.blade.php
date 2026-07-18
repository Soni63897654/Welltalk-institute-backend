@extends('Admin.layouts.app')
@section('title','Teachers')

@section('content')

<style>
.custom-modal-card {
    border: 1px solid #f1f1f4;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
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
    border-radius: 8px;
    padding: 12px 16px;
    border: 1px solid #e1e3ea;
}

.custom-input-box:focus {
    border-color: #5551E8;
    box-shadow: 0 0 0 3px rgba(85,81,232,0.1);
}

.invalid-feedback {
    color: #f1416c;
    font-size: 12px;
    display: block;
}

.is-invalid {
    border-color: #f1416c;
}
</style>

<div class="container mt-3">

<div class="card shadow-sm border-0">

    <div class="card-header d-flex justify-content-between">
        <h5>Teacher List</h5>
        <button class="btn btn-primary btn-sm" onclick="openModal()">Add Teacher</button>
    </div>

    <div class="table-responsive p-3">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Specialization</th>
                    <th>Status</th>
                    <th width="220">Action</th>
                </tr>
            </thead>
            <tbody id="teacherTableBody"></tbody>
        </table>
    </div>

</div>

</div>

{{-- MODAL --}}
<div class="modal fade" id="teacherModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content custom-modal-card">

    <div class="modal-header">
        <h5 id="modalTitle">Add Teacher</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <form id="teacherForm">

    <div class="modal-body">

        <input type="hidden" id="teacher_id" name="teacher_id">

        <div class="mb-2">
            <label class="custom-form-label">User</label>
            <select id="user_id" name="user_id" class="form-control custom-input-box">
                <option value="">Select User</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-2">
            <input type="text" id="specialization" name="specialization"
                   class="form-control custom-input-box" placeholder="Specialization">
        </div>

        <div class="mb-2">
            <input type="text" id="experience" name="experience"
                   class="form-control custom-input-box" placeholder="Experience">
        </div>

        <div class="mb-2">
            <textarea id="bio" name="bio" class="form-control custom-input-box"
                      placeholder="Bio"></textarea>
        </div>

    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-primary w-100" onclick="saveTeacher()">
            Save Teacher
        </button>
    </div>

    </form>

</div>
</div>
</div>

@endsection

@push('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<script>

let validator;

/* ================= LOAD ================= */
$(document).ready(function(){
    loadTeachers();
    initValidation();
});

/* ================= VALIDATION FIX ================= */
function initValidation()
{
    validator = $("#teacherForm").validate({
        rules: {
            user_id: { required: true },
            specialization: { required: true, minlength: 2 },
            experience: { required: true },
            bio: { required: true }
        },
        messages: {
            user_id: "Select user",
            specialization: "Enter specialization",
            experience: "Enter experience",
            bio: "Enter bio"
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        highlight: function (el) {
            $(el).addClass("is-invalid");
        },
        unhighlight: function (el) {
            $(el).removeClass("is-invalid");
        }
    });
}

/* ================= LOAD TABLE ================= */
function loadTeachers()
{
    $.get("{{ route('teachers.fetch') }}", function(res){

        let rows = "";

        res.data.forEach(t => {

            rows += `
            <tr>
                <td>${t.user.name}</td>
                <td>${t.user.email}</td>
                <td>${t.specialization ?? '-'}</td>
                <td>${statusBadge(t.status)}</td>
                <td>

                    <button class="btn btn-info btn-sm" onclick="editTeacher(${t.id})">
                        <i class="fa fa-edit"></i>
                    </button>

                    <button class="btn btn-success btn-sm" onclick="changeStatus(1,${t.id})">
                        <i class="fa fa-check"></i>
                    </button>

                    <button class="btn btn-warning btn-sm" onclick="changeStatus(2,${t.id})">
                        <i class="fa fa-times"></i>
                    </button>

                    <button class="btn btn-danger btn-sm" onclick="deleteTeacher(${t.id})">
                        <i class="fa fa-trash"></i>
                    </button>

                </td>
            </tr>`;
        });

        $("#teacherTableBody").html(rows);
    });
}

/* ================= STATUS ================= */
function statusBadge(status)
{
    if(status == 0) return `<span class="badge bg-warning">Pending</span>`;
    if(status == 1) return `<span class="badge bg-success">Approved</span>`;
    if(status == 2) return `<span class="badge bg-danger">Rejected</span>`;
}

/* ================= SAVE (FIXED VALIDATION CHECK) ================= */
function saveTeacher()
{
    if(!$("#teacherForm").valid()) return;

    let id = $("#teacher_id").val();

    let url = id
        ? "{{ route('teachers.update') }}"
        : "{{ route('teachers.store') }}";

    $.post(url, {
        _token: "{{ csrf_token() }}",
        id: id,
        user_id: $("#user_id").val(),
        specialization: $("#specialization").val(),
        experience: $("#experience").val(),
        bio: $("#bio").val()
    }, function(res){

        $("#teacherModal").modal('hide');
        resetForm();
        loadTeachers();

        Swal.fire("Success", res.message, "success");
    });
}

/* ================= EDIT ================= */
function editTeacher(id)
{
    $.post("{{ route('teachers.edit') }}", {
        _token: "{{ csrf_token() }}",
        id: id
    }, function(res){

        let t = res.data;

        $("#teacher_id").val(t.id);
        $("#user_id").val(t.user_id);
        $("#specialization").val(t.specialization);
        $("#experience").val(t.experience);
        $("#bio").val(t.bio);

        $("#modalTitle").text("Update Teacher");
        $("#teacherModal").modal('show');
    });
}

/* ================= STATUS UPDATE (ONE BUTTON SYSTEM) ================= */
function changeStatus(status,id)
{
    $.post("{{ route('teachers.status') }}", {
        _token: "{{ csrf_token() }}",
        id: id,
        status: status
    }, function(res){

        loadTeachers();
        Swal.fire("Updated", res.message, "success");
    });
}

/* ================= DELETE ================= */
function deleteTeacher(id)
{
    $.post("{{ route('teachers.destroy') }}", {
        _token: "{{ csrf_token() }}",
        id: id
    }, function(res){

        loadTeachers();
        Swal.fire("Deleted", res.message, "success");
    });
}

/* ================= MODAL ================= */
function openModal()
{
    resetForm();
    $("#modalTitle").text("Add Teacher");
    $("#teacherModal").modal('show');
}

/* ================= RESET ================= */
function resetForm()
{
    $("#teacher_id").val('');
    $("#teacherForm")[0].reset();
    validator.resetForm();
}

</script>

@endpush