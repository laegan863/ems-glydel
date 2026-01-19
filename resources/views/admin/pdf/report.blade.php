<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>
        @if($reportType == 'faculty')
            Faculty Schedule Report
        @elseif($reportType == 'course')
            Course Schedule Report
        @else
            Room Schedule Report
        @endif
    </title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            padding: 50px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .header h2 {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .header h3 {
            font-size: 12px;
            font-weight: normal;
            margin-bottom: 10px;
        }
        
        .header h4 {
            font-size: 13px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 3px;
        }
        
        .header p {
            font-size: 10px;
            margin-bottom: 5px;
        }
        
        .header hr {
            border: none;
            border-top: 1px solid #000;
            margin: 10px 0;
        }
        
        .course-title {
            font-size: 12px;
            font-weight: bold;
            margin: 15px 0 10px 0;
            text-align: center;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table th, table td {
            border: 1px solid #000;
            padding: 8px 6px;
            text-align: left;
            font-size: 9px;
        }
        
        table th {
            background-color: #fff;
            font-weight: bold;
            text-align: center;
            padding: 10px 6px;
        }
        
        .faculty-name {
            font-weight: bold;
            vertical-align: top;
            padding: 8px 6px;
        }
        
        .signature-section {
            margin-top: 40px;
            page-break-inside: avoid;
        }
        
        .signature-row {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        
        .signature-col {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            vertical-align: top;
        }
        
        .signature-col p {
            margin-bottom: 5px;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            display: inline-block;
            min-width: 180px;
            padding-top: 5px;
            margin-top: 40px;
        }
        
        .signature-title {
            font-weight: bold;
            font-size: 9px;
        }
        
        .signature-name {
            font-weight: bold;
            font-size: 10px;
            text-decoration: underline;
        }
        
        .center-signature {
            text-align: center;
            margin-top: 20px;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        .text-center {
            text-align: center;
        }
        
        .numbered {
            width: 25px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>West Visayas State University</h1>
        <h3>Formerly West Negros College</h3>
        <h2>HIMAMAYLAN CITY CAMPUS</h2>
        <p>Brgy. Caradio-an, Himamaylan City, Negros Occidental 6108</p>
        <p>Tel No. (034) 388-3182</p>
        <hr>
        <h4>
            SCHEDULE OF 
            @if($selectedExam)
                {{ strtoupper($selectedExam->term) }} EXAM
            @else
                {{ strtoupper($examStatus ?? 'PENDING') }} EXAMINATIONS
            @endif
        </h4>
        <h4>
            @if($selectedExam)
                {{ strtoupper($selectedExam->semester) }} SEMESTER, AY {{ $selectedExam->ay }}
            @else
                ALL {{ strtoupper($examStatus ?? 'PENDING') }} EXAMS
            @endif
        </h4>
    </div>

    <!-- Faculty Report -->
    @if($reportType == 'faculty')
        @if(count($facultyReportData) > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 18%;">Name of the Faculty</th>
                        <th style="width: 32%;">Subjects To Handle</th>
                        <th style="width: 18%;">Course Year and Section</th>
                        <th style="width: 10%;">Day</th>
                        <th style="width: 12%;">Time</th>
                        <th style="width: 10%;">Room</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($facultyReportData as $index => $data)
                        @php $firstRow = true; $count = $data['schedules']->count(); @endphp
                        @foreach($data['schedules'] as $schedule)
                            <tr>
                                @if($firstRow)
                                    <td class="faculty-name" rowspan="{{ $count }}">
                                        {{ $index + 1 }}. {{ $data['faculty']->faculty_name }}
                                    </td>
                                    @php $firstRow = false; @endphp
                                @endif
                                <td>{{ $schedule->subject->subject_code }} - {{ $schedule->subject->subject_name }}</td>
                                <td class="text-center">
                                    {{ $schedule->section->course->shortcut ?? '' }} {{ $schedule->section->yearlvl }}-{{ $schedule->section->section_name }}
                                </td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($schedule->exam_date)->format('D') }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($schedule->start_time)->format('h:iA') }}-{{ \Carbon\Carbon::parse($schedule->end_time)->format('h:iA') }}</td>
                                <td class="text-center">{{ $schedule->room->room_number }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No faculty schedules found.</p>
        @endif
    @endif

    <!-- Course Report -->
    @if($reportType == 'course')
        @foreach($courseReportData as $data)
            <div class="course-title">{{ strtoupper($data['course']->course_name) }}</div>
            <table>
                <thead>
                    <tr>
                        <th class="numbered">#</th>
                        <th style="width: 20%;">Faculty</th>
                        <th style="width: 25%;">Subject</th>
                        <th style="width: 15%;">Section</th>
                        <th style="width: 10%;">Day</th>
                        <th style="width: 15%;">Time</th>
                        <th style="width: 10%;">Room</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['schedules'] as $schedule)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $schedule->subject->faculty->faculty_name ?? 'Not Assigned' }}</td>
                            <td>{{ $schedule->subject->subject_code }} - {{ $schedule->subject->subject_name }}</td>
                            <td class="text-center">
                                {{ $schedule->section->yearlvl }}-{{ $schedule->section->section_name }}
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($schedule->exam_date)->format('D') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($schedule->start_time)->format('h:iA') }}-{{ \Carbon\Carbon::parse($schedule->end_time)->format('h:iA') }}</td>
                            <td class="text-center">{{ $schedule->room->room_number }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif

    <!-- Room Report -->
    @if($reportType == 'room')
        @foreach($roomReportData as $data)
            <div class="course-title">ROOM: {{ $data['room']->room_number }} - {{ $data['room']->location }}</div>
            <table>
                <thead>
                    <tr>
                        <th class="numbered">#</th>
                        <th style="width: 12%;">Date</th>
                        <th style="width: 15%;">Time</th>
                        <th style="width: 23%;">Subject</th>
                        <th style="width: 15%;">Course/Section</th>
                        <th style="width: 18%;">Faculty</th>
                        <th style="width: 12%;">Proctor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['schedules'] as $schedule)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($schedule->exam_date)->format('M d, Y') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($schedule->start_time)->format('h:iA') }}-{{ \Carbon\Carbon::parse($schedule->end_time)->format('h:iA') }}</td>
                            <td>{{ $schedule->subject->subject_code }} - {{ $schedule->subject->subject_name }}</td>
                            <td class="text-center">{{ $schedule->section->course->shortcut ?? '' }} {{ $schedule->section->yearlvl }}-{{ $schedule->section->section_name }}</td>
                            <td>{{ $schedule->subject->faculty->faculty_name ?? 'Not Assigned' }}</td>
                            <td>{{ $schedule->proctor->proctor_name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-row">
            <div class="signature-col">
                <p>Prepared by:</p>
                <div class="signature-line">
                    <span class="signature-title">Schedule Coordinator</span>
                </div>
            </div>
            <div class="signature-col">
                <p>Certified Correct:</p>
                <div class="signature-line">
                    <span class="signature-title">Director, School of ICT</span>
                </div>
            </div>
            <div class="signature-col">
                <p>Received by:</p>
                <div class="signature-line">
                    <span class="signature-title">Chair, Department</span>
                </div>
            </div>
        </div>
        <div class="center-signature">
            <div class="signature-line">
                <span class="signature-title">Director of Academic Affairs</span>
            </div>
        </div>
    </div>
</body>
</html>
