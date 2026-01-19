@extends('admin.app')
@section('content')
    <div class="wrapper wrapper-content">
        
        <!-- Filter Section -->
        <div class="ibox mb-4 no-print">
            <div class="ibox-title">
                <h5><i class="fa fa-filter"></i> Report Filters</h5>
            </div>
            <div class="ibox-content">
                <form method="GET" class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Exam Status</label>
                            <select name="exam_status" class="form-control" onchange="this.form.submit()">
                                <option value="pending" {{ $examStatus == 'pending' ? 'selected' : '' }}>Pending Exams</option>
                                <option value="finished" {{ $examStatus == 'finished' ? 'selected' : '' }}>Finished Exams</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Report Type</label>
                            <select name="report_type" class="form-control" onchange="this.form.submit()">
                                <option value="faculty" {{ $reportType == 'faculty' ? 'selected' : '' }}>Report per Faculty</option>
                                <option value="course" {{ $reportType == 'course' ? 'selected' : '' }}>Report per Course</option>
                                <option value="room" {{ $reportType == 'room' ? 'selected' : '' }}>Report per Room</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Select Exam</label>
                            <select name="exam_id" class="form-control" onchange="this.form.submit()">
                                <option value="">All {{ ucfirst($examStatus) }} Exams</option>
                                @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}" {{ $selectedExamId == $exam->id ? 'selected' : '' }}>
                                        {{ $exam->ay }} - {{ $exam->semester }} - {{ ucfirst($exam->term) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            @if(count($exams) > 0)
                                <a href="{{ route('admin.reports.download-pdf', ['report_type' => $reportType, 'exam_id' => $selectedExamId, 'exam_status' => $examStatus]) }}" class="btn btn-success btn-block">
                                    <i class="fa fa-download"></i> Download PDF
                                </a>
                            @else
                                <button type="button" class="btn btn-secondary btn-block" disabled>
                                    <i class="fa fa-download"></i> No Exams Available
                                </button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if(count($exams) == 0)
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i> No {{ $examStatus }} exams available for reporting.
            </div>
        @else
            <!-- Report Preview Section -->
            <div id="report-preview">

                <!-- Faculty Report -->
                @if($reportType == 'faculty')
                    <div class="ibox">
                        <div class="ibox-title" style="background-color: #1ab394; color: white;">
                            <h3><i class="fa fa-users"></i> Faculty Schedule Report ({{ ucfirst($examStatus) }})</h3>
                        </div>
                        <div class="ibox-content">
                            @if(count($facultyReportData) == 0)
                                <div class="alert alert-warning">
                                    <i class="fa fa-exclamation-triangle"></i> No schedules found. Make sure subjects are assigned to faculty members.
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="faculty-report-table">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th style="width: 20%;">Name of the Faculty</th>
                                                <th style="width: 25%;">Subjects To Handle</th>
                                                <th style="width: 15%;">Course Year and Section</th>
                                                <th style="width: 12%;">Day</th>
                                                <th style="width: 15%;">Time</th>
                                                <th style="width: 13%;">Room</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($facultyReportData as $data)
                                                @php $firstRow = true; @endphp
                                                @foreach($data['schedules'] as $schedule)
                                                    <tr>
                                                        @if($firstRow)
                                                            <td rowspan="{{ $data['schedules']->count() }}" style="vertical-align: middle; font-weight: bold;">
                                                                {{ $data['faculty']->faculty_name }}
                                                            </td>
                                                            @php $firstRow = false; @endphp
                                                        @endif
                                                        <td>
                                                            {{ $schedule->subject->subject_code }} - {{ $schedule->subject->subject_name }}
                                                        </td>
                                                        <td>
                                                            {{ $schedule->section->course->shortcut ?? '' }} 
                                                            {{ $schedule->section->yearlvl }}{{ $schedule->section->yearlvl == 1 ? 'st' : ($schedule->section->yearlvl == 2 ? 'nd' : ($schedule->section->yearlvl == 3 ? 'rd' : 'th')) }} Year
                                                            - {{ $schedule->section->section_name }}
                                                        </td>
                                                        <td>{{ \Carbon\Carbon::parse($schedule->exam_date)->format('l') }}</td>
                                                        <td>
                                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} - 
                                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                                                        </td>
                                                        <td>{{ $schedule->room->room_number }}</td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Course Report -->
                @if($reportType == 'course')
                    @if(count($courseReportData) == 0)
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i> No schedules found for courses.
                        </div>
                    @else
                        @foreach($courseReportData as $data)
                            <div class="ibox mb-4">
                                <div class="ibox-title" style="background-color: #1ab394; color: white;">
                                    <h3>
                                        <i class="fa fa-graduation-cap"></i> 
                                        {{ $data['course']->course_name }} ({{ $data['course']->shortcut }})
                                    </h3>
                                </div>
                                <div class="ibox-content">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th style="width: 5%;">#</th>
                                                    <th style="width: 20%;">Faculty</th>
                                                    <th style="width: 20%;">Subject</th>
                                                    <th style="width: 15%;">Section</th>
                                                    <th style="width: 10%;">Day</th>
                                                    <th style="width: 15%;">Time</th>
                                                    <th style="width: 15%;">Room</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data['schedules'] as $schedule)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $schedule->subject->faculty->faculty_name ?? 'Not Assigned' }}</td>
                                                        <td>{{ $schedule->subject->subject_code }} - {{ $schedule->subject->subject_name }}</td>
                                                        <td>
                                                            {{ $schedule->section->yearlvl }}{{ $schedule->section->yearlvl == 1 ? 'st' : ($schedule->section->yearlvl == 2 ? 'nd' : ($schedule->section->yearlvl == 3 ? 'rd' : 'th')) }} Year
                                                            - {{ $schedule->section->section_name }}
                                                        </td>
                                                        <td>{{ \Carbon\Carbon::parse($schedule->exam_date)->format('l') }}</td>
                                                        <td>
                                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} - 
                                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                                                        </td>
                                                        <td>{{ $schedule->room->room_number }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @endif

                <!-- Room Report -->
                @if($reportType == 'room')
                    @if(count($roomReportData) == 0)
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i> No schedules found for rooms.
                        </div>
                    @else
                        @foreach($roomReportData as $data)
                            <div class="ibox mb-4">
                                <div class="ibox-title" style="background-color: #1ab394; color: white;">
                                    <h3>
                                        <i class="fa fa-home"></i> 
                                        Room: {{ $data['room']->room_number }} - {{ $data['room']->location }}
                                    </h3>
                                </div>
                                <div class="ibox-content">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th style="width: 5%;">#</th>
                                                    <th style="width: 15%;">Date</th>
                                                    <th style="width: 15%;">Time</th>
                                                    <th style="width: 20%;">Subject</th>
                                                    <th style="width: 15%;">Course/Section</th>
                                                    <th style="width: 15%;">Faculty</th>
                                                    <th style="width: 15%;">Proctor</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data['schedules'] as $schedule)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($schedule->exam_date)->format('M d, Y') }}</td>
                                                        <td>
                                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} - 
                                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                                                        </td>
                                                        <td>{{ $schedule->subject->subject_code }} - {{ $schedule->subject->subject_name }}</td>
                                                        <td>
                                                            {{ $schedule->section->course->shortcut ?? '' }} 
                                                            {{ $schedule->section->yearlvl }}{{ $schedule->section->yearlvl == 1 ? 'st' : ($schedule->section->yearlvl == 2 ? 'nd' : ($schedule->section->yearlvl == 3 ? 'rd' : 'th')) }}-{{ $schedule->section->section_name }}
                                                        </td>
                                                        <td>{{ $schedule->subject->faculty->faculty_name ?? 'Not Assigned' }}</td>
                                                        <td>{{ $schedule->proctor->proctor_name }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @endif
            </div>
        @endif
    </div>
@endsection

@section('styles')
<style>
    .ibox {
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .table th {
        background-color: #f5f5f5;
    }
    
    .thead-dark th {
        background-color: #343a40;
        color: white;
    }
</style>
@endsection
