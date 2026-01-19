@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">
        <!-- Statistics Cards Row -->
        <div class="row">
            <div class="col-lg-3">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5><i class="fa fa-book"></i> Total Exams</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins text-primary">{{ $totalExams }}</h1>
                        <small>All exam records</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5><i class="fa fa-calendar"></i> Total Schedules</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins text-success">{{ $totalSchedules }}</h1>
                        <small>All schedule records</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5><i class="fa fa-users"></i> Total Proctors</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins text-info">{{ $totalProctors }}</h1>
                        <small>Available proctors</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5><i class="fa fa-home"></i> Total Rooms</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins text-warning">{{ $totalRooms }}</h1>
                        <small>Available rooms</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Exam Status Cards Row -->
        <div class="row">
            <div class="col-lg-4">
                <div class="ibox">
                    <div class="ibox-title" style="background-color: #f8ac59; color: white;">
                        <h5><i class="fa fa-clock-o"></i> Pending Exams</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins" style="color: #f8ac59;">{{ $pendingExams }}</h1>
                        <small>Awaiting publication</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ibox">
                    <div class="ibox-title" style="background-color: #1ab394; color: white;">
                        <h5><i class="fa fa-check-circle"></i> Published Exams</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins" style="color: #1ab394;">{{ $publishedExams }}</h1>
                        <small>Currently active</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ibox">
                    <div class="ibox-title" style="background-color: #676a6c; color: white;">
                        <h5><i class="fa fa-flag-checkered"></i> Finished Exams</h5>
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins" style="color: #676a6c;">{{ $finishedExams }}</h1>
                        <small>Completed exams</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row">
            <div class="col-lg-6">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Exam Status Distribution</h5>
                    </div>
                    <div class="ibox-content">
                        <canvas id="examStatusChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Schedules by Course</h5>
                    </div>
                    <div class="ibox-content">
                        <canvas id="courseScheduleChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Schedules Table -->
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Recent Schedules</h5>
                    </div>
                    <div class="ibox-content">
                        @if($recentSchedules->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Exam</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Subject</th>
                                            <th>Section</th>
                                            <th>Room</th>
                                            <th>Proctor</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentSchedules as $schedule)
                                            <tr>
                                                <td>{{ $schedule->exam->ay }} - {{ $schedule->exam->semester }}</td>
                                                <td>{{ \Carbon\Carbon::parse($schedule->exam_date)->format('M d, Y') }}</td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} - 
                                                    {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                                                </td>
                                                <td>{{ $schedule->subject->subject_code }}</td>
                                                <td>{{ $schedule->section->section_name }}</td>
                                                <td>{{ $schedule->room->room_number }}</td>
                                                <td>{{ $schedule->proctor->proctor_name }}</td>
                                                <td>
                                                    @if($schedule->exam->status == 'pending')
                                                        <span class="badge badge-warning">Pending</span>
                                                    @elseif($schedule->exam->status == 'published')
                                                        <span class="badge badge-success">Published</span>
                                                    @else
                                                        <span class="badge badge-secondary">Finished</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle"></i> No schedules found.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Statistics Row -->
        <div class="row">
            <div class="col-lg-4">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5><i class="fa fa-graduation-cap"></i> Courses & Sections</h5>
                    </div>
                    <div class="ibox-content">
                        <div class="row">
                            <div class="col-6 text-center">
                                <h2 class="text-primary">{{ $totalCourses }}</h2>
                                <small>Courses</small>
                            </div>
                            <div class="col-6 text-center">
                                <h2 class="text-success">{{ $totalSections }}</h2>
                                <small>Sections</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5><i class="fa fa-book"></i> Total Subjects</h5>
                    </div>
                    <div class="ibox-content text-center">
                        <h2 class="text-info">{{ $totalSubjects }}</h2>
                        <small>Registered subjects</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5><i class="fa fa-pie-chart"></i> System Overview</h5>
                    </div>
                    <div class="ibox-content">
                        <ul class="list-group">
                            <li class="list-group-item">
                                <span class="badge badge-primary float-right">{{ $totalExams }}</span>
                                Total Exams
                            </li>
                            <li class="list-group-item">
                                <span class="badge badge-success float-right">{{ $totalSchedules }}</span>
                                Total Schedules
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Exam Status Pie Chart
    const examStatusCtx = document.getElementById('examStatusChart').getContext('2d');
    const examStatusChart = new Chart(examStatusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Published', 'Finished'],
            datasets: [{
                data: [
                    {{ $examStatusData['pending'] }},
                    {{ $examStatusData['published'] }},
                    {{ $examStatusData['finished'] }}
                ],
                backgroundColor: [
                    '#f8ac59',
                    '#1ab394',
                    '#676a6c'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                title: {
                    display: false
                }
            }
        }
    });

    // Course Schedule Bar Chart
    const courseScheduleCtx = document.getElementById('courseScheduleChart').getContext('2d');
    const courseScheduleChart = new Chart(courseScheduleCtx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($courseScheduleData as $data)
                    '{{ $data["course"] }}',
                @endforeach
            ],
            datasets: [{
                label: 'Number of Schedules',
                data: [
                    @foreach($courseScheduleData as $data)
                        {{ $data["count"] }},
                    @endforeach
                ],
                backgroundColor: '#1ab394',
                borderColor: '#1ab394',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
@endsection
