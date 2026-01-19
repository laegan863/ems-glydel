@extends('admin.app')
@section('content')

<div class="wrapper wrapper-content">

    <!-- FILTER FORM -->
    <form method="GET" class="row mb-3">
        <div class="col-md-10">
            <select name="department_id" class="form-control">
                <option value="">All Departments</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                        {{ $department->department_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary" type="submit"><i class="fa fa-filter"></i> Filter</button>
        </div>
    </form>

    <button type="button" class="btn btn-primary mb-2" data-toggle="modal" data-target="#addFacultyModal">
        <i class="fa fa-plus"></i> Add Faculty
    </button>

    <!-- ADD MODAL -->
    <div class="modal inmodal fade" id="addFacultyModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" method="POST" action="{{ route('faculties.store') }}">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Add Faculty</h4>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                        <span class="sr-only">Close</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label>Faculty Name <span class="text-danger">*</span></label>
                        <input type="text" placeholder="Enter Faculty Name" class="form-control" name="faculty_name" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" placeholder="Enter Email Address" class="form-control" name="email">
                    </div>

                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="text" placeholder="Enter Contact Number" class="form-control" name="contact_number">
                    </div>

                    <div class="form-group">
                        <label>Department</label>
                        <select class="form-control" name="department_id">
                            <option value="">Select Department...</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}">
                                    {{ $department->department_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE LIST -->
    <div class="ibox-content">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover dataTables-example text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Faculty Name</th>
                        <th>Email</th>
                        <th>Contact Number</th>
                        <th>Department</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $filteredFaculties = $faculties;
                        if(request('department_id')) {
                            $filteredFaculties = $faculties->where('department_id', request('department_id'));
                        }
                    @endphp
                    @foreach ($filteredFaculties as $faculty)
                        <tr class="gradeX">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $faculty->faculty_name }}</td>
                            <td>{{ $faculty->email ?? 'N/A' }}</td>
                            <td>{{ $faculty->contact_number ?? 'N/A' }}</td>
                            <td>{{ $faculty->department->department_name ?? 'N/A' }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary dim" data-toggle="modal" data-target="#editModal{{ $faculty->id }}">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger dim" onclick="deleteFaculty({{ $faculty->id }})">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal inmodal fade" id="editModal{{ $faculty->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <form class="modal-content" method="POST" action="{{ route('faculties.update', $faculty->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h4 class="modal-title">Edit Faculty</h4>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span aria-hidden="true">&times;</span>
                                            <span class="sr-only">Close</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label>Faculty Name <span class="text-danger">*</span></label>
                                            <input type="text" placeholder="Enter Faculty Name" class="form-control" 
                                                name="faculty_name" value="{{ $faculty->faculty_name }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" placeholder="Enter Email Address" class="form-control" 
                                                name="email" value="{{ $faculty->email }}">
                                        </div>

                                        <div class="form-group">
                                            <label>Contact Number</label>
                                            <input type="text" placeholder="Enter Contact Number" class="form-control" 
                                                name="contact_number" value="{{ $faculty->contact_number }}">
                                        </div>

                                        <div class="form-group">
                                            <label>Department</label>
                                            <select class="form-control" name="department_id">
                                                <option value="">Select Department...</option>
                                                @foreach ($departments as $department)
                                                    <option value="{{ $department->id }}" 
                                                        {{ $faculty->department_id == $department->id ? 'selected' : '' }}>
                                                        {{ $department->department_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function deleteFaculty(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Create a form and submit it
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/faculties/' + id;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endsection
