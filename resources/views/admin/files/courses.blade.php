@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">
        <button type="button" class="btn btn-primary mb-2" data-toggle="modal" data-target="#myModal5">
            <i class="fa fa-plus"></i> Add Course
        </button>

        <div class="modal inmodal fade" id="myModal5" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form class="modal-content" method="POST" action="{{ route('courses.store') }}">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                        <h4 class="modal-title">
                            Add Course
                        </h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Course Name</label>
                            <input type="text" placeholder="Enter Course Name" class="form-control" name="course_name">
                        </div>
                        <div class="form-group">
                            <label>Shortcut</label>
                            <input type="text" placeholder="Enter Shortcut" class="form-control" name="shortcut">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover dataTables-example text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Shortcut</th>
                            <th>Department Name</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $data = \App\Models\Course::all();
                        @endphp
                        @foreach ($data as $item)
                            <tr class="gradeX">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->shortcut }}</td>
                                <td>{{ $item->course_name }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary dim" data-toggle="modal" data-target="#editModal{{ $item->id }}">
                                        <i class="fa fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger dim" onclick="deleteCourse({{ $item->id }})">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                    <button onclick="viewCourse({{ $item->id }}, `{{ $item->shortcut }}`)" class="btn btn-sm btn-info dim">
                                        <i class="fa fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal inmodal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form class="modal-content" method="POST" action="{{ route('courses.update', $item->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h4 class="modal-title">Edit Course</h4>
                                            <button type="button" class="close" data-dismiss="modal">
                                                <span aria-hidden="true">&times;</span>
                                                <span class="sr-only">Close</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Course Name</label>
                                                <input type="text" placeholder="Enter Course Name" 
                                                    class="form-control" name="course_name" value="{{ $item->course_name }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Shortcut</label>
                                                <input type="text" placeholder="Enter Shortcut" 
                                                    class="form-control" name="shortcut" value="{{ $item->shortcut }}" required>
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
    function viewCourse(id, name) {
        window.location.href = `{{ url("admin/year-level") }}` + '?id=' + id + '&course=' + name;
    }

    function deleteCourse(id) {
        swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = '/courses/' + id;
                
                var csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                var methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                
                form.submit();
            }
        });
    }
</script>
@endsection
