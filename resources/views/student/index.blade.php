<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Schedules - Student Portal</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --dark-color: #5a5c69;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 30px;
            margin-bottom: 30px;
            border: none;
        }

        .header-card h1 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 2.5rem;
        }

        .header-card p {
            color: var(--secondary-color);
            font-size: 1.1rem;
            margin-bottom: 0;
        }

        .filter-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            padding: 25px;
            margin-bottom: 30px;
        }

        .filter-card h5 {
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .filter-card h5 i {
            margin-right: 10px;
            color: var(--primary-color);
        }

        .form-select, .btn {
            border-radius: 10px;
            padding: 12px 20px;
            font-size: 1rem;
        }

        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #2e59d9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }

        .btn-outline-secondary {
            border: 2px solid var(--secondary-color);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-secondary:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .schedule-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            margin-bottom: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .schedule-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }

        .schedule-header {
            background: linear-gradient(135deg, var(--primary-color), #5a67d8);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .schedule-header h4 {
            margin: 0;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .exam-badge {
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .schedule-body {
            padding: 25px;
        }

        .schedule-item {
            border-left: 4px solid var(--primary-color);
            padding: 15px;
            margin-bottom: 15px;
            background: #f8f9fc;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .schedule-item:hover {
            background: #eaecf4;
            border-left-color: var(--success-color);
        }

        .schedule-item:last-child {
            margin-bottom: 0;
        }

        .schedule-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 10px;
        }

        .schedule-info {
            flex: 1;
            min-width: 200px;
        }

        .schedule-label {
            font-size: 0.85rem;
            color: var(--secondary-color);
            font-weight: 500;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }

        .schedule-label i {
            margin-right: 8px;
            width: 20px;
            color: var(--primary-color);
        }

        .schedule-value {
            font-size: 1rem;
            color: var(--dark-color);
            font-weight: 600;
        }

        .no-schedules {
            text-align: center;
            padding: 60px 20px;
            color: var(--secondary-color);
        }

        .no-schedules i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #d1d3e2;
        }

        .no-schedules h4 {
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .loading-spinner {
            text-align: center;
            padding: 60px 20px;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
            border-width: 0.3rem;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .filter-card, .btn {
                display: none !important;
            }
            
            .schedule-card {
                page-break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }

        @media (max-width: 768px) {
            .header-card h1 {
                font-size: 1.8rem;
            }
            
            .schedule-header {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .schedule-info {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container main-container">
        <!-- Header -->
        <div class="header-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-calendar-alt"></i> Examination Schedules</h1>
                    <p>View all published examination schedules</p>
                </div>
                <div>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-sign-in-alt"></i> Admin Login
                    </a>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-card">
            <h5><i class="fas fa-filter"></i> Filter Schedules</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Examination Period</label>
                    <select id="examFilter" class="form-select">
                        <option value="">All Exams</option>
                        @foreach($publishedExams as $exam)
                            <option value="{{ $exam->id }}">
                                {{ $exam->ay }} - {{ $exam->semester }} Semester - {{ ucfirst($exam->term) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Course/Program</label>
                    <select id="courseFilter" class="form-select">
                        <option value="">All Courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->course_name }} ({{ $course->shortcut }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Actions</label>
                    <div class="d-flex gap-2">
                        <button onclick="loadSchedules()" class="btn btn-primary flex-fill">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedules Container -->
        <div id="schedulesContainer">
            <div class="loading-spinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-white">Loading schedules...</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Load schedules on page load
        $(document).ready(function() {
            loadSchedules();
        });

        function loadSchedules() {
            const examId = $('#examFilter').val();
            const courseId = $('#courseFilter').val();

            // Show loading
            $('#schedulesContainer').html(`
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-white">Loading schedules...</p>
                </div>
            `);

            // Fetch schedules
            $.ajax({
                url: '/schedules/get',
                type: 'GET',
                data: {
                    exam_id: examId,
                    course_id: courseId
                },
                success: function(schedules) {
                    displaySchedules(schedules);
                },
                error: function() {
                    $('#schedulesContainer').html(`
                        <div class="no-schedules">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h4>Error Loading Schedules</h4>
                            <p>There was an error loading the schedules. Please try again.</p>
                        </div>
                    `);
                }
            });
        }

        function displaySchedules(schedules) {
            if (schedules.length === 0) {
                $('#schedulesContainer').html(`
                    <div class="no-schedules">
                        <i class="fas fa-calendar-times"></i>
                        <h4>No Schedules Found</h4>
                        <p>No published examination schedules match your criteria.</p>
                    </div>
                `);
                return;
            }

            // Group schedules by course and section
            const grouped = {};
            schedules.forEach(schedule => {
                const courseKey = schedule.section.course.course_name;
                const sectionKey = schedule.section.section_name;
                
                if (!grouped[courseKey]) {
                    grouped[courseKey] = {};
                }
                if (!grouped[courseKey][sectionKey]) {
                    grouped[courseKey][sectionKey] = {
                        section: schedule.section,
                        exam: schedule.exam,
                        schedules: []
                    };
                }
                grouped[courseKey][sectionKey].schedules.push(schedule);
            });

            let html = '';
            
            for (const [courseName, sections] of Object.entries(grouped)) {
                for (const [sectionName, data] of Object.entries(sections)) {
                    html += `
                        <div class="schedule-card">
                            <div class="schedule-header">
                                <h4>
                                    <i class="fas fa-graduation-cap"></i> 
                                    ${courseName} - ${sectionName}
                                </h4>
                                <div class="exam-badge">
                                    ${data.section.yearlvl}${getYearSuffix(data.section.yearlvl)} Year
                                </div>
                            </div>
                            <div class="schedule-body">
                                <div class="alert alert-info mb-4">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Exam:</strong> ${data.exam.ay} - ${data.exam.semester} Semester - ${capitalizeFirst(data.exam.term)}
                                </div>
                    `;

                    data.schedules.forEach(schedule => {
                        const examDate = new Date(schedule.exam_date);
                        
                        // Parse time strings (HH:MM:SS format) to display format
                        const startTime = formatTimeString(schedule.start_time);
                        const endTime = formatTimeString(schedule.end_time);

                        html += `
                            <div class="schedule-item">
                                <div class="schedule-row">
                                    <div class="schedule-info">
                                        <div class="schedule-label">
                                            <i class="fas fa-book"></i> Subject
                                        </div>
                                        <div class="schedule-value">${schedule.subject.subject_code} - ${schedule.subject.subject_name}</div>
                                    </div>
                                    <div class="schedule-info">
                                        <div class="schedule-label">
                                            <i class="fas fa-calendar"></i> Date
                                        </div>
                                        <div class="schedule-value">${formatDate(examDate)}</div>
                                    </div>
                                    <div class="schedule-info">
                                        <div class="schedule-label">
                                            <i class="fas fa-clock"></i> Time
                                        </div>
                                        <div class="schedule-value">${startTime} - ${endTime}</div>
                                    </div>
                                </div>
                                <div class="schedule-row">
                                    <div class="schedule-info">
                                        <div class="schedule-label">
                                            <i class="fas fa-door-open"></i> Room
                                        </div>
                                        <div class="schedule-value">${schedule.room.room_number}</div>
                                    </div>
                                    <div class="schedule-info">
                                        <div class="schedule-label">
                                            <i class="fas fa-user-tie"></i> Proctor
                                        </div>
                                        <div class="schedule-value">${schedule.proctor.proctor_name}</div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    html += `
                            </div>
                        </div>
                    `;
                }
            }

            $('#schedulesContainer').html(html);
        }

        function formatDate(date) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return date.toLocaleDateString('en-ph', options);
        }

        function formatTimeString(timeString) {
            // Extract just the time portion from datetime string (YYYY-MM-DD HH:MM:SS)
            let timeOnly;
            
            if (timeString.includes(' ')) {
                // Format: "2025-10-13 09:00:00" - extract time part
                timeOnly = timeString.split(' ')[1];
            } else if (timeString.includes('T')) {
                // Format: ISO datetime - extract time part
                timeOnly = timeString.split('T')[1].split('.')[0];
            } else {
                // Already a time string
                timeOnly = timeString;
            }
            
            // Parse time string in HH:MM:SS format
            const parts = timeOnly.split(':');
            let hours = parseInt(parts[0]);
            const minutes = parts[1];
            
            // Convert to 12-hour format
            const period = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12 || 12; // Convert 0 to 12 for midnight, 13-23 to 1-11
            
            // Only show minutes if they're not :00
            if (minutes === '00') {
                return `${hours} ${period}`;
            }
            return `${hours}:${minutes} ${period}`;
        }

        function formatTime(date) {
            return date.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
        }

        function getYearSuffix(year) {
            if (year == 1) return 'st';
            if (year == 2) return 'nd';
            if (year == 3) return 'rd';
            return 'th';
        }

        function capitalizeFirst(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    </script>
</body>
</html>
