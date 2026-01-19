@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover dataTables-example text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Course Name</th>
                            <th>Shortcut</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr class="gradeX">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $course->course_name }}</td>
                                <td>{{ $course->shortcut }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.schedules.years', $course->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-eye"></i> View Years
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection