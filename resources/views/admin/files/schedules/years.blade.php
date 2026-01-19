@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">
        <div class="row">
            <div class="col-md-3">
                <div class="ibox">
                    <div class="ibox-content text-center">
                        <h3>First Year</h3>
                        <div class="m-b-sm">
                            <i class="fa fa-users fa-2x text-warning"></i>
                        </div>
                        <p class="font-bold">View sections and their schedules</p>
                        <div class="text-center">
                            <a href="{{ route('admin.schedules.sections', ['course' => $course->id, 'year' => 1]) }}" class="btn btn-xs btn-primary">View Sections</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="ibox">
                    <div class="ibox-content text-center">
                        <h3>Second Year</h3>
                        <div class="m-b-sm">
                            <i class="fa fa-users fa-2x text-warning"></i>
                        </div>
                        <p class="font-bold">View sections and their schedules</p>
                        <div class="text-center">
                            <a href="{{ route('admin.schedules.sections', ['course' => $course->id, 'year' => 2]) }}" class="btn btn-xs btn-primary">View Sections</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="ibox">
                    <div class="ibox-content text-center">
                        <h3>Third Year</h3>
                        <div class="m-b-sm">
                            <i class="fa fa-users fa-2x text-warning"></i>
                        </div>
                        <p class="font-bold">View sections and their schedules</p>
                        <div class="text-center">
                            <a href="{{ route('admin.schedules.sections', ['course' => $course->id, 'year' => 3]) }}" class="btn btn-xs btn-primary">View Sections</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="ibox">
                    <div class="ibox-content text-center">
                        <h3>Fourth Year</h3>
                        <div class="m-b-sm">
                            <i class="fa fa-users fa-2x text-warning"></i>
                        </div>
                        <p class="font-bold">View sections and their schedules</p>
                        <div class="text-center">
                            <a href="{{ route('admin.schedules.sections', ['course' => $course->id, 'year' => 4]) }}" class="btn btn-xs btn-primary">View Sections</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection