@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">

        <button type="button" class="btn btn-primary mb-2" data-toggle="modal" data-target="#myModal5">
            <i class="fa fa-plus"></i> Add Section
        </button>

        <div class="modal inmodal fade" id="myModal5" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form class="modal-content" method="POST" action="{{ route('sections.store') }}">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                        <h4 class="modal-title">
                            Add Section
                        </h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Section Name / #</label>
                            <input type="text" placeholder="Enter Section Name" class="form-control" name="section_name">
                        </div>
                        <div class="form-group">
                            {{-- <label>Year Level</label> --}}
                            <input type="text" class="form-control" name="yearlvl" value="{{ Request::query('yearlvl') }}" hidden>
                        </div>
                        <div class="form-group">
                            {{-- <label>Section Name</label> --}}
                            <input type="text" class="form-control" name="course_id" value="{{ Request::query('course_id') }}" hidden>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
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
                            <th>Section Name</th>
                            <th>Year Level</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $data = \App\Models\Section::join('courses', 'sections.course_id', '=', 'courses.id')
                                ->where('sections.course_id', Request::query('course_id'))
                                ->where('sections.yearlvl', Request::query('yearlvl'))
                                ->select('sections.*', 'courses.course_name')       
                                ->get();
                        @endphp
                        @foreach ($data as $section)
                            <tr class="gradeX">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $section->section_name }}</td>
                                <td>{{ $section->yearlvl }}{{ $section->yearlvl == 1 ? 'st' : ($section->yearlvl == 2 ? 'nd' : ($section->yearlvl == 3 ? 'rd' : 'th')) }} Year</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary dim" data-toggle="modal" data-target="#editModal{{ $section->id }}">
                                        <i class="fa fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger dim" onclick="deleteSection({{ $section->id }})">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal inmodal fade" id="editModal{{ $section->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form class="modal-content" method="POST" action="{{ route('sections.update', $section->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h4 class="modal-title">Edit Section</h4>
                                            <button type="button" class="close" data-dismiss="modal">
                                                <span aria-hidden="true">&times;</span>
                                                <span class="sr-only">Close</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Section Name / #</label>
                                                <input type="text" placeholder="Enter Section Name" class="form-control" 
                                                    name="section_name" value="{{ $section->section_name }}" required>
                                            </div>
                                            <input type="hidden" name="yearlvl" value="{{ $section->yearlvl }}">
                                            <input type="hidden" name="course_id" value="{{ $section->course_id }}">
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
    function deleteSection(id) {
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
                form.action = '/sections/' + id;
                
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
