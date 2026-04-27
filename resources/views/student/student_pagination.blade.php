@extends('adminlte::page')

@section('title', 'Students')

@section('content_header')
    <h1 class="m-0 text-dark">Students</h1>
@stop

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Student Records</h3>

                        <div class="card-tools">
                            <button id="addStudentBtn" type="button" class="btn btn-primary" data-toggle="modal" data-target="#studentModal">
                                Add New Student
                            </button>
                            
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap" id="studentsTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Last Name</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Birthday</th>
                                    <th>Address</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $student)
                                    <tr>
                                        <td>{{ $student->id }}</td>
                                        <td>{{ $student->lname }}</td>
                                        <td>{{ $student->fname }}</td>
                                        <td>{{ $student->mname }}</td>
                                        <td>{{ $student->bday }}</td>
                                        <td>{{ $student->address }}</td>
                                        <td class="d-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-info editStudentBtn" data-toggle="modal" data-target="#EditForm" data-student='@json($student, JSON_HEX_APOS|JSON_HEX_QUOT)'>
                                                Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger deleteStudentBtn" data-toggle="modal" data-target="#DeleteForm" data-student='@json($student, JSON_HEX_APOS|JSON_HEX_QUOT)'>
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No students found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer clearfix">
                        {{ $students->withQueryString()->links() }}
                    </div>
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>

    <!-- Student Modal -->
    <div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="studentForm" method="POST" action="{{ route('students.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="studentFormMethod" value="POST">
                    <div class="modal-header">
                        <h4 class="modal-title" id="studentModalTitle">Add New Student</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="fname">First Name</label>
                            <input type="text" name="fname" id="fname" class="form-control" placeholder="First name" required>
                        </div>
                        <div class="form-group">
                            <label for="lname">Last Name</label>
                            <input type="text" name="lname" id="lname" class="form-control" placeholder="Last name" required>
                        </div>
                        <div class="form-group">
                            <label for="mname">Middle Name</label>
                            <input type="text" name="mname" id="mname" class="form-control" placeholder="Middle name">
                        </div>
                        <div class="form-group">
                            <label for="bday">Birthday</label>
                            <input type="date" name="bday" id="bday" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea name="address" id="address" class="form-control" rows="2" placeholder="Address"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="studentFormSubmitBtn">Save</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <!-- Edit Student Modal -->
    <div class="modal fade" id="EditForm" tabindex="-1" role="dialog" aria-labelledby="EditFormLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Record</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editStudentForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="edit_fname">First Name:</label>
                            <input type="text" class="form-control" id="edit_fname" name="fname" placeholder="First name" maxlength="255" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_lname">Last Name:</label>
                            <input type="text" class="form-control" id="edit_lname" name="lname" placeholder="Last name" maxlength="255" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_mname">Middle Name:</label>
                            <input type="text" class="form-control" id="edit_mname" name="mname" placeholder="Middle name" maxlength="255">
                        </div>
                        <div class="form-group">
                            <label for="edit_bday">Birthday:</label>
                            <input type="date" class="form-control" id="edit_bday" name="bday">
                        </div>
                        <div class="form-group">
                            <label for="edit_address">Address:</label>
                            <input type="text" class="form-control" id="edit_address" name="address" placeholder="Address" maxlength="1000">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success"><span class="fas fa-check"></span> Save Changes</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Student Modal -->
    <div class="modal fade" id="DeleteForm" tabindex="-1" role="dialog" aria-labelledby="DeleteFormLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Record</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteStudentForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <div class="form-group" hidden>
                            <label class="control-label col-sm-4" for="da_id">ID:</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" id="da_id" name="da_id" value="" maxlength="255">
                            </div>
                        </div>
                        <p id="delete_message"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger deleterecord"><span class="glyphicon glyphicon-check"></span> Delete</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        const studentBaseUrl = "{{ url('students') }}";

        function resetStudentForm() {
            const form = document.getElementById('studentForm');
            form.action = "{{ route('students.store') }}";
            document.getElementById('studentFormMethod').value = 'POST';
            document.getElementById('studentModalTitle').textContent = 'Add New Student';
            document.getElementById('studentFormSubmitBtn').textContent = 'Save';
            form.reset();
        }

        function fillStudentForm(student) {
            document.getElementById('fname').value = student.fname ?? '';
            document.getElementById('lname').value = student.lname ?? '';
            document.getElementById('mname').value = student.mname ?? '';
            document.getElementById('bday').value = student.bday ?? '';
            document.getElementById('address').value = student.address ?? '';
        }

        function fillEditForm(student) {
            document.getElementById('edit_fname').value = student.fname ?? '';
            document.getElementById('edit_lname').value = student.lname ?? '';
            document.getElementById('edit_mname').value = student.mname ?? '';
            document.getElementById('edit_bday').value = student.bday ?? '';
            document.getElementById('edit_address').value = student.address ?? '';
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('addStudentBtn').addEventListener('click', () => {
                resetStudentForm();
            });

            document.querySelectorAll('.editStudentBtn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const student = JSON.parse(btn.getAttribute('data-student'));
                    const form = document.getElementById('editStudentForm');
                    form.action = `${studentBaseUrl}/${student.id}`;
                    fillEditForm(student);
                    $('#EditForm').modal('show');
                });
            });

            document.querySelectorAll('.deleteStudentBtn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const student = JSON.parse(btn.getAttribute('data-student'));
                    const form = document.getElementById('deleteStudentForm');
                    form.action = `${studentBaseUrl}/${student.id}`;
                    document.getElementById('da_id').value = student.id;
                    document.getElementById('delete_message').textContent = `Are you sure you want to delete ${student.fname} ${student.lname}?`;
                    $('#DeleteForm').modal('show');
                });
            });

            const searchBtn = document.getElementById('studentSearchBtn');
            if (searchBtn) {
                searchBtn.addEventListener('click', () => {
                    const query = document.getElementById('studentSearch').value.toLowerCase();
                    document.querySelectorAll('#studentsTable tbody tr').forEach((row) => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(query) ? '' : 'none';
                    });
                });
            }
        });
    </script>
@endsection
