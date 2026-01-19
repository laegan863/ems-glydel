@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">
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
                        @foreach ($sections as $section)
                            <tr class="gradeX">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $section->section_name }}</td>
                                <td>{{ $section->yearlvl }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.schedules.view', $section->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-eye"></i> View Schedules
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