@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">

        <button type="button" class="btn btn-primary mb-2" data-toggle="modal" data-target="#myModal5">
            <i class="fa fa-plus"></i> Add Exam
        </button>

        <div class="modal inmodal fade" id="myModal5" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form class="modal-content" method="POST" action="{{ route('exams.store') }}">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                        <h4 class="modal-title">
                            Add Exam
                        </h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>A.Y</label>
                            <input type="text" placeholder="Enter A.Y" class="form-control" name="ay">
                        </div>
                        <div class="form-group">
                            <label>Semester</label>
                            <select name="semester" id="" class="form-control">
                                <option value="1st">1st</option>
                                <option value="2nd">2nd</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Term</label>
                            <select name="term" id="" class="form-control">
                                <option value="midterm">Midterm</option>
                                <option value="final">Final</option>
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

        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover dataTables-example text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>A.Y</th>
                            <th>Semester</th>
                            <th>Term</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $data = \App\Models\Exam::all();
                        @endphp
                        @foreach ($data as $exam)
                            <tr class="gradeX">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $exam->ay }}</td>
                                <td>{{ $exam->semester }}</td>
                                <td>{{ ucfirst($exam->term) }}</td>
                                <td>
                                    @if($exam->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($exam->status == 'published')
                                        <span class="badge badge-success">Published</span>
                                    @else
                                        <span class="badge badge-secondary">Finished</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($exam->status == 'pending')
                                        <button class="btn btn-sm btn-success dim" onclick="updateStatus({{ $exam->id }}, 'published')">
                                            <i class="fa fa-check"></i> Publish
                                        </button>
                                    @elseif($exam->status == 'published')
                                        <button class="btn btn-sm btn-info dim" onclick="updateStatus({{ $exam->id }}, 'finished')">
                                            <i class="fa fa-flag-checkered"></i> Finish
                                        </button>
                                    @endif
                                    
                                    <button class="btn btn-sm btn-primary dim" data-toggle="modal" data-target="#editModal{{ $exam->id }}">
                                        <i class="fa fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger dim" onclick="deleteExam({{ $exam->id }})">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal inmodal fade" id="editModal{{ $exam->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('exams.update', $exam->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h4 class="modal-title">Edit Exam</h4>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span aria-hidden="true">&times;</span>
                                                    <span class="sr-only">Close</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>A.Y</label>
                                                    <input type="text" placeholder="Enter A.Y" 
                                                        class="form-control" name="ay" value="{{ $exam->ay }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Semester</label>
                                                    <select name="semester" class="form-control" required>
                                                        <option value="1st" {{ $exam->semester == '1st' ? 'selected' : '' }}>1st</option>
                                                        <option value="2nd" {{ $exam->semester == '2nd' ? 'selected' : '' }}>2nd</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Term</label>
                                                    <select name="term" class="form-control" required>
                                                        <option value="midterm" {{ $exam->term == 'midterm' ? 'selected' : '' }}>Midterm</option>
                                                        <option value="final" {{ $exam->term == 'final' ? 'selected' : '' }}>Final</option>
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
    function updateStatus(id, status) {
        const statusText = status === 'published' ? 'Publish' : 'Finish';
        const statusMsg = status === 'published' ? 
            'This will make the exam visible and allow scheduling.' : 
            'This will mark the exam as completed.';
        
        swal.fire({
            title: `${statusText} this exam?`,
            text: statusMsg,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: `Yes, ${statusText.toLowerCase()} it!`
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = `/exams/${id}/update-status`;
                
                var csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                var statusField = document.createElement('input');
                statusField.type = 'hidden';
                statusField.name = 'status';
                statusField.value = status;
                
                form.appendChild(csrfToken);
                form.appendChild(statusField);
                document.body.appendChild(form);
                
                form.submit();
            }
        });
    }

    function deleteExam(id) {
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
                form.action = '/exams/' + id;
                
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
