@extends('Admin.layouts.app')
@section('title','Enrollment System')

@section('content')

<style>
.custom-card {
    border: 1px solid #f1f1f4;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.04);
    background: #fff;
}

.custom-select {
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #e1e3ea;
}

.invalid-feedback {
    font-size: 12px;
    color: #f1416c;
}

.is-invalid {
    border-color: #f1416c !important;
}
</style>

<div class="container mt-3">

<div class="card custom-card">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Enrollment System</h5>

        <button class="btn btn-primary btn-sm" onclick="openModal()">
            <i class="fa fa-user-plus"></i> Enroll Student
        </button>
    </div>

    <div class="table-responsive p-3">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody id="tableBody"></tbody>
        </table>
    </div>

</div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="enrollModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content custom-card">

    <div class="modal-header border-0">
        <h5 id="modalTitle" class="fw-bold">Enroll Student</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <form id="enrollForm" onsubmit="return false;">
    <div class="modal-body">

        <input type="hidden" id="enroll_id">

        <div class="mb-3">
            <label>Student</label>
            <select id="student_id" name="student_id" class="form-control custom-select">
                <option value="">Select Student</option>
                @foreach(App\Models\Student::with('user')->get() as $s)
                    <option value="{{ $s->id }}">{{ $s->user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Course</label>
            <select id="course_id" name="course_id" class="form-control custom-select">
                <option value="">Select Course</option>
                @foreach(App\Models\Course::all() as $c)
                    <option value="{{ $c->id }}">{{ $c->title }}</option>
                @endforeach
            </select>
        </div>

    </div>

    <div class="modal-footer border-0">
        <button type="button" id="saveBtn" class="btn btn-primary w-100" onclick="saveEnroll()">
            <i class="fa fa-save"></i> Save Enrollment
        </button>
    </div>
    </form>

</div>
</div>
</div>

@endsection

@push('scripts')

<!-- jQuery Validate -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<script>

let modal = new bootstrap.Modal(document.getElementById('enrollModal'));
let validator;

$(document).ready(function(){
    loadData();
    initValidation();
});

/* ================= VALIDATION ================= */
function initValidation()
{
    validator = $("#enrollForm").validate({
        rules: {
            student_id: { required: true },
            course_id: { required: true }
        },
        messages: {
            student_id: { required: "Select student" },
            course_id: { required: "Select course" }
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        highlight: function(el){
            $(el).addClass('is-invalid');
        },
        unhighlight: function(el){
            $(el).removeClass('is-invalid');
        },
        errorPlacement: function(error, element){
            error.insertAfter(element);
        }
    });
}

/* ================= OPEN MODAL ================= */
function openModal()
{
    $("#enroll_id").val('');
    $("#enrollForm")[0].reset();

    if(validator){
        validator.resetForm();
    }

    $(".form-control").removeClass("is-invalid");

    $("#modalTitle").text('Enroll Student');

    $("#saveBtn").html('<i class="fa fa-save"></i> Save Enrollment');

    modal.show();
}

/* ================= LOAD DATA ================= */
function loadData()
{
    $.get("{{ route('enrollments.fetch') }}", function(res){

        let rows = "";

        if(!res.data || res.data.length === 0){
            rows = `
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        No enrollments found
                    </td>
                </tr>`;
        } else {

            res.data.forEach(e => {

                rows += `
                <tr>
                    <td>${e.student?.user?.name ?? '-'}</td>
                    <td>${e.student?.user?.email ?? '-'}</td>
                    <td>${e.course?.title ?? '-'}</td>
                    <td>${e.status ?? '-'}</td>
                    <td>

                        <button class="btn btn-info btn-sm text-white"
                            onclick="editEnroll(${e.id})">
                            <i class="fa fa-edit"></i>
                        </button>

                        <button class="btn btn-danger btn-sm"
                            onclick="deleteEnroll(${e.id})">
                            <i class="fa fa-trash"></i>
                        </button>

                    </td>
                </tr>`;
            });
        }

        $("#tableBody").html(rows);
    });
}

/* ================= EDIT ================= */
function editEnroll(id)
{
    $.post("{{ route('enrollments.edit') }}", {
        _token: "{{ csrf_token() }}",
        id: id
    }, function(res){

        let e = res.data;

        $("#enroll_id").val(e.id);
        $("#student_id").val(e.student_id);
        $("#course_id").val(e.course_id);

        $("#modalTitle").text('Update Enrollment');

        $("#saveBtn").html('<i class="fa fa-pen-to-square"></i> Update Enrollment');

        if(validator){
            validator.resetForm();
        }

        modal.show();
    });
}

/* ================= SAVE / UPDATE ================= */
function saveEnroll()
{
    if(!$("#enrollForm").valid()) return;

    let id = $("#enroll_id").val();

    let url = id
        ? "{{ route('enrollments.update') }}"
        : "{{ route('enrollments.store') }}";

    $.post(url, {
        _token: "{{ csrf_token() }}",
        id: id,
        student_id: $("#student_id").val(),
        course_id: $("#course_id").val()
    }, function(res){

        if(res.status === false){
            Swal.fire('Error', res.message, 'error');
            return;
        }

        Swal.fire('Success', res.message, 'success');

        modal.hide();
        loadData();
    });
}

/* ================= DELETE ================= */
function deleteEnroll(id)
{
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true
    }).then((result) => {

        if(result.isConfirmed){

            $.post("{{ route('enrollments.destroy') }}", {
                _token: "{{ csrf_token() }}",
                id: id
            }, function(res){

                Swal.fire('Deleted', res.message, 'success');
                loadData();
            });
        }
    });
}

</script>

@endpush