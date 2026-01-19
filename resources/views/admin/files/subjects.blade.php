@extends('admin.app')
@section('content')

@php
    use Illuminate\Support\Facades\Request;
    use App\Models\Course;
    use App\Models\Subject;
    use App\Models\Faculty;

    // Get selected filters from URL
    $selectedCourseId = Request::query('course_id');
    $selectedYearLvl = Request::query('yearlvl');

    // Filter Data
    $query = Subject::with('faculty');
    
    if ($selectedCourseId) {
        $query->where('course_id', $selectedCourseId);
    }
    
    if ($selectedYearLvl) {
        $query->where('yearlvl', $selectedYearLvl);
    }
    
    $data = $query->get();

    $courses = Course::all();
    $faculties = Faculty::all();
@endphp

<div class="wrapper wrapper-content">

    <!-- FILTER FORM -->
    <form method="GET" class="row mb-3">
        <div class="col-md-5">
            <select name="course_id" class="form-control">
                <option value="">All Courses</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ $selectedCourseId == $course->id ? 'selected' : '' }}>
                        {{ $course->course_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <select name="yearlvl" class="form-control">
                <option value="">All Year Levels</option>
                <option value="1" {{ $selectedYearLvl == '1' ? 'selected' : '' }}>1st Year</option>
                <option value="2" {{ $selectedYearLvl == '2' ? 'selected' : '' }}>2nd Year</option>
                <option value="3" {{ $selectedYearLvl == '3' ? 'selected' : '' }}>3rd Year</option>
                <option value="4" {{ $selectedYearLvl == '4' ? 'selected' : '' }}>4th Year</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary" type="submit"><i class="fa fa-filter"></i> Filter</button>
        </div>
    </form>

    <button type="button" class="btn btn-primary mb-2" data-toggle="modal" data-target="#myModal5">
        <i class="fa fa-plus"></i> Add Subject
    </button>

    <!-- ADD MODAL -->
    <div class="modal inmodal fade" id="myModal5" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" method="POST" action="{{ route('subject.store') }}">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Add Subject</h4>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                        <span class="sr-only">Close</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label>Subject Code</label>
                        <input type="text" placeholder="Enter Subject Code (e.g., CS101)" class="form-control" name="subject_code" required>
                    </div>

                    <div class="form-group">
                        <label>Subject Name</label>
                        <input type="text" placeholder="Enter Subject Name" class="form-control" name="subject_name" required>
                    </div>

                    <div class="form-group">
                        <label>Course</label>
                        <select class="form-control" name="course_id" required>
                            <option value="">Choose here...</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" 
                                    {{ ($selectedCourseId && $course->id == $selectedCourseId) ? 'selected' : '' }}>
                                    {{ $course->course_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Year Level</label>
                        <select class="form-control" name="yearlvl" required>
                            <option value="1" {{ $selectedYearLvl == '1' ? 'selected' : '' }}>1st Year</option>
                            <option value="2" {{ $selectedYearLvl == '2' ? 'selected' : '' }}>2nd Year</option>
                            <option value="3" {{ $selectedYearLvl == '3' ? 'selected' : '' }}>3rd Year</option>
                            <option value="4" {{ $selectedYearLvl == '4' ? 'selected' : '' }}>4th Year</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Faculty (Instructor)</label>
                        <select class="form-control" name="faculty_id">
                            <option value="">Select Faculty...</option>
                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty->id }}">
                                    {{ $faculty->faculty_name }}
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
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Course</th>
                        <th>Year Level</th>
                        <th>Faculty</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $subject)
                        <tr class="gradeX">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $subject->subject_code }}</td>
                            <td>{{ $subject->subject_name }}</td>
                            <td>{{ $subject->course->course_name }}</td>
                            <td>{{ $subject->yearlvl }}{{ $subject->yearlvl == 1 ? 'st' : ($subject->yearlvl == 2 ? 'nd' : ($subject->yearlvl == 3 ? 'rd' : 'th')) }} Year</td>
                            <td>{{ $subject->faculty->faculty_name ?? 'Not Assigned' }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary dim" data-toggle="modal" data-target="#editModal{{ $subject->id }}">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger dim" onclick="deleteSubject({{ $subject->id }})">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Modals (outside of table) -->
    @foreach ($data as $subject)
        <div class="modal inmodal fade" id="editModal{{ $subject->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form class="modal-content" method="POST" action="{{ route('subject.update', $subject->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Subject</h4>
                        <button type="button" class="close" data-dismiss="modal">
                            <span aria-hidden="true">&times;</span>
                            <span class="sr-only">Close</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Subject Code</label>
                            <input type="text" placeholder="Enter Subject Code" class="form-control" 
                                name="subject_code" value="{{ $subject->subject_code }}" required>
                        </div>

                        <div class="form-group">
                            <label>Subject Name</label>
                            <input type="text" placeholder="Enter Subject Name" class="form-control" 
                                name="subject_name" value="{{ $subject->subject_name }}" required>
                        </div>

                        <div class="form-group">
                            <label>Course</label>
                            <select class="form-control" name="course_id" required>
                                <option value="">Choose here...</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" 
                                        {{ $subject->course_id == $course->id ? 'selected' : '' }}>
                                        {{ $course->course_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Year Level</label>
                            <select class="form-control" name="yearlvl" required>
                                <option value="1" {{ $subject->yearlvl == 1 ? 'selected' : '' }}>1st Year</option>
                                <option value="2" {{ $subject->yearlvl == 2 ? 'selected' : '' }}>2nd Year</option>
                                <option value="3" {{ $subject->yearlvl == 3 ? 'selected' : '' }}>3rd Year</option>
                                <option value="4" {{ $subject->yearlvl == 4 ? 'selected' : '' }}>4th Year</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Faculty (Instructor)</label>
                            <select class="form-control" name="faculty_id">
                                <option value="">Select Faculty...</option>
                                @foreach ($faculties as $faculty)
                                    <option value="{{ $faculty->id }}" 
                                        {{ $subject->faculty_id == $faculty->id ? 'selected' : '' }}>
                                        {{ $faculty->faculty_name }}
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

</div>
@endsection

@section('scripts')
<script>
    function deleteSubject(id) {
        swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Create a form and submit it
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = '/subjects/' + id;
                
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
