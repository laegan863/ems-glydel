@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover dataTables-example text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Year Level</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (range(1, 4) as $yearLevel)
                            <tr class="gradeX">
                                <td>{{ $yearLevel }}</td>
                                <td>{{ $yearLevel }}{{ $yearLevel == 1 ? 'st' : ($yearLevel == 2 ? 'nd' : ($yearLevel == 3 ? 'rd' : 'th')) }} Year</td>
                                <td class="text-center">
                                    <button onclick="viewSections({{ $yearLevel }})" class="btn btn-sm btn-info dim"><i class="fa fa-eye"></i> View Sections</button>
                                    <button onclick="viewSubjects({{ $yearLevel }})" class="btn btn-sm btn-primary dim"><i class="fa fa-eye"></i> View Subjects</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
<script>
    function viewSections(yearLevel) {
        const urlParams = new URLSearchParams(window.location.search);
        const courseId = urlParams.get('id');
        if (courseId) {
            window.location.href = `{{ url("admin/sections") }}` + '?course_id=' + courseId + '&yearlvl=' + yearLevel;
        } else {
            alert('Course ID is missing in the URL.');
        }
    }

    function viewSubjects(yearLevel) {
        const urlParams = new URLSearchParams(window.location.search);
        const courseId = urlParams.get('id');
        if (courseId) {
            window.location.href = `{{ url("admin/subjects") }}` + '?course_id=' + courseId + '&yearlvl=' + yearLevel;
        } else {
            alert('Course ID is missing in the URL.');
        }
    }
</script>
@endsection
